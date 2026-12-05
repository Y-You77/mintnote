<?php

namespace App\Http\Controllers;

use App\Http\Requests\WordData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WordController extends Controller
{
    // GET /words: 本人の単語を集計し、検索・絞り込みして一覧表示する。
    public function index(Request $request): View
    {
        // GETパラメータも信用せず、配列注入・異常な型・予期しない長さを検証する。
        // ソート用のカラム名は従来どおりコード側の固定候補から選ぶ。
        $request->validate([
            'q' => ['nullable', 'string', 'max:200'],
            'field' => ['nullable', 'integer', 'min:1'],
            'unit' => ['nullable', 'integer', 'min:1'],
            'mastery' => ['nullable', Rule::in(['1', '2', '3'])],
            'missing' => ['nullable', Rule::in(['1'])],
            'sort' => ['nullable', Rule::in(['newest', 'oldest', 'az', 'mastery'])],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);
        $user = $request->user();

        // ログイン中のユーザーが登録した分野と単元を取得する。
        $fields = $user->fields()->with('units')->orderBy('name')->get();

        // 一覧の絞り込みとは独立して、本人の単語を集計する。
        $allWords = $user->words();
        $stats = [
            'all' => (clone $allWords)->count(),
            'undefined' => (clone $allWords)->where(function ($wordsQuery) {
                $wordsQuery->whereNull('meaning')->orWhere('meaning', '');
            })->count(),
            'mastered' => (clone $allWords)->where('mastery', 3)->count(),
        ];

        // 単語の一覧に表示する分野と単元を一緒に取得する。
        $query = $user->words()->with(['field', 'unit']);

        // 単語・意味・メモのいずれかに検索語を含むものを残す。
        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where(function ($wordsQuery) use ($search) {
                $wordsQuery->where('term', 'like', '%' . $search . '%')
                    ->orWhere('meaning', 'like', '%' . $search . '%')
                    ->orWhere('memo', 'like', '%' . $search . '%');
            });
        }

        // 選択された分類と習熟度の条件を順に適用する。
        if ($request->filled('field')) {
            $query->where('field_id', $request->query('field'));
        }
        if ($request->filled('unit')) {
            $query->where('unit_id', $request->query('unit'));
        }
        if (in_array((string) $request->query('mastery'), ['1', '2', '3'], true)) {
            $query->where('mastery', (int) $request->query('mastery'));
        }
        if ($request->query('missing') === '1') {
            $query->where(fn ($wordsQuery) => $wordsQuery->whereNull('meaning')->orWhere('meaning', ''));
        }

        // 指定された順序で並べ、指定がなければ新しい順にする。
        $sort = $request->query('sort', 'newest');
        match ($sort) {
            'oldest' => $query->orderBy('created_at')->orderBy('id'),
            'az' => $query->orderBy('term')->orderBy('id'),
            'mastery' => $query->orderBy('mastery')->orderByDesc('created_at'),
            default => $query->orderByDesc('created_at')->orderByDesc('id'),
        };

        // 絞り込み条件を引き継ぎながら12件ずつ表示する。
        $words = $query->paginate(12)->withQueryString();
        return view('words.index', compact('words', 'fields', 'stats'));
    }

    // GET /words/new: 新規登録フォームを表示する。
    public function create(Request $request): View
    {
        // 登録フォームで選べる分野と単元を、本人のデータから取得する。
        $fields = $request->user()->fields()->with('units')->orderBy('name')->get();

        return view('words.create', compact('fields'));
    }

    // POST /words: 入力を検証し本人の単語として登録する。
    public function store(Request $request): RedirectResponse
    {
        // 入力を検証して、ログイン中のユーザーの単語として保存する。
        $word = $request->user()->words()->create(WordData::validated($request));
        return redirect()->route('words.show', $word)->with('success', '「' . $word->term . '」をノートに追加しました。');
    }

    // GET /words/{word}: 本人の単語の詳細・編集画面を表示する。
    public function show(Request $request, int $word): View
    {
        // 本人の単語から対象を探し、見つからなければ404を返す。
        $word = $request->user()->words()->with(['field', 'unit'])->findOrFail($word);

        // ログイン中のユーザーが登録した分野と単元を取得する。
        $fields = $request->user()->fields()->with('units')->orderBy('name')->get();
        return view('words.show', compact('word', 'fields'));
    }

    // PUT /words/{word}: 本人の単語を更新する。
    public function update(Request $request, int $word): RedirectResponse
    {
        // 本人の単語から対象を探し、見つからなければ404を返す。
        $word = $request->user()->words()->findOrFail($word);

        // 検証を通った値だけで単語を更新する。
        $word->update(WordData::validated($request));
        return redirect()->route('words.show', $word)->with('success', '単語を更新しました。');
    }

    // PATCH /words/{word}/mastery: 習熟度だけを変更する。
    public function mastery(Request $request, int $word): RedirectResponse
    {
        // 本人の単語から対象を探し、見つからなければ404を返す。
        $word = $request->user()->words()->findOrFail($word);

        // フォームから受け取った値を、以下のルールで検証する。
        $data = $request->validate(['mastery' => ['required', 'integer', Rule::in([1, 2, 3])]]);
        $word->update($data);
        return back()->with('success', '習熟度を更新しました。');
    }

    // DELETE /words/{word}: 本人の単語を削除する。
    public function destroy(Request $request, int $word): RedirectResponse
    {
        // 本人の単語から対象を探し、見つからなければ404を返す。
        $word = $request->user()->words()->findOrFail($word);
        $word->delete();
        return redirect()->route('words.index')->with('success', '単語を削除しました。');
    }
}

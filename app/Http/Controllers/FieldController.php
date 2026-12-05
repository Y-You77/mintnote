<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FieldController extends Controller
{
    // 分野の色として選択できる値を定義する。
    private const COLORS = ['mint', 'sky', 'peach', 'lilac', 'lemon'];

    // GET /fields: 分野と単元をまとめて取得して管理画面を表示する。
    public function index(Request $request): View
    {
        // ログイン中のユーザーが登録した分野と単元を取得する。
        $fields = $request->user()->fields()
            ->with(['units' => fn ($units) => $units->orderBy('name')])
            ->withCount('words')
            ->orderBy('name')
            ->get();
        return view('fields.index', compact('fields'));
    }

    // POST /fields: 分野名と色を検証して追加する。
    public function store(Request $request): RedirectResponse
    {
        // フォームから受け取った値を、以下のルールで検証する。
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('fields', 'name')->where('user_id', $request->user()->id)],
            'color' => ['required', Rule::in(self::COLORS)],
        ]);
        $request->user()->fields()->create($data);
        return back()->with('success', '分野を作成しました。');
    }

    // PUT /fields/{field}: 所有者を確認し分野を更新する。
    public function update(Request $request, int $field): RedirectResponse
    {
        // 本人が所有する分野だけを操作対象にする。
        $field = $request->user()->fields()->findOrFail($field);

        // フォームから受け取った値を、以下のルールで検証する。
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('fields', 'name')->where('user_id', $request->user()->id)->ignore($field->id)],
            'color' => ['required', Rule::in(self::COLORS)],
        ]);
        $field->update($data);
        return back()->with('success', '分野を更新しました。');
    }

    // DELETE /fields/{field}: 本人の分野を削除する。
    public function destroy(Request $request, int $field): RedirectResponse
    {
        // 本人が所有する分野だけを操作対象にする。
        $field = $request->user()->fields()->findOrFail($field);

        // 分野を削除する。単語は外部キーの設定により残る。
        $field->delete();
        return back()->with('success', '分野を削除しました。関連する単語自体は残り、分類なしになります。');
    }
}

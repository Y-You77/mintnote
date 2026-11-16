<?php
namespace App\Http\Controllers;
use App\Http\Requests\WordData;
use App\Models\Word;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
class WordController extends Controller {
 public function index(Request $request):View {
  $user=$request->user();
  $fields=$user->fields()->with('units')->orderBy('name')->get();
  $base=$user->words();
  $stats=[
   'all'=>(clone $base)->count(),
   'undefined'=>(clone $base)->where(function($q){$q->whereNull('meaning')->orWhere('meaning','');})->count(),
   'mastered'=>(clone $base)->where('mastery',3)->count(),
  ];
  $query=$user->words()->with(['field','unit']);
  if ($search=trim((string)$request->query('q',''))) {
   $query->where(function($q)use($search){$q->where('term','like','%'.$search.'%')->orWhere('meaning','like','%'.$search.'%')->orWhere('memo','like','%'.$search.'%');});
  }
  if ($request->filled('field')) $query->where('field_id',$request->query('field'));
  if ($request->filled('unit')) $query->where('unit_id',$request->query('unit'));
  if (in_array((string)$request->query('mastery'),['1','2','3'],true)) $query->where('mastery',(int)$request->query('mastery'));
  if ($request->query('missing')==='1') $query->where(fn($q)=>$q->whereNull('meaning')->orWhere('meaning',''));
  $sort=$request->query('sort','newest');
  match ($sort) {
   'oldest'=>$query->orderBy('created_at')->orderBy('id'),
   'az'=>$query->orderBy('term')->orderBy('id'),
   'mastery'=>$query->orderBy('mastery')->orderByDesc('created_at'),
   default=>$query->orderByDesc('created_at')->orderByDesc('id'),
  };
  $words=$query->paginate(12)->withQueryString();
  return view('words.index',compact('words','fields','stats'));
 }
 public function create(Request $request):View {
  return view('words.create',['fields'=>$request->user()->fields()->with('units')->orderBy('name')->get()]);
 }
 public function store(Request $request):RedirectResponse {
  $word=$request->user()->words()->create(WordData::validated($request));
  return redirect()->route('words.show',$word)->with('success','「'.$word->term.'」をノートに追加しました。');
 }
 public function show(Request $request,int $word):View {
  $word=$request->user()->words()->with(['field','unit'])->findOrFail($word);
  $fields=$request->user()->fields()->with('units')->orderBy('name')->get();
  return view('words.show',compact('word','fields'));
 }
 public function update(Request $request,int $word):RedirectResponse {
  $word=$request->user()->words()->findOrFail($word);
  $word->update(WordData::validated($request));
  return redirect()->route('words.show',$word)->with('success','単語を更新しました。');
 }
 public function mastery(Request $request,int $word):RedirectResponse {
  $word=$request->user()->words()->findOrFail($word);
  $data=$request->validate(['mastery'=>['required','integer',Rule::in([1,2,3])]]);
  $word->update($data);
  return back()->with('success','習熟度を更新しました。');
 }
 public function destroy(Request $request,int $word):RedirectResponse {
  $word=$request->user()->words()->findOrFail($word); $word->delete();
  return redirect()->route('words.index')->with('success','単語を削除しました。');
 }
}

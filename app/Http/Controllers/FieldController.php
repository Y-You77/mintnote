<?php
namespace App\Http\Controllers;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
class FieldController extends Controller {
 private const COLORS=['mint','sky','peach','lilac','lemon'];
 public function index(Request $request):View {
  $fields=$request->user()->fields()->with(['units'=>fn($q)=>$q->orderBy('name')])->withCount('words')->orderBy('name')->get();
  return view('fields.index',compact('fields'));
 }
 public function store(Request $request):RedirectResponse {
  $data=$request->validate([
   'name'=>['required','string','max:80',Rule::unique('fields','name')->where('user_id',$request->user()->id)],
   'color'=>['required',Rule::in(self::COLORS)],
  ]);
  $request->user()->fields()->create($data);
  return back()->with('success','分野を作成しました。');
 }
 public function update(Request $request,int $field):RedirectResponse {
  $field=$request->user()->fields()->findOrFail($field);
  $data=$request->validate([
   'name'=>['required','string','max:80',Rule::unique('fields','name')->where('user_id',$request->user()->id)->ignore($field->id)],
   'color'=>['required',Rule::in(self::COLORS)],
  ]);
  $field->update($data);
  return back()->with('success','分野を更新しました。');
 }
 public function destroy(Request $request,int $field):RedirectResponse {
  $field=$request->user()->fields()->findOrFail($field);
  $field->delete();
  return back()->with('success','分野を削除しました。関連する単語自体は残り、分類なしになります。');
 }
}

<?php
namespace App\Http\Requests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
class WordData {
 public static function validated(Request $request):array {
  $userId=$request->user()->id;
  $data=Validator::make($request->all(),[
   'term'=>['required','string','max:200'],
   'meaning'=>['nullable','string','max:10000'],
   'example'=>['nullable','string','max:5000'],
   'memo'=>['nullable','string','max:5000'],
   'mastery'=>['nullable','integer',Rule::in([1,2,3])],
   'field_id'=>['nullable','integer',Rule::exists('fields','id')->where('user_id',$userId)],
   'unit_id'=>['nullable','integer',Rule::exists('units','id')->where('user_id',$userId)],
  ])->validate();
  if (!empty($data['unit_id'])) {
   $unit=$request->user()->units()->find($data['unit_id']);
   if (!$unit || (int)$unit->field_id !== (int)($data['field_id']??0)) {
    throw ValidationException::withMessages(['unit_id'=>'選択した単元が分野と一致しません。']);
   }
  }
  $data['term']=trim($data['term']);
  if ($data['term']==='') throw ValidationException::withMessages(['term'=>'単語を入力してください。']);
  foreach (['meaning','example','memo'] as $attr) {
   $data[$attr]=isset($data[$attr]) && trim($data[$attr])!=='' ? trim($data[$attr]) : null;
  }
  $data['field_id']=$data['field_id']??null;
  $data['unit_id']=$data['unit_id']??null;
  $data['mastery']=(int)($data['mastery']??1);
  return $data;
 }
}

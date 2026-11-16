<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\View\View;
class StudyController extends Controller {
 public function index(Request $request):View {
  $words=$request->user()->words()->with(['field','unit'])
   ->whereNotNull('meaning')->where('meaning','!=','')
   ->orderBy('mastery')->orderByDesc('updated_at')->limit(40)->get();
  return view('study.index',compact('words'));
 }
}

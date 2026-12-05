<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyController extends Controller
{
    // GET /study: 復習カードに表示する単語を取得する。
    public function index(Request $request): View
    {
        // 意味がある本人の単語から、習熟度が低い順に最大40件取得する。
        $words = $request->user()->words()->with(['field', 'unit'])
            ->whereNotNull('meaning')
            ->where('meaning', '!=', '')
            ->orderBy('mastery')
            ->orderByDesc('updated_at')
            ->limit(40)
            ->get();
        return view('study.index', compact('words'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class RankingController extends Controller
{
    /**
     * ランキング画面の表示確認。
     *
     * @return View
     */
    public function index(): View
    {
        // DBを使用せず、空のランキングデータを渡す
        $rankedBooks = collect([]);

        return view('ranking.index', compact('rankedBooks'));
    }
}
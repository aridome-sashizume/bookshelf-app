<?php

namespace App\Http\Controllers;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    /**
     * お気に入り一覧画面の表示確認。
     *
     * @return View
     */
    public function index(): View
    {
        // DBを使用せず、空のお気に入り一覧を渡す
        $books = new LengthAwarePaginator(
            [],
            0,
            10,
            1,
            [
                'path' => request()->url(),
            ]
        );

        return view('favorites.index', compact('books'));
    }
}
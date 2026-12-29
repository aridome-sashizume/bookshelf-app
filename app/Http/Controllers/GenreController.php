<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\View\View;

class GenreController extends Controller
{
    /**
     * ジャンル一覧画面の表示確認。
     *
     * @return View
     */
    public function index(): View
    {
        // DBを使用せず、空のジャンル一覧を渡す
        $genres = collect([]);

        return view('genres.index', compact('genres'));
    }

    /**
     * ジャンル登録画面の表示確認。
     *
     * @return View
     */
    public function create(): View
    {
        return view('genres.create');
    }

    /**
     * ジャンル編集画面の表示確認。
     *
     * DBを使用せず、検証用のジャンル情報をBladeへ渡す。
     *
     * @param string $genre ジャンルID（検証用）
     * @return View
     */
    public function edit(string $genre): View
    {
        // DBにアクセスしない検証用モデル
        $dummyGenre = new class extends Model {
        };

        // ジャンル情報の仮データ
        $dummyGenre->forceFill([
            'id' => $genre,
            'name' => '小説',
        ]);

        // Bladeへ渡す変数名を合わせる
        $genre = $dummyGenre;

        return view('genres.edit', compact('genre'));
    }
}
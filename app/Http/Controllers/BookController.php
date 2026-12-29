<?php

namespace App\Http\Controllers;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

use Illuminate\View\View;

class BookController extends Controller
{
    /**
     * 書籍一覧画面の表示確認。
     *
     * @return View
     */
    public function index(): View
    {
        // 表示確認用の空データ
        $books = new LengthAwarePaginator(
            [],
            0,
            10,
            1,
            [
                'path' => request()->url(),
            ]
        );

        return view('books.index', compact('books'));
    }

    /**
     * 書籍登録画面の表示確認。
     *
     * @return View
     */
    public function create(): View
    {
        // DBを使用せず、空のジャンル一覧を渡す
        $genres = collect([]);

        return view('books.create', compact('genres'));
    }

        /**
     * 書籍詳細画面の表示確認。
     *
     * DBを使用せず、検証用の書籍データをBladeへ渡す。
     *
     * @param string $book 書籍ID（検証用）
     * @return \Illuminate\View\View
     */
    public function show(string $book): \Illuminate\View\View
    {
        // 検証用の仮データ
        $book = (object) [
            'id' => $book,
            'title' => 'テスト書籍',
            'author' => 'テスト著者',
            'isbn' => '9784000000000',
            'published_date' => '2026-01-01',
            'description' => '書籍詳細画面の表示確認用データです。',
            'image_url' => null,

            // DBを使用しないため空のCollectionを設定
            'genres' => collect([]),
            'reviews' => collect([]),
        ];

        return view('books.show', compact('book'));
    }

    /**
     * 書籍編集画面の表示確認。
     *
     * DBを使用せず、Eloquentモデル形式の仮データを渡す。
     *
     * @param string $book 書籍ID（検証用）
     * @return View
     */
    public function edit(string $book): View
    {
        // DBにアクセスしない検証用モデル
        $dummyBook = new class extends Model {
        };

        // 書籍情報の仮データ
        $dummyBook->forceFill([
            'id' => $book,
            'title' => 'テスト書籍',
            'author' => 'テスト著者',
            'isbn' => '9784000000000',
            'published_date' => '2026-01-01',
            'description' => '書籍編集画面の表示確認用データです。',
            'image_url' => null,
        ]);

        // 登録済みジャンル
        $dummyBook->setRelation('genres', collect([
            (object) [
                'id' => 1,
                'name' => '小説',
            ],
        ]));

        // 選択可能なジャンル一覧
        $genres = collect([
            (object) [
                'id' => 1,
                'name' => '小説',
            ],
            (object) [
                'id' => 2,
                'name' => '技術書',
            ],
            (object) [
                'id' => 3,
                'name' => 'ビジネス',
            ],
        ]);

        // Bladeに渡す変数名を合わせる
        $book = $dummyBook;

        return view('books.edit', compact('book', 'genres'));
    }
}


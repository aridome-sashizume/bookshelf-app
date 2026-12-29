<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\View\View;

class ReviewController extends Controller
{
    /**
     * レビュー編集画面の表示確認。
     *
     * DBを使用せず、検証用のレビュー情報をBladeへ渡す。
     *
     * @param string $review レビューID（検証用）
     * @return View
     */
    public function edit(string $review): View
    {
        // DBにアクセスしない検証用レビュー
        $dummyReview = new class extends Model {
        };

        $dummyReview->forceFill([
            'id' => $review,
            'book_id' => 1,
            'user_id' => 1,
            'rating' => 4,
            'comment' => 'とても読みやすく、参考になる書籍でした。',
        ]);

        // 関連書籍の仮データ
        $dummyBook = new class extends Model {
        };

        $dummyBook->forceFill([
            'id' => 1,
            'title' => 'テスト書籍',
        ]);

        // レビューと書籍を関連付ける
        $dummyReview->setRelation('book', $dummyBook);

        // Bladeに渡す変数名を合わせる
        $review = $dummyReview;

        return view('reviews.edit', compact('review'));
    }
}
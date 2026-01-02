<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\RedirectResponse;

class RedirectController extends Controller
{
    /**
     * 短縮URLアクセス時のリダイレクト処理
     *
     * @param  string  $short_code
     * @return \Illuminate\Http\RedirectResponse
     */
    public function __invoke(string $short_code): RedirectResponse
    {
        // 短縮コードから URL を取得、見つからなければ 404
        $shortUrl = \App\Models\ShortUrl::where('short_code', $short_code)->firstOrFail();

        // 有効期限が設定されていて過去の場合は 410 Gone
        if ($shortUrl->expires_at?->isPast()) {
            abort(410, 'このリンクは期限切れです。');
        }

        // クリック数をインクリメント
        $shortUrl->increment('click_count');

        // 元の URL にリダイレクト
        return redirect($shortUrl->original_url);
    }
}

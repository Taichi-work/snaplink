<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;


class ShortUrlController extends Controller
{
    /**
     * 一覧表示（Read）
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $shortUrls = ShortUrl::where('user_id', $user->id)
            ->latest()
            ->get();

        return view('short_urls.index', compact('shortUrls'));
    }

    /**
     * 新規作成フォーム（Create）
     */
    public function create()
    {
        return view('short_urls.create');
    }

    /**
     * 保存処理（Create）
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'original_url' => ['required', 'url'],
            'short_code' => ['nullable', 'string', 'max:20'],
        ]);

        $shortCode = $request->short_code ?: $this->generateReadableCode(6);

        if (ShortUrl::where('short_code', $shortCode)->exists()) {
            return back()->withErrors(['short_code' => 'この短縮コードは既に使われています'])->withInput();
        }

        $shortUrl = ShortUrl::create([
            'user_id'      => $user->id,
            'original_url' => $request->original_url,
            'short_code'   => $shortCode,
            'title'        => $request->title,
            'expires_at'   => $request->expires_at,
        ]);

        // --- QRコード生成・保存処理 ---
        $qrPath = 'qr/' . $shortCode . '.png';

        // ディレクトリが存在しない場合は作成する
        if (!Storage::disk('public')->exists('qr')) {
            Storage::disk('public')->makeDirectory('qr');
        }

        // QRコードを生成してDiskに保存
        $qrImage = QrCode::format('png')
            ->size(300)
            ->margin(2)
            ->generate(url('/s/' . $shortCode));

        Storage::disk('public')->put($qrPath, $qrImage);
        // ----------------------------

        return redirect()
            ->route('short-urls.index')
            ->with('success', '短縮URLを作成しました');
    }

    /**
     * 詳細表示（Read）
     */
    public function show(Request $request, ShortUrl $shortUrl)
    {
        $this->authorizeOwner($shortUrl, $request->user());

        $qrPath = 'qr/' . $shortUrl->short_code . '.png';

        // ファイルが存在しない場合のみ生成する（キャッシュ的な役割）
        if (!Storage::disk('public')->exists($qrPath)) {
            if (!Storage::disk('public')->exists('qr')) {
                Storage::disk('public')->makeDirectory('qr');
            }

            $qrImage = QrCode::format('png')
                ->size(300)
                ->margin(2)
                ->generate(url('/s/' . $shortUrl->short_code));

            Storage::disk('public')->put($qrPath, $qrImage);
        }

        return view('short_urls.show', compact('shortUrl'));
    }

    /**
     * 編集フォーム（Update）
     */
    public function edit(Request $request, ShortUrl $shortUrl)
    {
        $this->authorizeOwner($shortUrl, $request->user());

        return view('short_urls.edit', compact('shortUrl'));
    }

    /**
     * 更新処理（Update）
     */
    public function update(Request $request, ShortUrl $shortUrl)
    {
        $this->authorizeOwner($shortUrl, $request->user());

        $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $shortUrl->update([
            'title' => $request->title,
            'expires_at' => $request->expires_at,
        ]);

        return redirect()
            ->route('short-urls.index')
            ->with('success', '更新しました');
    }

    /**
     * 削除（Delete）
     */
    public function destroy(Request $request, ShortUrl $shortUrl)
    {
        $this->authorizeOwner($shortUrl, $request->user());

        $shortUrl->delete();

        return redirect()
            ->route('short-urls.index')
            ->with('success', '削除しました');
    }

    /**
     * 所有者チェック（認可）
     */
    private function authorizeOwner(ShortUrl $shortUrl, $user): void
    {
        if ($shortUrl->user_id !== $user->id) {
            abort(403);
        }
    }

    /**
     * 人間が読みやすい短縮コードを生成
     */
    private function generateReadableCode(int $length = 6): string
    {
        // 見間違えやすい文字を除外
        $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        return substr(str_shuffle(str_repeat($characters, 5)), 0, $length);
    }
}

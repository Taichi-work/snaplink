@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto p-6 bg-white shadow-lg rounded-xl text-center">

    <h1 class="text-2xl font-bold mb-4 truncate">{{ $shortUrl->original_url }}</h1>

    <!-- QRコード画像 -->
    <div class="mb-4">
        <img src="{{ asset('storage/qr/' . $shortUrl->short_code . '.png') }}" alt="QRコード" class="mx-auto w-64 h-64 border p-2 rounded-lg bg-gray-50">
    </div>

    <!-- 短縮URLリンク -->
    <p class="mb-4">
        <a href="{{ url('/s/' . $shortUrl->short_code) }}" class="text-indigo-600 hover:text-indigo-800 font-mono font-bold truncate">
            {{ url('/s/' . $shortUrl->short_code) }}
        </a>
    </p>

    <!-- ダウンロードボタン -->
    <a href="{{ asset('storage/qr/' . $shortUrl->short_code . '.png') }}" download="QR_{{ $shortUrl->short_code }}.png"
       class="inline-block px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
        QRコードを保存
    </a>

</div>
@endsection

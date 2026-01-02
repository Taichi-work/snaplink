@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6">
    <div class="mb-8 flex items-center justify-between">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">短縮URLを編集</h1>
        <a href="{{ route('short-urls.index') }}" class="text-gray-500 hover:text-gray-700 flex items-center text-sm font-medium transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            一覧に戻る
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-lg shadow-sm">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-100 ring-1 ring-amber-50">
        <form action="{{ route('short-urls.update', $shortUrl) }}" method="POST" class="space-y-6">
            @csrf
            @method('PATCH')

            <div>
                <label for="original_url" class="block text-sm font-bold text-gray-700 mb-2">オリジナルURL</label>
                <input
                    type="url"
                    name="original_url"
                    id="original_url"
                    value="{{ old('original_url', $shortUrl->original_url) }}"
                    required
                    class="w-full border border-gray-200 rounded-xl p-3 bg-gray-50 focus:bg-white focus:outline-none focus:ring-4 focus:ring-amber-100 focus:border-amber-500 transition-all"
                    placeholder="https://example.com"
                >
            </div>

            <div>
                <label for="title" class="block text-sm font-bold text-gray-700 mb-2">タイトル <span class="text-xs font-normal text-gray-400">(任意)</span></label>
                <input
                    type="text"
                    name="title"
                    id="title"
                    value="{{ old('title', $shortUrl->title) }}"
                    class="w-full border border-gray-200 rounded-xl p-3 bg-gray-50 focus:bg-white focus:outline-none focus:ring-4 focus:ring-amber-100 focus:border-amber-500 transition-all"
                    placeholder="Googleなど"
                >
            </div>

            <div>
                <label for="expires_at" class="block text-sm font-bold text-gray-700 mb-2">有効期限 <span class="text-xs font-normal text-gray-400">(任意)</span></label>
                <input
                    type="datetime-local"
                    name="expires_at"
                    id="expires_at"
                    value="{{ old('expires_at', $shortUrl->expires_at ? \Carbon\Carbon::parse($shortUrl->expires_at)->format('Y-m-d') : '') }}"
                    class="w-full border border-gray-200 rounded-xl p-3 bg-gray-50 focus:bg-white focus:outline-none focus:ring-4 focus:ring-amber-100 focus:border-amber-500 transition-all"
                >
            </div>

            <div class="pt-4 flex items-center space-x-6">
                <button type="submit" class="px-8 py-3 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-xl shadow-lg shadow-amber-200 transform transition-all hover:-translate-y-0.5 active:scale-95">
                    更新する
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6">
    <div class="mb-8 flex items-center justify-between">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">短縮URLを作成</h1>
        <a href="{{ route('short-urls.index') }}" class="text-gray-500 hover:text-gray-700 flex items-center text-sm font-medium transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            一覧に戻る
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-lg shadow-sm">
            <div class="flex items-center mb-2">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                <span class="font-bold">入力内容に不備があります</span>
            </div>
            <ul class="list-disc list-inside text-sm ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-100">
        <form action="{{ route('short-urls.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="original_url" class="block text-sm font-bold text-gray-700 mb-2">オリジナルURL</label>
                <input
                    type="url"
                    name="original_url"
                    id="original_url"
                    value="{{ old('original_url') }}"
                    required
                    class="w-full border border-gray-200 rounded-xl p-3 bg-gray-50 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all placeholder-gray-400"
                    placeholder="https://example.com"
                >
            </div>

            <div>
                <label for="title" class="block text-sm font-bold text-gray-700 mb-2">タイトル <span class="text-xs font-normal text-gray-400">(任意)</span></label>
                <input
                    type="text"
                    name="title"
                    id="title"
                    value="{{ old('title') }}"
                    class="w-full border border-gray-200 rounded-xl p-3 bg-gray-50 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all placeholder-gray-400"
                    placeholder="例: Google検索"
                >
            </div>

            <div>
                <label for="expires_at" class="block text-sm font-bold text-gray-700 mb-2">
                    有効期限 <span class="text-xs font-normal text-gray-400">(任意)</span>
                </label>
                <input
                    type="date"
                    name="expires_at"
                    id="expires_at"
                    value="{{ old('expires_at') }}"
                    class="w-full border border-gray-200 rounded-xl p-3 bg-gray-50 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all"
                >
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full sm:w-auto px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-lg shadow-indigo-200 transform transition-all hover:-translate-y-0.5 active:scale-95">
                    短縮URLを作成
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
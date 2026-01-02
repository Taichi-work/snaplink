@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-6">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">短縮URL一覧</h1>
        <a href="{{ route('short-urls.create') }}" class="inline-flex items-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors duration-200 shadow-sm">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            新規作成
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-lg shadow-sm flex items-center">
            <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="p-4 font-semibold text-gray-600 text-sm uppercase tracking-wider">タイトル</th>
                        <th class="p-4 font-semibold text-gray-600 text-sm uppercase tracking-wider">オリジナルURL</th>
                        <th class="p-4 font-semibold text-gray-600 text-sm uppercase tracking-wider">短縮コード</th>
                        <th class="p-4 font-semibold text-gray-600 text-sm uppercase tracking-wider">有効期限</th>
                        <th class="p-4 font-semibold text-gray-600 text-sm uppercase tracking-wider text-right">操作</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($shortUrls as $url)
                    <tr class="hover:bg-gray-50/80 transition-colors">
                        <td class="p-4 text-sm font-semibold text-gray-900">
                            {{ $url->title ?: '未設定' }}
                        </td>

                        <td class="p-4 truncate max-w-xs text-sm text-gray-500" title="{{ $url->original_url }}">
                            {{ $url->original_url }}
                        </td>

                        <td class="p-4">
                            <div class="flex items-center space-x-2">
                                <a href="{{ url('/s/' . $url->short_code) }}" target="_blank" class="text-indigo-600 font-mono font-bold hover:text-indigo-800 transition-colors">
                                    {{ $url->short_code }}
                                </a>

                                <button onclick="navigator.clipboard.writeText('{{ url('/s/' . $url->short_code) }}').then(() => alert('コピーしました！'))"
                                    class="p-1.5 bg-gray-100 text-gray-500 rounded-md hover:bg-gray-200 hover:text-gray-700 transition-all text-xs">
                                    コピー
                                </button>

                                <button onclick="document.getElementById('qr-modal-{{ $url->id }}').classList.remove('hidden')"
                                    class="p-1.5 bg-gray-100 text-gray-500 rounded-md hover:bg-gray-200 hover:text-gray-700 transition-all text-xs">
                                    QR
                                </button>
                            </div>

                            <div id="qr-modal-{{ $url->id }}" class="fixed inset-0 bg-black/50 flex items-center justify-center hidden z-50">
                                <div class="bg-white p-6 rounded-xl shadow-xl relative">
                                    <button onclick="document.getElementById('qr-modal-{{ $url->id }}').classList.add('hidden')" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600">✕</button>
                                    <div class="flex flex-col items-center space-y-4">
                                        <img src="{{ asset('storage/qr/' . $url->short_code . '.png') }}" alt="QR" class="w-64 h-64 border p-2 rounded-lg">
                                        <a href="{{ asset('storage/qr/' . $url->short_code . '.png') }}" download class="px-4 py-2 bg-green-500 text-white rounded-lg text-sm">保存する</a>
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td class="p-4 text-sm font-medium">
                            @if($url->expires_at)
                                @php $isExpired = \Carbon\Carbon::parse($url->expires_at)->isPast(); @endphp
                                <span class="{{ $isExpired ? 'text-red-500' : 'text-gray-600' }}">
                                    {{ \Carbon\Carbon::parse($url->expires_at)->format('Y年m月d日') }}
                                    @if($isExpired) <span class="block text-[10px] font-bold uppercase tracking-tighter">[期限切れ]</span> @endif
                                </span>
                            @else
                                <span class="text-gray-400 italic text-xs">期限なし</span>
                            @endif
                        </td>

                        <td class="p-4 text-right">
                            <div class="flex justify-end items-center space-x-3">
                                <a href="{{ route('short-urls.edit', $url) }}" class="text-amber-600 hover:text-amber-700 font-bold text-sm transition-colors">
                                    編集
                                </a>
                                
                                <form action="{{ route('short-urls.destroy', $url) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                        class="text-red-500 hover:text-red-700 font-bold text-sm transition-colors" 
                                        onclick="return confirm('この短縮URLを削除してもよろしいですか？')">
                                        削除
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-12 text-center text-gray-400 font-medium italic">作成された短縮URLはありません</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

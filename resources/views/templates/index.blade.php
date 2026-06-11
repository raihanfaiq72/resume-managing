@extends('layouts.app')
@section('title', 'Template CV')
@section('content')
<div class="p-6 lg:p-10 max-w-6xl mx-auto w-full">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-10 gap-4">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-black">Template CV</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola template CV yang Anda tulis secara manual.</p>
        </div>
        <a href="{{ route('templates.create') }}" class="bg-black text-white px-6 py-3 rounded-full text-sm font-semibold hover:bg-gray-800 transition-all shadow-sm flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Template
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-100 text-green-700 text-sm font-medium p-4 rounded-2xl mb-6">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($templates as $template)
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden">
                <div class="p-6">
                    <div class="flex items-start justify-between mb-2">
                        <a href="{{ route('templates.edit', $template) }}" class="text-lg font-bold text-black hover:text-gray-600 transition-colors">{{ $template->name }}</a>
                    </div>
                    <div class="text-[10px] font-mono text-gray-400 bg-gray-50 rounded-xl p-3 leading-relaxed mb-3 overflow-hidden">
                        <code>{{ $template->slug }}</code>
                    </div>
                    <div class="flex items-center gap-2 mt-4 pt-4 border-t border-gray-50">
                        <a href="{{ route('templates.edit', $template) }}" class="flex-1 text-center px-3 py-2 bg-gray-50 text-black font-semibold text-xs rounded-xl hover:bg-gray-100 transition-colors">Edit</a>
                        <form method="POST" action="{{ route('templates.destroy', $template) }}" onsubmit="return confirm('Hapus template ini?')" class="flex-1">
                            @csrf @method('DELETE')
                            <button class="w-full px-3 py-2 bg-red-50 text-red-600 font-semibold text-xs rounded-xl hover:bg-red-100 transition-colors">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-20 bg-white rounded-3xl border border-dashed border-gray-300">
                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <h3 class="text-lg font-bold text-black mb-1">Belum Ada Template</h3>
                <p class="text-sm text-gray-500 mb-6">Anda belum memiliki template untuk menghasilkan PDF.</p>
                <a href="{{ route('templates.create') }}" class="inline-flex bg-black text-white px-6 py-2.5 rounded-full text-sm font-semibold hover:bg-gray-800 transition-colors">Buat Template Pertama</a>
            </div>
        @endforelse
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', $batch->name)
@section('content')
<div class="p-6 lg:p-10 max-w-6xl mx-auto w-full">
    <div class="mb-8">
        <a href="{{ route('cv-batches.index') }}" class="inline-flex items-center text-sm font-semibold text-gray-400 hover:text-black transition-colors mb-4">
            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Batch
        </a>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-3xl font-black tracking-tight text-black">{{ $batch->name }}</h1>
                <p class="text-sm text-gray-500 mt-1">{{ $batch->description ?: 'Belum ada deskripsi' }} &bull; {{ $batch->cvs_count }} CV</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('cv-batches.recruitment.show', $batch) }}" class="px-6 py-3 bg-gray-50 text-black font-semibold text-sm rounded-full hover:bg-gray-100 transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    Board
                </a>
                <button class="bg-black text-white px-6 py-3 rounded-full text-sm font-semibold hover:bg-gray-800 transition-all shadow-sm flex items-center gap-2" onclick="document.getElementById('createCVModal').showModal()">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Buat CV Baru
                </button>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-100 text-green-700 text-sm font-medium p-4 rounded-2xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-4">
        @forelse ($batch->cvs as $cv)
            <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-[0_2px_15px_rgba(0,0,0,0.02)] hover:shadow-[0_10px_30px_rgba(0,0,0,0.06)] hover:border-gray-200 transition-all duration-300 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 group">
                <div class="flex-1">
                    <a href="{{ route('cv-batches.cvs.edit', [$batch, $cv]) }}" class="text-xl font-bold text-black hover:text-gray-600 transition-colors">{{ $cv->company_name }}</a>
                    <p class="text-sm font-medium text-gray-500 mt-1">{{ $cv->position_name }}</p>

                    <div class="flex flex-wrap items-center gap-2 mt-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                        <span class="px-3 py-1.5 rounded-lg bg-gray-50 border border-gray-200 text-black">
                            {{ $cv->status }}
                        </span>
                        <span class="px-3 py-1.5 rounded-lg bg-gray-50 border border-gray-200">
                            {{ $cv->sections->count() }} Bagian
                        </span>
                        <span class="px-3 py-1.5 rounded-lg bg-gray-50 border border-gray-200 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            {{ $cv->template?->name ?? 'Belum ada template' }}
                        </span>
                    </div>
                </div>

                <div class="flex items-center gap-2 w-full md:w-auto">
                    <a href="{{ route('cv-batches.cvs.edit', [$batch, $cv]) }}" class="w-full md:w-auto text-center px-4 py-2 bg-gray-50 text-black font-semibold text-sm rounded-xl hover:bg-gray-100 transition-colors">Edit</a>

                    <form method="POST" action="{{ route('cv-batches.cvs.duplicate', [$batch, $cv]) }}" class="w-full md:w-auto">
                        @csrf
                        <button class="w-full px-4 py-2 bg-gray-50 text-black font-semibold text-sm rounded-xl hover:bg-gray-100 transition-colors">Duplikat</button>
                    </form>

                    <form method="POST" action="{{ route('cv-batches.cvs.destroy', [$batch, $cv]) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus CV ini secara permanen?')" class="w-full md:w-auto">
                        @csrf @method('DELETE')
                        <button class="w-full px-4 py-2 bg-red-50 text-red-600 font-semibold text-sm rounded-xl hover:bg-red-100 transition-colors">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center py-20 bg-white rounded-3xl border border-dashed border-gray-300">
                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <h3 class="text-lg font-bold text-black mb-1">Belum Ada CV</h3>
                <p class="text-sm text-gray-500 mb-6">Anda belum membuat CV apapun di dalam batch ini.</p>
                <button class="bg-black text-white px-6 py-2.5 rounded-full text-sm font-semibold hover:bg-gray-800 transition-colors" onclick="document.getElementById('createCVModal').showModal()">Buat CV Pertama</button>
            </div>
        @endforelse
    </div>
</div>

<dialog id="createCVModal" class="modal backdrop-blur-sm">
    <div class="modal-box bg-white rounded-3xl p-8 border border-gray-100 shadow-2xl">
        <h3 class="font-black text-2xl text-black mb-6">Buat CV Baru</h3>
        <form method="POST" action="{{ route('cv-batches.cvs.store', $batch) }}">
            @csrf
            <div class="space-y-5">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Nama Perusahaan Target</label>
                    <input type="text" name="company_name" placeholder="Contoh: PT Teknologi Nusantara" required class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-2xl focus:ring-black focus:border-black p-4 transition-colors">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Posisi yang Dilamar</label>
                    <input type="text" name="position_name" placeholder="Contoh: Senior Backend Engineer" required class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-2xl focus:ring-black focus:border-black p-4 transition-colors">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Pilih Template</label>
                    <select name="template_id" required class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-2xl focus:ring-black focus:border-black p-4 transition-colors appearance-none cursor-pointer">
                        <option value="" disabled selected>Pilih desain template...</option>
                        @foreach (\App\Models\CvTemplates::all() as $t)
                            <option value="{{ $t->id }}">{{ $t->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-action mt-8 gap-3">
                <button type="button" class="px-6 py-3 bg-gray-50 text-black font-semibold text-sm rounded-full hover:bg-gray-100 transition-colors" onclick="document.getElementById('createCVModal').close()">Batal</button>
                <button type="submit" class="px-8 py-3 bg-black text-white font-semibold text-sm rounded-full hover:bg-gray-800 transition-colors">Buat & Lanjut Edit</button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button>close</button>
    </form>
</dialog>
@endsection

@extends('layouts.app')
@section('title', 'CV Batches')
@section('content')
<div class="p-6 lg:p-10 max-w-6xl mx-auto w-full">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-10 gap-4">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-black">CV Batches</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola dan kelompokkan berbagai versi lamaran Anda</p>
        </div>
        <button class="bg-black text-white px-6 py-3 rounded-full text-sm font-semibold hover:bg-gray-800 transition-all shadow-sm flex items-center gap-2" onclick="document.getElementById('createModal').showModal()">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Buat Batch Baru
        </button>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-100 text-green-700 text-sm font-medium p-4 rounded-2xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-4">
        @forelse ($batches as $batch)
            <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-[0_2px_15px_rgba(0,0,0,0.02)] hover:shadow-[0_10px_30px_rgba(0,0,0,0.06)] hover:border-gray-200 transition-all duration-300 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 group">
                <div class="flex-1">
                    <a href="{{ route('cv-batches.show', $batch) }}" class="text-xl font-bold text-black hover:text-gray-600 transition-colors">{{ $batch->name }}</a>
                    <p class="text-sm text-gray-500 mt-1.5 leading-relaxed">{{ $batch->description ?: 'Belum ada deskripsi untuk kelompok lamaran ini.' }}</p>
                    <div class="flex items-center gap-4 mt-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            {{ $batch->cvs_count }} CV
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $batch->created_at->diffForHumans() }}
                        </span>
                    </div>
                </div>
                <div class="flex items-center gap-2 w-full md:w-auto">
                    <button class="w-full md:w-auto px-4 py-2 bg-gray-50 text-black font-semibold text-sm rounded-xl hover:bg-gray-100 transition-colors" onclick="editBatch({{ $batch->id }}, '{{ $batch->name }}', '{{ $batch->description }}')">Edit</button>
                    <form method="POST" action="{{ route('cv-batches.destroy', $batch) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelompok ini beserta semua CV di dalamnya?')" class="w-full md:w-auto">
                        @csrf @method('DELETE')
                        <button class="w-full md:w-auto px-4 py-2 bg-red-50 text-red-600 font-semibold text-sm rounded-xl hover:bg-red-100 transition-colors">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center py-20 bg-white rounded-3xl border border-dashed border-gray-300">
                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <h3 class="text-lg font-bold text-black mb-1">Belum Ada Data</h3>
                <p class="text-sm text-gray-500 mb-6">Mulai kelompokkan lamaran Anda dengan membuat batch pertama.</p>
                <button class="bg-black text-white px-6 py-2.5 rounded-full text-sm font-semibold hover:bg-gray-800 transition-colors" onclick="document.getElementById('createModal').showModal()">Buat Batch Baru</button>
            </div>
        @endforelse
    </div>
</div>

<dialog id="createModal" class="modal backdrop-blur-sm">
    <div class="modal-box bg-white rounded-3xl p-8 border border-gray-100 shadow-2xl">
        <h3 class="font-black text-2xl text-black mb-6">Buat Batch Baru</h3>
        <form method="POST" action="{{ route('cv-batches.store') }}">
            @csrf
            <div class="space-y-5">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Nama Batch</label>
                    <input type="text" name="name" placeholder="Contoh: Backend Developer" required class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-2xl focus:ring-black focus:border-black p-4 transition-colors">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Deskripsi (Opsional)</label>
                    <textarea name="description" placeholder="Catatan singkat tentang target perusahaan atau posisi kerja" class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-2xl focus:ring-black focus:border-black p-4 min-h-[100px] transition-colors"></textarea>
                </div>
            </div>
            <div class="modal-action mt-8 gap-3">
                <button type="button" class="px-6 py-3 bg-gray-50 text-black font-semibold text-sm rounded-full hover:bg-gray-100 transition-colors" onclick="document.getElementById('createModal').close()">Batal</button>
                <button type="submit" class="px-8 py-3 bg-black text-white font-semibold text-sm rounded-full hover:bg-gray-800 transition-colors">Simpan Batch</button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button>close</button>
    </form>
</dialog>

<dialog id="editModal" class="modal backdrop-blur-sm">
    <div class="modal-box bg-white rounded-3xl p-8 border border-gray-100 shadow-2xl">
        <h3 class="font-black text-2xl text-black mb-6">Edit Batch</h3>
        <form method="POST" id="editForm">
            @csrf @method('PUT')
            <div class="space-y-5">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Nama Batch</label>
                    <input type="text" name="name" id="editName" required class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-2xl focus:ring-black focus:border-black p-4 transition-colors">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Deskripsi (Opsional)</label>
                    <textarea name="description" id="editDescription" class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-2xl focus:ring-black focus:border-black p-4 min-h-[100px] transition-colors"></textarea>
                </div>
            </div>
            <div class="modal-action mt-8 gap-3">
                <button type="button" class="px-6 py-3 bg-gray-50 text-black font-semibold text-sm rounded-full hover:bg-gray-100 transition-colors" onclick="document.getElementById('editModal').close()">Batal</button>
                <button type="submit" class="px-8 py-3 bg-black text-white font-semibold text-sm rounded-full hover:bg-gray-800 transition-colors">Perbarui Data</button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button>close</button>
    </form>
</dialog>

@push('scripts')
<script>
function editBatch(id, name, desc) {
    document.getElementById('editForm').action = '/cv-batches/' + id;
    document.getElementById('editName').value = name;
    document.getElementById('editDescription').value = desc;
    document.getElementById('editModal').showModal();
}
</script>
@endpush
@endsection

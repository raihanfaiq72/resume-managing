@extends('layouts.app')
@section('title', 'Section Library')
@section('content')
<div class="p-6 lg:p-10 max-w-6xl mx-auto w-full" x-data="libraryManager('{{ csrf_token() }}')">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-10 gap-4">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-black">Section Library</h1>
            <p class="text-sm text-gray-500 mt-1">Koleksi komponen riwayat CV yang bisa digunakan ulang</p>
        </div>
        <div class="w-full sm:w-auto relative">
            <select x-model="filterType" class="w-full sm:w-64 bg-gray-50 border border-gray-200 text-black font-semibold text-sm rounded-full focus:ring-black focus:border-black py-3 pl-5 pr-10 transition-colors appearance-none cursor-pointer shadow-sm">
                <option value="">Semua Kategori</option>
                @foreach ($sectionTypes as $type)
                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                @endforeach
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </div>
        </div>
    </div>

    <div class="space-y-4">
        <template x-for="lib in filtered" :key="lib.id">
            <div class="bg-white rounded-3xl p-6 md:p-8 border border-gray-100 shadow-[0_2px_15px_rgba(0,0,0,0.02)] hover:shadow-[0_10px_30px_rgba(0,0,0,0.06)] hover:border-gray-200 transition-all duration-300 group">
                <div class="flex flex-col sm:flex-row justify-between items-start mb-4 gap-4">
                    <div>
                        <div class="text-lg font-bold text-black" x-text="lib.name"></div>
                        <div class="flex items-center gap-3 mt-1.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                            <span class="px-2.5 py-1 rounded-md bg-gray-50 border border-gray-200 text-black" x-text="lib.section_type?.name"></span>
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span x-text="new Date(lib.created_at).toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'})"></span>
                            </span>
                        </div>
                    </div>
                    <button class="px-4 py-2 bg-red-50 text-red-600 font-semibold text-xs rounded-xl hover:bg-red-100 transition-colors w-full sm:w-auto text-center" @click="remove(lib.id)">
                        Hapus Data
                    </button>
                </div>
                <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100">
                    <pre class="text-xs text-gray-600 font-mono overflow-x-auto max-h-40 leading-relaxed custom-scrollbar" x-text="JSON.stringify(lib.content, null, 2)"></pre>
                </div>
            </div>
        </template>

        <div x-show="filtered.length === 0" class="text-center py-20 bg-white rounded-3xl border border-dashed border-gray-300">
            <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            <h3 class="text-lg font-bold text-black mb-1">Tidak Ada Data</h3>
            <p class="text-sm text-gray-500">Belum ada komponen riwayat yang disimpan atau sesuai dengan filter.</p>
        </div>
    </div>
</div>

@push('scripts')
<script>
function libraryManager(token) {
    return {
        csrfToken: token,
        libraries: @json($libraries),
        filterType: '',
        get filtered() {
            if (!this.filterType) return this.libraries;
            return this.libraries.filter(l => l.section_type_id == this.filterType);
        },
        async remove(id) {
            if (!confirm('Apakah Anda yakin ingin menghapus versi ini secara permanen?')) return;
            try {
                await fetch('/section-library/' + id, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': this.csrfToken,
                        'Accept': 'application/json'
                    }
                });
                this.libraries = this.libraries.filter(l => l.id !== id);
            } catch (error) {
                console.error('Gagal menghapus data', error);
            }
        },
    };
}
</script>
@endpush
@endsection

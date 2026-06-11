@extends('layouts.app')
@section('title', 'Edit CV — ' . $cv->company_name)

@push('styles')
<style>
/* Kostumisasi scrollbar tipis bergaya macOS */
.custom-scrollbar::-webkit-scrollbar { width: 5px; height: 5px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.15); border-radius: 10px; }
.custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(0,0,0,0.3); }
</style>
@endpush

@section('content')
<div x-data="cvEditor({{ $cv->id }}, {{ $cv->batch_id }}, {{ json_encode($masterDataSummary) }})" class="flex flex-col h-screen bg-white overflow-hidden font-sans">

    {{-- Top Bar (Sticky) --}}
    <div class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between shrink-0 z-20 shadow-sm">
        <div class="flex items-center gap-3 text-sm">
            <a href="{{ route('cv-batches.show', $cvBatch) }}" class="flex items-center text-gray-400 hover:text-black font-semibold transition-colors">
                <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
            <span class="text-gray-300">|</span>
            <span class="font-bold text-black" x-text="form.company_name || 'Nama Perusahaan'">{{ $cv->company_name }}</span>
            <span class="text-gray-300">/</span>
            <span class="font-semibold text-gray-500" x-text="form.position_name || 'Posisi Kerja'">{{ $cv->position_name }}</span>
        </div>
        <div class="flex items-center gap-4">
            <div class="flex items-center gap-1.5 text-xs font-bold" :class="isSaving ? 'text-gray-400' : (saved ? 'text-green-600' : 'text-transparent')">
                <svg x-show="isSaving" class="animate-spin h-3.5 w-3.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                <svg x-show="saved && !isSaving" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                <span x-text="isSaving ? 'Menyimpan...' : (saved ? 'Tersimpan' : '')"></span>
            </div>
            <a href="{{ route('cv-batches.cvs.pdf', [$cvBatch, $cv]) }}" target="_blank" class="bg-black text-white px-5 py-2 rounded-full text-xs font-bold hover:bg-gray-800 transition-colors shadow-sm">
                Cetak PDF
            </a>
        </div>
    </div>

    {{-- Layar Terbagi (Split Content) --}}
    <div class="flex flex-1 min-h-0 overflow-hidden">

        {{-- PANEL KIRI: Editor --}}
        <div class="w-full lg:w-1/2 bg-white flex flex-col h-full overflow-y-auto custom-scrollbar border-r border-gray-200">

            {{-- Pengaturan Dokumen --}}
            <div class="p-8 border-b border-gray-100">
                <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-4">Pengaturan Dokumen</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Perusahaan</label>
                        <input type="text" x-model="form.company_name" @input.debounce.500ms="updateCVSettings" placeholder="Nama Perusahaan" class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-xl px-4 py-2.5 focus:ring-black focus:border-black outline-none transition-colors font-semibold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Posisi</label>
                        <input type="text" x-model="form.position_name" @input.debounce.500ms="updateCVSettings" placeholder="Posisi Kerja" class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-xl px-4 py-2.5 focus:ring-black focus:border-black outline-none transition-colors font-semibold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Template Desain</label>
                        <select x-model="form.template_id" @change="updateCVSettings" class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-xl px-4 py-2.5 focus:ring-black focus:border-black outline-none transition-colors font-semibold appearance-none cursor-pointer">
                            @foreach ($templates as $t)
                                <option value="{{ $t->id }}" {{ $cv->template_id == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Status Lamaran</label>
                        <select x-model="form.status" @change="updateCVSettings" class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-xl px-4 py-2.5 focus:ring-black focus:border-black outline-none transition-colors font-semibold appearance-none cursor-pointer">
                            <option value="draft">Draft (Draf)</option>
                            <option value="ready">Ready (Siap Kirim)</option>
                            <option value="sent">Sent (Terkirim)</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Daftar Komponen Bagian --}}
            <div class="p-8 border-b border-gray-100">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest">Daftar Bagian (Sections)</h3>
                    <button class="text-xs font-bold text-black hover:text-gray-500 transition-colors bg-gray-100 px-3 py-1.5 rounded-lg" @click="showAddSection = !showAddSection">+ Tambah</button>
                </div>

                <div class="space-y-2">
                    <template x-for="(section, idx) in sections" :key="section.id ?? idx">
                        <div class="cursor-pointer px-4 py-3 rounded-xl border border-transparent flex justify-between items-center transition-all duration-200"
                             :class="activeSection === idx ? 'bg-gray-50 border-gray-200 shadow-sm' : 'hover:bg-gray-50'"
                             @click="selectSection(idx)">
                            <div class="flex items-center gap-3">
                                <div class="w-1.5 h-1.5 rounded-full" :class="activeSection === idx ? 'bg-black' : 'bg-gray-300'"></div>
                                <div>
                                    <div class="text-sm font-bold text-black" x-text="section.section_type?.name ?? section.section_type?.slug"></div>
                                    <div class="text-xs font-medium text-gray-500" x-text="section.title"></div>
                                </div>
                            </div>
                            <button class="text-gray-400 hover:text-red-500 p-2 rounded-lg hover:bg-red-50 transition-colors" @click.stop="removeSection(idx)" x-show="sections.length > 1">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </template>
                </div>

                {{-- Kotak Tambah Bagian --}}
                <template x-if="showAddSection">
                    <div class="mt-4 p-5 bg-gray-50 border border-gray-200 rounded-2xl shadow-inner">
                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-2">Pilih Jenis Komponen</label>
                        <select x-model="newSectionType" class="w-full bg-white border border-gray-200 text-black text-sm rounded-xl px-4 py-2.5 focus:ring-black focus:border-black outline-none transition-colors font-semibold mb-3">
                            <option value="" disabled selected>Pilih jenis bagian...</option>
                            @foreach ($sectionTypes as $st)
                                <option value="{{ $st->id }}">{{ $st->name }}</option>
                            @endforeach
                        </select>
                        <div class="flex gap-2">
                            <button class="bg-black text-white text-xs font-bold px-4 py-2 rounded-lg flex-1 hover:bg-gray-800 transition-colors" @click="addNewSection">Tambahkan</button>
                            <button class="bg-white border border-gray-200 text-black text-xs font-bold px-4 py-2 rounded-lg hover:bg-gray-100 transition-colors" @click="showAddSection = false">Batal</button>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Area Penyuntingan Komponen Aktif --}}
            <div class="p-8 pb-32" x-show="activeSection !== null">
                <template x-if="activeSection !== null && sections[activeSection]">
                    <div class="animate-fade-in-up">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-3">
                            <h3 class="text-xl font-black text-black" x-text="'Edit: ' + (sections[activeSection].section_type?.name ?? '')"></h3>
                            <div class="flex gap-2 bg-gray-50 p-1 rounded-lg border border-gray-100">
                                <button class="text-xs text-black font-bold px-3 py-1.5 rounded-md hover:bg-white hover:shadow-sm transition-all" @click="saveToLibrary">Simpan ke Library</button>
                                <button class="text-xs text-black font-bold px-3 py-1.5 rounded-md hover:bg-white hover:shadow-sm transition-all" @click="loadFromLibrary">Ambil dari Riwayat</button>
                                <template x-if="['project','certification','achievement','skill'].includes(sections[activeSection].section_type?.slug) && hasMasterData(sections[activeSection].section_type?.slug)">
                                    <button class="text-xs text-blue-600 font-bold px-3 py-1.5 rounded-md hover:bg-blue-50 hover:shadow-sm transition-all flex items-center gap-1" @click="importFromMasterData">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                        Import dari Master Data
                                    </button>
                                </template>
                            </div>
                        </div>

                        {{-- Judul Penampang --}}
                        <div class="mb-6">
                            <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Judul Tampilan (Bisa diubah)</label>
                            <input type="text" x-model="sections[activeSection].title" @input.debounce.500ms="updateSection" class="w-full bg-white border border-gray-200 text-black text-sm font-bold rounded-xl px-4 py-3 focus:ring-black focus:border-black outline-none transition-colors shadow-sm" placeholder="Contoh: Pengalaman Kerja">
                        </div>

                        {{-- Form Tipe: Summary --}}
                        <div x-show="sections[activeSection].section_type?.slug === 'summary'">
                            <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Teks Ringkasan Profil</label>
                            <textarea x-model="sections[activeSection].content.text" @input.debounce.500ms="updateSection" class="w-full bg-white border border-gray-200 text-black text-sm rounded-xl px-4 py-3 focus:ring-black focus:border-black outline-none transition-colors shadow-sm min-h-[150px] leading-relaxed" placeholder="Ceritakan ringkasan keahlian dan pencapaian Anda..."></textarea>
                        </div>

                        {{-- Form Tipe Berulang: Experience, Education, Organization --}}
                        <div x-show="['experience','education','organization'].includes(sections[activeSection].section_type?.slug)">
                            <template x-for="(item, i) in getItems(sections[activeSection].content)" :key="i">
                                <div class="bg-gray-50 border border-gray-100 rounded-2xl p-5 mb-4 relative group">
                                    <button class="absolute top-3 right-3 text-gray-400 hover:text-red-500 bg-white rounded-full p-1 shadow-sm opacity-0 group-hover:opacity-100 transition-opacity" @click="removeItem(i)" x-show="getItems(sections[activeSection].content).length > 1">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4 mt-2">
                                        <template x-if="sections[activeSection].section_type?.slug === 'experience'">
                                            <>
                                                <div>
                                                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Perusahaan</label>
                                                    <input type="text" x-model="item.company" @input.debounce.500ms="updateSection" class="w-full bg-white border border-gray-200 text-black text-sm rounded-lg px-3 py-2 focus:ring-black focus:border-black outline-none transition-colors font-semibold" placeholder="Nama Perusahaan">
                                                </div>
                                                <div>
                                                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Posisi</label>
                                                    <input type="text" x-model="item.position" @input.debounce.500ms="updateSection" class="w-full bg-white border border-gray-200 text-black text-sm rounded-lg px-3 py-2 focus:ring-black focus:border-black outline-none transition-colors font-semibold" placeholder="Jabatan">
                                                </div>
                                            </>
                                        </template>

                                        <template x-if="sections[activeSection].section_type?.slug === 'education'">
                                            <>
                                                <div>
                                                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Institusi</label>
                                                    <input type="text" x-model="item.institution" @input.debounce.500ms="updateSection" class="w-full bg-white border border-gray-200 text-black text-sm rounded-lg px-3 py-2 focus:ring-black focus:border-black outline-none transition-colors font-semibold" placeholder="Nama Universitas / Sekolah">
                                                </div>
                                                <div>
                                                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Gelar / Jurusan</label>
                                                    <input type="text" x-model="item.degree" @input.debounce.500ms="updateSection" class="w-full bg-white border border-gray-200 text-black text-sm rounded-lg px-3 py-2 focus:ring-black focus:border-black outline-none transition-colors font-semibold" placeholder="S.Kom Teknik Informatika">
                                                </div>
                                            </>
                                        </template>

                                        <template x-if="sections[activeSection].section_type?.slug === 'organization'">
                                            <>
                                                <div>
                                                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Organisasi</label>
                                                    <input type="text" x-model="item.organization" @input.debounce.500ms="updateSection" class="w-full bg-white border border-gray-200 text-black text-sm rounded-lg px-3 py-2 focus:ring-black focus:border-black outline-none transition-colors font-semibold" placeholder="Nama Organisasi">
                                                </div>
                                                <div>
                                                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Peran</label>
                                                    <input type="text" x-model="item.role" @input.debounce.500ms="updateSection" class="w-full bg-white border border-gray-200 text-black text-sm rounded-lg px-3 py-2 focus:ring-black focus:border-black outline-none transition-colors font-semibold" placeholder="Ketua / Anggota">
                                                </div>
                                            </>
                                        </template>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Mulai</label>
                                            <input type="text" x-model="item.start_date" @input.debounce.500ms="updateSection" class="w-full bg-white border border-gray-200 text-black text-sm rounded-lg px-3 py-2 focus:ring-black focus:border-black outline-none transition-colors" placeholder="Jan 2020">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Selesai</label>
                                            <input type="text" x-model="item.end_date" @input.debounce.500ms="updateSection" class="w-full bg-white border border-gray-200 text-black text-sm rounded-lg px-3 py-2 focus:ring-black focus:border-black outline-none transition-colors" placeholder="Sekarang">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Deskripsi Tugas & Pencapaian</label>
                                        <textarea x-model="item.description" @input.debounce.500ms="updateSection" class="w-full bg-white border border-gray-200 text-black text-sm rounded-lg px-3 py-2 focus:ring-black focus:border-black outline-none transition-colors min-h-[80px] leading-relaxed" placeholder="Jelaskan kontribusi Anda..."></textarea>
                                    </div>
                                </div>
                            </template>
                            <button class="w-full border-2 border-dashed border-gray-200 text-gray-500 font-bold text-xs py-3 rounded-xl hover:border-black hover:text-black hover:bg-gray-50 transition-all" @click="addItem">+ Tambah Item Baru</button>
                        </div>

                        {{-- Form Tipe: Project --}}
                        <div x-show="sections[activeSection].section_type?.slug === 'project'">
                            <template x-for="(item, i) in getItems(sections[activeSection].content)" :key="i">
                                <div class="bg-gray-50 border border-gray-100 rounded-2xl p-5 mb-4 relative group">
                                    <button class="absolute top-3 right-3 text-gray-400 hover:text-red-500 bg-white rounded-full p-1 shadow-sm opacity-0 group-hover:opacity-100 transition-opacity" @click="removeItem(i)" x-show="getItems(sections[activeSection].content).length > 1">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                    <div class="mb-4 mt-2">
                                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Nama Proyek</label>
                                        <input type="text" x-model="item.project_name" @input.debounce.500ms="updateSection" class="w-full bg-white border border-gray-200 text-black text-sm font-semibold rounded-lg px-3 py-2 focus:ring-black focus:border-black outline-none transition-colors" placeholder="Aplikasi Manajemen SatSet">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Deskripsi Proyek</label>
                                        <textarea x-model="item.description" @input.debounce.500ms="updateSection" class="w-full bg-white border border-gray-200 text-black text-sm rounded-lg px-3 py-2 focus:ring-black focus:border-black outline-none transition-colors min-h-[80px]" placeholder="Penjelasan tentang teknologi dan fitur proyek..."></textarea>
                                    </div>
                                </div>
                            </template>
                            <button class="w-full border-2 border-dashed border-gray-200 text-gray-500 font-bold text-xs py-3 rounded-xl hover:border-black hover:text-black hover:bg-gray-50 transition-all" @click="addItem">+ Tambah Proyek</button>
                        </div>

                        {{-- Form Tipe: Achievement --}}
                        <div x-show="sections[activeSection].section_type?.slug === 'achievement'">
                            <template x-for="(item, i) in getItems(sections[activeSection].content)" :key="i">
                                <div class="bg-gray-50 border border-gray-100 rounded-2xl p-5 mb-4 relative group">
                                    <button class="absolute top-3 right-3 text-gray-400 hover:text-red-500 bg-white rounded-full p-1 shadow-sm opacity-0 group-hover:opacity-100 transition-opacity" @click="removeItem(i)" x-show="getItems(sections[activeSection].content).length > 1">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-4 mt-2">
                                        <div class="sm:col-span-3">
                                            <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Judul Penghargaan</label>
                                            <input type="text" x-model="item.title" @input.debounce.500ms="updateSection" class="w-full bg-white border border-gray-200 text-black text-sm font-semibold rounded-lg px-3 py-2 focus:ring-black focus:border-black outline-none transition-colors" placeholder="Juara 1 Web Design">
                                        </div>
                                        <div class="sm:col-span-1">
                                            <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Tahun</label>
                                            <input type="text" x-model="item.achievement_year" @input.debounce.500ms="updateSection" class="w-full bg-white border border-gray-200 text-black text-sm font-semibold rounded-lg px-3 py-2 focus:ring-black focus:border-black outline-none transition-colors" placeholder="2025">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Keterangan Singkat</label>
                                        <textarea x-model="item.description" @input.debounce.500ms="updateSection" class="w-full bg-white border border-gray-200 text-black text-sm rounded-lg px-3 py-2 focus:ring-black focus:border-black outline-none transition-colors min-h-[60px]"></textarea>
                                    </div>
                                </div>
                            </template>
                            <button class="w-full border-2 border-dashed border-gray-200 text-gray-500 font-bold text-xs py-3 rounded-xl hover:border-black hover:text-black hover:bg-gray-50 transition-all" @click="addItem">+ Tambah Penghargaan</button>
                        </div>

                        {{-- Form Tipe: Certification --}}
                        <div x-show="sections[activeSection].section_type?.slug === 'certification'">
                            <template x-for="(item, i) in getItems(sections[activeSection].content)" :key="i">
                                <div class="bg-gray-50 border border-gray-100 rounded-2xl p-5 mb-4 relative group">
                                    <button class="absolute top-3 right-3 text-gray-400 hover:text-red-500 bg-white rounded-full p-1 shadow-sm opacity-0 group-hover:opacity-100 transition-opacity" @click="removeItem(i)" x-show="getItems(sections[activeSection].content).length > 1">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4 mt-2">
                                        <div>
                                            <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Nama Sertifikasi</label>
                                            <input type="text" x-model="item.name" @input.debounce.500ms="updateSection" class="w-full bg-white border border-gray-200 text-black text-sm font-semibold rounded-lg px-3 py-2 focus:ring-black focus:border-black outline-none transition-colors" placeholder="AWS Cloud Practitioner">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Lembaga Penerbit</label>
                                            <input type="text" x-model="item.issuer" @input.debounce.500ms="updateSection" class="w-full bg-white border border-gray-200 text-black text-sm font-semibold rounded-lg px-3 py-2 focus:ring-black focus:border-black outline-none transition-colors" placeholder="Amazon Web Services">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Tanggal Terbit</label>
                                        <input type="text" x-model="item.issuer_date" @input.debounce.500ms="updateSection" class="w-full bg-white border border-gray-200 text-black text-sm rounded-lg px-3 py-2 focus:ring-black focus:border-black outline-none transition-colors" placeholder="Agustus 2024">
                                    </div>
                                </div>
                            </template>
                            <button class="w-full border-2 border-dashed border-gray-200 text-gray-500 font-bold text-xs py-3 rounded-xl hover:border-black hover:text-black hover:bg-gray-50 transition-all" @click="addItem">+ Tambah Sertifikasi</button>
                        </div>

                        {{-- Form Tipe: Skill --}}
                        <div x-show="sections[activeSection].section_type?.slug === 'skill'">
                            <div class="bg-gray-50 border border-gray-100 rounded-2xl p-5 mb-4">
                                <div class="flex gap-4 mb-2 px-1">
                                    <div class="text-[10px] font-bold text-gray-500 uppercase tracking-wider flex-1">Keahlian (Skill)</div>
                                    <div class="text-[10px] font-bold text-gray-500 uppercase tracking-wider w-1/3">Kategori</div>
                                    <div class="w-6"></div>
                                </div>
                                <template x-for="(item, i) in getItems(sections[activeSection].content)" :key="i">
                                    <div class="flex gap-3 mb-3 items-center group">
                                        <input type="text" x-model="item.name" @input.debounce.500ms="updateSection" class="flex-1 bg-white border border-gray-200 text-black font-semibold text-sm rounded-lg px-3 py-2 focus:ring-black focus:border-black outline-none transition-colors shadow-sm" placeholder="Laravel, PostgreSQL...">
                                        <input type="text" x-model="item.category" @input.debounce.500ms="updateSection" class="w-1/3 bg-white border border-gray-200 text-black text-sm rounded-lg px-3 py-2 focus:ring-black focus:border-black outline-none transition-colors shadow-sm" placeholder="Backend">
                                        <button class="text-gray-300 hover:text-red-500 w-6 h-6 flex items-center justify-center rounded-full hover:bg-red-50 transition-colors" @click="removeSkillItem(i)" tabindex="-1">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </div>
                                </template>
                            </div>
                            <button class="w-full border-2 border-dashed border-gray-200 text-gray-500 font-bold text-xs py-3 rounded-xl hover:border-black hover:text-black hover:bg-gray-50 transition-all" @click="addSkillItem">+ Tambah Keahlian</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- PANEL KANAN: Live Preview --}}
        <div class="hidden lg:flex w-1/2 bg-gray-100 flex-col items-center justify-start pt-8 pb-16 px-8 overflow-y-auto custom-scrollbar relative border-l border-gray-300 shadow-inner">
            <div class="w-full max-w-[210mm]">
                <div class="flex items-center justify-between mb-4 px-2">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest bg-gray-200 px-3 py-1 rounded-full">Pratinjau Kertas A4</span>
                    <div class="flex items-center gap-1.5 text-xs font-bold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-100" x-show="previewLoaded">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        Sinkronisasi Aktif
                    </div>
                </div>

                <div class="w-full bg-white rounded-xl overflow-hidden shadow-2xl transition-all duration-300 relative aspect-[1/1.414]">
                    <div x-show="isSaving" class="absolute inset-0 bg-white/40 backdrop-blur-[1px] z-10 flex items-center justify-center transition-opacity"></div>
                    <iframe id="previewFrame" srcdoc="{{ $previewHtml }}" class="w-full h-full border-0 block absolute inset-0"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function cvEditor(cvId, batchId, masterDataSummary) {
    return {
        cvId, batchId, masterDataSummary,
        csrfToken: '{{ csrf_token() }}',
        form: {
            company_name: '{{ $cv->company_name }}',
            position_name: '{{ $cv->position_name }}',
            template_id: {{ $cv->template_id ?? 0 }},
            status: '{{ $cv->status }}',
        },
        sections: @json($cv->sections->load('sectionType')),
        activeSection: null,
        showAddSection: false,
        newSectionType: '',
        previewLoaded: true,
        saved: true,
        isSaving: false,

        getItems(content) {
            if (Array.isArray(content)) return content;
            if (content && typeof content === 'object') return [content];
            return [];
        },

        selectSection(idx) { this.activeSection = idx; },

        addNewSection() {
            if (!this.newSectionType) return;
            const types = @json($sectionTypes->keyBy('id'));
            const t = types[this.newSectionType];
            this.sections.push({
                id: null, cv_id: this.cvId, section_type_id: parseInt(this.newSectionType),
                section_type: t, title: t.name,
                content: this.defaultContent(t.slug),
            });
            this.activeSection = this.sections.length - 1;
            this.showAddSection = false;
            this.newSectionType = '';
            this.updateSection();
        },

        defaultContent(slug) {
            const m = {
                summary: { text: '' },
                experience: [{ company: '', position: '', start_date: '', end_date: '', description: '' }],
                education: [{ institution: '', degree: '', start_date: '', end_date: '', description: '' }],
                organization: [{ organization: '', role: '', start_date: '', end_date: '', description: '' }],
                skill: [{ name: '', category: '' }],
                project: [{ project_name: '', description: '' }],
                achievement: [{ title: '', description: '', achievement_year: '' }],
                certification: [{ name: '', issuer: '', issuer_date: '' }],
            };
            return m[slug] || {};
        },

        addItem() {
            const slug = this.sections[this.activeSection]?.section_type?.slug;
            const def = this.defaultContent(slug);
            const content = this.sections[this.activeSection].content;
            if (Array.isArray(content)) {
                content.push(def[0] || {});
                this.updateSection();
            }
        },

        removeItem(i) {
            const content = this.sections[this.activeSection].content;
            if (Array.isArray(content)) { content.splice(i, 1); this.updateSection(); }
        },

        addSkillItem() { this.addItem(); },
        removeSkillItem(i) { this.removeItem(i); },

        hasMasterData(slug) {
            const mapping = {
                'project': 'projects',
                'certification': 'certifications',
                'achievement': 'achievements',
                'skill': 'skills'
            };
            const key = mapping[slug];
            return key && this.masterDataSummary[key] > 0;
        },

        async removeSection(idx) {
            this.sections.splice(idx, 1);
            if (this.activeSection === idx) this.activeSection = null;
            else if (this.activeSection > idx) this.activeSection--;

            this.isSaving = true;
            await this.updatePreview();
            this.isSaving = false;
        },

        // Triggered by CV Settings changes (Company, Position, Template, Status)
        async updateCVSettings() {
            this.isSaving = true;
            this.saved = false;
            await this.saveCV();
            await this.updatePreview();
            this.isSaving = false;
            this.saved = true;
        },

        // Triggered by typing inside the section editor
        async updateSection() {
            const s = this.sections[this.activeSection];
            if (!s) return;

            this.isSaving = true;
            this.saved = false;

            try {
                const r = await fetch(`/cv-batches/${this.batchId}/cvs/${this.cvId}/update-section`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': this.csrfToken, Accept: 'application/json' },
                    body: JSON.stringify({ section_type_id: s.section_type_id, title: s.title, content: JSON.stringify(s.content) }),
                });
                const d = await r.json();
                if (d.html) {
                    this.updatePreviewFrame(d.html);
                }
            } catch (e) {
                console.error(e);
            } finally {
                this.isSaving = false;
                this.saved = true;
            }
        },

        async updatePreview() {
            try {
                const r = await fetch(`/cv-batches/${this.batchId}/cvs/${this.cvId}/preview`);
                const d = await r.json();
                if (d.html) { this.updatePreviewFrame(d.html); }
            } catch (e) { console.error(e); }
        },

        updatePreviewFrame(html) {
            const f = document.getElementById('previewFrame');
            if (f) f.srcdoc = html;
        },

        async saveCV() {
            try {
                await fetch(`/cv-batches/${this.batchId}/cvs/${this.cvId}`, {
                    method: 'PUT', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': this.csrfToken, Accept: 'application/json' },
                    body: JSON.stringify(this.form),
                });
            } catch (e) { console.error(e); }
        },

        async saveToLibrary() {
            const s = this.sections[this.activeSection];
            if (!s) return;
            const name = prompt('Simpan versi komponen ini dengan nama:', s.title);
            if (!name) return;
            try {
                await fetch('{{ route('section-library.store') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': this.csrfToken, Accept: 'application/json' },
                    body: JSON.stringify({ section_type_id: s.section_type_id, name, content: JSON.stringify(s.content) }),
                });
                alert('Tersimpan di Library Master Data.');
            } catch (e) { console.error(e); }
        },

        async loadFromLibrary() {
            const s = this.sections[this.activeSection];
            if (!s) return;
            try {
                const r = await fetch(`/section-library/by-type/${s.section_type_id}`);
                const items = await r.json();
                if (!items.length) { alert('Belum ada riwayat yang tersimpan untuk kategori ini.'); return; }
                const opts = items.map((x, i) => `${i+1}. ${x.name}`).join('\n');
                const choice = prompt(`Ketik nomor versi yang ingin digunakan:\n\n${opts}`);
                if (!choice) return;
                const idx = parseInt(choice) - 1;
                if (idx < 0 || idx >= items.length) { alert('Pilihan tidak valid.'); return; }
                const item = items[idx];
                s.title = item.name;
                s.content = item.content;
                await this.updateSection();
            } catch (e) { console.error(e); }
        },

        async importFromMasterData() {
            const s = this.sections[this.activeSection];
            if (!s || !s.section_type?.slug) return;
            
            const slug = s.section_type.slug;
            if (!['project','certification','achievement','skill'].includes(slug)) {
                alert('Import hanya tersedia untuk: Project, Certification, Achievement, Skill');
                return;
            }

            if (!confirm(`Import data ${slug} dari Master Data? Ini akan menggantikan konten yang ada.`)) return;

            this.isSaving = true;
            try {
                const r = await fetch(`/cv-batches/${this.batchId}/cvs/${this.cvId}/import-master-data`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': this.csrfToken, Accept: 'application/json' },
                    body: JSON.stringify({ section_slug: slug }),
                });
                const d = await r.json();
                if (d.success && d.sections) {
                    this.sections = d.sections;
                    if (d.html) {
                        this.updatePreviewFrame(d.html);
                    }
                    alert('Data berhasil diimport dari Master Data!');
                }
            } catch (e) {
                console.error(e);
                alert('Gagal mengimport data. Silakan coba lagi.');
            } finally {
                this.isSaving = false;
            }
        },
    };
}
</script>
@endpush

@extends('layouts.app')
@section('title', 'Master Data')
@section('content')
<div class="p-6 lg:p-10 max-w-6xl mx-auto w-full" x-data="masterData()">
    <div class="mb-8">
        <h1 class="text-3xl font-black tracking-tight text-black">Master Data</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola data riwayat yang dapat digunakan berulang kali untuk CV Anda</p>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-100 text-green-700 text-sm font-medium p-4 rounded-2xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-wrap gap-2 mb-8 bg-gray-50 p-1.5 rounded-full w-fit border border-gray-100 shadow-sm inline-flex">
        <button class="px-6 py-2.5 text-sm rounded-full font-bold transition-all duration-300" :class="activeTab === 'projects' ? 'bg-black text-white shadow-md' : 'text-gray-500 hover:text-black hover:bg-gray-200'" @click="activeTab='projects'">Proyek</button>
        <button class="px-6 py-2.5 text-sm rounded-full font-bold transition-all duration-300" :class="activeTab === 'certifications' ? 'bg-black text-white shadow-md' : 'text-gray-500 hover:text-black hover:bg-gray-200'" @click="activeTab='certifications'">Sertifikasi</button>
        <button class="px-6 py-2.5 text-sm rounded-full font-bold transition-all duration-300" :class="activeTab === 'achievements' ? 'bg-black text-white shadow-md' : 'text-gray-500 hover:text-black hover:bg-gray-200'" @click="activeTab='achievements'">Penghargaan</button>
        <button class="px-6 py-2.5 text-sm rounded-full font-bold transition-all duration-300" :class="activeTab === 'skills' ? 'bg-black text-white shadow-md' : 'text-gray-500 hover:text-black hover:bg-gray-200'" @click="activeTab='skills'">Keahlian</button>
    </div>

    <div x-show="activeTab === 'projects'">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-black">Daftar Proyek</h2>
            <button class="bg-black text-white px-5 py-2.5 rounded-full text-sm font-semibold hover:bg-gray-800 transition-all shadow-sm flex items-center gap-2" @click="openProjectModal(null)">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Proyek
            </button>
        </div>
        <div class="space-y-4">
            @forelse ($projects as $item)
                <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-[0_2px_15px_rgba(0,0,0,0.02)] hover:shadow-[0_10px_30px_rgba(0,0,0,0.06)] hover:border-gray-200 transition-all duration-300 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div class="flex-1">
                        <div class="text-lg font-bold text-black">{{ $item->project_name }}</div>
                        <div class="text-sm font-medium text-gray-500 mt-1">{{ $item->description ?: 'Belum ada deskripsi' }}</div>
                        @if ($item->start_date)
                            <div class="text-xs font-bold text-gray-400 mt-3 uppercase tracking-wider bg-gray-50 px-3 py-1.5 rounded-lg w-fit border border-gray-100">
                                {{ $item->start_date->format('d M Y') }} sampai {{ $item->end_date?->format('d M Y') ?? 'Sekarang' }}
                            </div>
                        @endif
                    </div>
                    <div class="flex items-center gap-2 w-full md:w-auto mt-4 md:mt-0">
                        <button class="w-full md:w-auto px-4 py-2 bg-gray-50 text-black font-semibold text-sm rounded-xl hover:bg-gray-100 transition-colors" @click="openProjectModal({id:{{$item->id}},name:'{{$item->project_name}}',desc:'{{$item->description}}',start:'{{$item->start_date?->format('Y-m-d')}}',end:'{{$item->end_date?->format('Y-m-d')}}'})">Edit</button>
                        <form method="POST" action="{{ route('master-data.projects.destroy', $item) }}" onsubmit="return confirm('Hapus proyek ini secara permanen?')" class="w-full md:w-auto">
                            @csrf @method('DELETE')
                            <button class="w-full md:w-auto px-4 py-2 bg-red-50 text-red-600 font-semibold text-sm rounded-xl hover:bg-red-100 transition-colors">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-16 bg-white rounded-3xl border border-dashed border-gray-300">
                    <p class="text-sm font-semibold text-gray-500">Belum ada data proyek</p>
                </div>
            @endforelse
        </div>
    </div>

    <div x-show="activeTab === 'certifications'" x-cloak>
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-black">Daftar Sertifikasi</h2>
            <button class="bg-black text-white px-5 py-2.5 rounded-full text-sm font-semibold hover:bg-gray-800 transition-all shadow-sm flex items-center gap-2" @click="openCertModal(null)">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Sertifikasi
            </button>
        </div>
        <div class="space-y-4">
            @forelse ($certifications as $item)
                <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-[0_2px_15px_rgba(0,0,0,0.02)] hover:shadow-[0_10px_30px_rgba(0,0,0,0.06)] hover:border-gray-200 transition-all duration-300 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div class="flex-1">
                        <div class="text-lg font-bold text-black">{{ $item->name }}</div>
                        <div class="flex items-center gap-2 mt-2 text-xs font-bold text-gray-500 uppercase tracking-wider">
                            <span class="bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-100">{{ $item->issuer }}</span>
                            @if($item->issuer_date)
                                <span class="bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-100">{{ $item->issuer_date->format('d M Y') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-2 w-full md:w-auto mt-4 md:mt-0">
                        <button class="w-full md:w-auto px-4 py-2 bg-gray-50 text-black font-semibold text-sm rounded-xl hover:bg-gray-100 transition-colors" @click="openCertModal({id:{{$item->id}},name:'{{$item->name}}',issuer:'{{$item->issuer}}',date:'{{$item->issuer_date?->format('Y-m-d')}}'})">Edit</button>
                        <form method="POST" action="{{ route('master-data.certifications.destroy', $item) }}" onsubmit="return confirm('Hapus sertifikasi ini secara permanen?')" class="w-full md:w-auto">
                            @csrf @method('DELETE')
                            <button class="w-full md:w-auto px-4 py-2 bg-red-50 text-red-600 font-semibold text-sm rounded-xl hover:bg-red-100 transition-colors">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-16 bg-white rounded-3xl border border-dashed border-gray-300">
                    <p class="text-sm font-semibold text-gray-500">Belum ada data sertifikasi</p>
                </div>
            @endforelse
        </div>
    </div>

    <div x-show="activeTab === 'achievements'" x-cloak>
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-black">Daftar Penghargaan</h2>
            <button class="bg-black text-white px-5 py-2.5 rounded-full text-sm font-semibold hover:bg-gray-800 transition-all shadow-sm flex items-center gap-2" @click="openAchieveModal(null)">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Penghargaan
            </button>
        </div>
        <div class="space-y-4">
            @forelse ($achievements as $item)
                <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-[0_2px_15px_rgba(0,0,0,0.02)] hover:shadow-[0_10px_30px_rgba(0,0,0,0.06)] hover:border-gray-200 transition-all duration-300 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div class="flex-1">
                        <div class="text-lg font-bold text-black">{{ $item->title }}</div>
                        <div class="text-sm font-medium text-gray-500 mt-1">{{ Str::limit($item->description, 100) }}</div>
                        @if($item->achievement_year)
                            <div class="mt-3 text-xs font-bold text-gray-500 uppercase tracking-wider bg-gray-50 px-3 py-1.5 rounded-lg w-fit border border-gray-100">
                                Tahun {{ $item->achievement_year }}
                            </div>
                        @endif
                    </div>
                    <div class="flex items-center gap-2 w-full md:w-auto mt-4 md:mt-0">
                        <button class="w-full md:w-auto px-4 py-2 bg-gray-50 text-black font-semibold text-sm rounded-xl hover:bg-gray-100 transition-colors" @click="openAchieveModal({id:{{$item->id}},title:'{{$item->title}}',desc:'{{$item->description}}',year:'{{$item->achievement_year}}'})">Edit</button>
                        <form method="POST" action="{{ route('master-data.achievements.destroy', $item) }}" onsubmit="return confirm('Hapus penghargaan ini secara permanen?')" class="w-full md:w-auto">
                            @csrf @method('DELETE')
                            <button class="w-full md:w-auto px-4 py-2 bg-red-50 text-red-600 font-semibold text-sm rounded-xl hover:bg-red-100 transition-colors">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-16 bg-white rounded-3xl border border-dashed border-gray-300">
                    <p class="text-sm font-semibold text-gray-500">Belum ada data penghargaan</p>
                </div>
            @endforelse
        </div>
    </div>

    <div x-show="activeTab === 'skills'" x-cloak>
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-black">Daftar Keahlian</h2>
            <button class="bg-black text-white px-5 py-2.5 rounded-full text-sm font-semibold hover:bg-gray-800 transition-all shadow-sm flex items-center gap-2" @click="openSkillModal(null)">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Keahlian
            </button>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse ($skills as $item)
                <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-[0_2px_15px_rgba(0,0,0,0.02)] hover:shadow-[0_10px_30px_rgba(0,0,0,0.06)] hover:border-gray-200 transition-all duration-300 flex justify-between items-center">
                    <div>
                        <div class="text-lg font-bold text-black">{{ $item->name }}</div>
                        <div class="text-xs font-bold text-gray-400 mt-1 uppercase tracking-wider">{{ $item->category }}</div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <button class="p-2 bg-gray-50 text-black rounded-lg hover:bg-gray-100 transition-colors" @click="openSkillModal({id:{{$item->id}},name:'{{$item->name}}',cat:'{{$item->category}}'})">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </button>
                        <form method="POST" action="{{ route('master-data.skills.destroy', $item) }}" onsubmit="return confirm('Hapus keahlian ini secara permanen?')">
                            @csrf @method('DELETE')
                            <button class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 bg-white rounded-3xl border border-dashed border-gray-300">
                    <p class="text-sm font-semibold text-gray-500">Belum ada data keahlian</p>
                </div>
            @endforelse
        </div>
    </div>

    <dialog id="projectModal" class="modal backdrop-blur-sm" x-ref="projectModal">
        <div class="modal-box bg-white rounded-3xl p-8 border border-gray-100 shadow-2xl">
            <h3 class="font-black text-2xl text-black mb-6" x-text="projectEditId ? 'Edit Proyek' : 'Proyek Baru'"></h3>
            <form :action="projectEditId ? '{{url('master-data/projects')}}/' + projectEditId : '{{ route('master-data.projects.store') }}'" method="POST">
                @csrf
                <input type="hidden" name="_method" :value="projectEditId ? 'PUT' : 'POST'">
                <div class="space-y-5">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Nama Proyek</label>
                        <input type="text" name="project_name" x-model="projectForm.name" required class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-2xl focus:ring-black focus:border-black p-4 transition-colors">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Deskripsi</label>
                        <textarea name="description" x-model="projectForm.desc" class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-2xl focus:ring-black focus:border-black p-4 min-h-[100px] transition-colors"></textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Tanggal Mulai</label>
                            <input type="date" name="start_date" x-model="projectForm.start" class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-2xl focus:ring-black focus:border-black p-4 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Tanggal Selesai</label>
                            <input type="date" name="end_date" x-model="projectForm.end" class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-2xl focus:ring-black focus:border-black p-4 transition-colors">
                        </div>
                    </div>
                </div>
                <div class="modal-action mt-8 gap-3">
                    <button type="button" class="px-6 py-3 bg-gray-50 text-black font-semibold text-sm rounded-full hover:bg-gray-100 transition-colors" @click="$refs.projectModal.close()">Batal</button>
                    <button type="submit" class="px-8 py-3 bg-black text-white font-semibold text-sm rounded-full hover:bg-gray-800 transition-colors">Simpan Data</button>
                </div>
            </form>
        </div>
        <form method="dialog" class="modal-backdrop">
            <button>close</button>
        </form>
    </dialog>

    <dialog id="certModal" class="modal backdrop-blur-sm" x-ref="certModal">
        <div class="modal-box bg-white rounded-3xl p-8 border border-gray-100 shadow-2xl">
            <h3 class="font-black text-2xl text-black mb-6" x-text="certEditId ? 'Edit Sertifikasi' : 'Sertifikasi Baru'"></h3>
            <form :action="certEditId ? '{{url('master-data/certifications')}}/' + certEditId : '{{ route('master-data.certifications.store') }}'" method="POST">
                @csrf
                <input type="hidden" name="_method" :value="certEditId ? 'PUT' : 'POST'">
                <div class="space-y-5">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Nama Sertifikasi</label>
                        <input type="text" name="name" x-model="certForm.name" required class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-2xl focus:ring-black focus:border-black p-4 transition-colors">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Penerbit</label>
                        <input type="text" name="issuer" x-model="certForm.issuer" required class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-2xl focus:ring-black focus:border-black p-4 transition-colors">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Tanggal Terbit</label>
                        <input type="date" name="issuer_date" x-model="certForm.date" class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-2xl focus:ring-black focus:border-black p-4 transition-colors">
                    </div>
                </div>
                <div class="modal-action mt-8 gap-3">
                    <button type="button" class="px-6 py-3 bg-gray-50 text-black font-semibold text-sm rounded-full hover:bg-gray-100 transition-colors" @click="$refs.certModal.close()">Batal</button>
                    <button type="submit" class="px-8 py-3 bg-black text-white font-semibold text-sm rounded-full hover:bg-gray-800 transition-colors">Simpan Data</button>
                </div>
            </form>
        </div>
        <form method="dialog" class="modal-backdrop">
            <button>close</button>
        </form>
    </dialog>

    <dialog id="achieveModal" class="modal backdrop-blur-sm" x-ref="achieveModal">
        <div class="modal-box bg-white rounded-3xl p-8 border border-gray-100 shadow-2xl">
            <h3 class="font-black text-2xl text-black mb-6" x-text="achieveEditId ? 'Edit Penghargaan' : 'Penghargaan Baru'"></h3>
            <form :action="achieveEditId ? '{{url('master-data/achievements')}}/' + achieveEditId : '{{ route('master-data.achievements.store') }}'" method="POST">
                @csrf
                <input type="hidden" name="_method" :value="achieveEditId ? 'PUT' : 'POST'">
                <div class="space-y-5">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Judul Penghargaan</label>
                        <input type="text" name="title" x-model="achieveForm.title" required class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-2xl focus:ring-black focus:border-black p-4 transition-colors">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Deskripsi</label>
                        <textarea name="description" x-model="achieveForm.desc" class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-2xl focus:ring-black focus:border-black p-4 min-h-[100px] transition-colors"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Tahun</label>
                        <input type="number" name="achievement_year" x-model="achieveForm.year" class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-2xl focus:ring-black focus:border-black p-4 transition-colors">
                    </div>
                </div>
                <div class="modal-action mt-8 gap-3">
                    <button type="button" class="px-6 py-3 bg-gray-50 text-black font-semibold text-sm rounded-full hover:bg-gray-100 transition-colors" @click="$refs.achieveModal.close()">Batal</button>
                    <button type="submit" class="px-8 py-3 bg-black text-white font-semibold text-sm rounded-full hover:bg-gray-800 transition-colors">Simpan Data</button>
                </div>
            </form>
        </div>
        <form method="dialog" class="modal-backdrop">
            <button>close</button>
        </form>
    </dialog>

    <dialog id="skillModal" class="modal backdrop-blur-sm" x-ref="skillModal">
        <div class="modal-box bg-white rounded-3xl p-8 border border-gray-100 shadow-2xl">
            <h3 class="font-black text-2xl text-black mb-6" x-text="skillEditId ? 'Edit Keahlian' : 'Keahlian Baru'"></h3>
            <form :action="skillEditId ? '{{url('master-data/skills')}}/' + skillEditId : '{{ route('master-data.skills.store') }}'" method="POST">
                @csrf
                <input type="hidden" name="_method" :value="skillEditId ? 'PUT' : 'POST'">
                <div class="space-y-5">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Nama Keahlian</label>
                        <input type="text" name="name" x-model="skillForm.name" required class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-2xl focus:ring-black focus:border-black p-4 transition-colors">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Kategori (Contoh: Backend, Database)</label>
                        <input type="text" name="category" x-model="skillForm.cat" required class="w-full bg-gray-50 border border-gray-200 text-black text-sm rounded-2xl focus:ring-black focus:border-black p-4 transition-colors">
                    </div>
                </div>
                <div class="modal-action mt-8 gap-3">
                    <button type="button" class="px-6 py-3 bg-gray-50 text-black font-semibold text-sm rounded-full hover:bg-gray-100 transition-colors" @click="$refs.skillModal.close()">Batal</button>
                    <button type="submit" class="px-8 py-3 bg-black text-white font-semibold text-sm rounded-full hover:bg-gray-800 transition-colors">Simpan Data</button>
                </div>
            </form>
        </div>
        <form method="dialog" class="modal-backdrop">
            <button>close</button>
        </form>
    </dialog>
</div>

@push('scripts')
<script>
function masterData() {
    return {
        activeTab: 'projects',

        projectEditId: null,
        projectForm: { name: '', desc: '', start: '', end: '' },
        openProjectModal(data) {
            this.projectEditId = data?.id ?? null;
            this.projectForm = { name: data?.name ?? '', desc: data?.desc ?? '', start: data?.start ?? '', end: data?.end ?? '' };
            this.$refs.projectModal.showModal();
        },

        certEditId: null,
        certForm: { name: '', issuer: '', date: '' },
        openCertModal(data) {
            this.certEditId = data?.id ?? null;
            this.certForm = { name: data?.name ?? '', issuer: data?.issuer ?? '', date: data?.date ?? '' };
            this.$refs.certModal.showModal();
        },

        achieveEditId: null,
        achieveForm: { title: '', desc: '', year: '' },
        openAchieveModal(data) {
            this.achieveEditId = data?.id ?? null;
            this.achieveForm = { title: data?.title ?? '', desc: data?.desc ?? '', year: data?.year ?? '' };
            this.$refs.achieveModal.showModal();
        },

        skillEditId: null,
        skillForm: { name: '', cat: '' },
        openSkillModal(data) {
            this.skillEditId = data?.id ?? null;
            this.skillForm = { name: data?.name ?? '', cat: data?.cat ?? '' };
            this.$refs.skillModal.showModal();
        },
    };
}
</script>
@endpush
@endsection

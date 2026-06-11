@extends('layouts.app')
@section('title', $template ? 'Edit Template' : 'Buat Template Baru')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<style>
.ql-toolbar.ql-snow {
    border: none !important;
    padding: 0 !important;
    font-family: inherit;
}
.ql-container.ql-snow {
    border: none !important;
}
.editor-paper {
    width: 210mm;
    min-height: 297mm;
    background: #ffffff;
    margin: 2rem auto;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08), 0 2px 10px rgba(0,0,0,0.03);
    border-radius: 4px;
    padding: 20mm;
}
#quilHtml .ql-editor {
    font-family: 'Helvetica', 'Arial', sans-serif;
    font-size: 14px;
    line-height: 1.6;
    min-height: 100%;
    color: #111827;
    padding: 0;
}
#quilHtml .ql-editor .section-placeholder {
    display: inline-block;
    background: #e0f2fe;
    color: #0369a1;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 12px;
    border: 1px solid #7dd3fc;
    margin: 0 2px;
    cursor: default;
    user-select: none;
}
#quilHtml .ql-editor .section-placeholder.block-start {
    background: #fef08a;
    color: #854d0e;
    border-color: #fde047;
}
#quilHtml .ql-editor .section-placeholder.block-end {
    background: #fef08a;
    color: #854d0e;
    border-color: #fde047;
}
hr.cv-divider {
    border: none;
    border-top: 2px solid #111827;
    margin: 1rem 0;
}
.ql-font-arial { font-family: 'Arial', sans-serif; }
.ql-font-times { font-family: 'Times New Roman', serif; }
.ql-font-courier { font-family: 'Courier New', monospace; }
.ql-font-georgia { font-family: 'Georgia', serif; }
</style>
@endpush

@section('content')
<div class="flex flex-col h-screen bg-[#f3f4f6] font-sans overflow-hidden">

    <form method="POST" action="{{ $template ? route('templates.update', $template) : route('templates.store') }}" id="templateForm" class="flex flex-col h-full">
        @csrf
        @if($template) @method('PUT') @endif

        <textarea name="html_template" id="htmlOutput" class="hidden">{{ $template?->html_template ?? old('html_template') }}</textarea>
        <textarea name="css_template" class="hidden">.cv-container { font-family: 'Helvetica', sans-serif; color: #333; line-height: 1.6; } hr.cv-divider { border: none; border-top: 2px solid #333; margin: 15px 0; }</textarea>

        <div class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between shrink-0 z-30 shadow-sm">
            <div class="flex items-center gap-4">
                <a href="{{ route('templates.index') }}" class="text-gray-400 hover:text-black transition-colors bg-gray-50 p-2 rounded-full hover:bg-gray-100">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <div class="w-px h-6 bg-gray-200"></div>
                <div class="flex flex-col gap-1">
                    <input type="text" name="name" value="{{ $template?->name ?? old('name') }}" required
                        class="text-lg font-black text-black bg-transparent outline-none placeholder-gray-300 focus:border-b focus:border-gray-300 w-64 md:w-96"
                        placeholder="Dokumen Tanpa Judul">
                    <input type="text" name="slug" value="{{ $template?->slug }}" placeholder="Slug URL (Opsional)"
                        class="text-xs font-semibold text-gray-400 bg-transparent outline-none placeholder-gray-300 w-64 md:w-96">
                </div>
            </div>

            <button type="submit" class="bg-black text-white px-6 py-2.5 rounded-full text-sm font-bold hover:bg-gray-800 transition-all shadow-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                Simpan Dokumen
            </button>
        </div>

        <div class="bg-white border-b border-gray-200 px-6 py-3 flex flex-wrap items-center gap-4 shrink-0 z-20 shadow-sm relative">

            <div id="toolbar-container" class="flex flex-wrap items-center gap-2">
                <span class="ql-formats bg-gray-50 px-2 py-1 rounded-lg border border-gray-100 flex items-center">
                    <select class="ql-font font-semibold text-sm outline-none bg-transparent">
                        <option selected>Helvetica</option>
                        <option value="arial">Arial</option>
                        <option value="times">Times New Roman</option>
                        <option value="courier">Courier New</option>
                        <option value="georgia">Georgia</option>
                    </select>
                    <select class="ql-header ml-2 font-semibold text-sm outline-none bg-transparent">
                        <option value="1">Heading 1</option>
                        <option value="2">Heading 2</option>
                        <option value="3">Heading 3</option>
                        <option selected>Normal</option>
                    </select>
                    <select class="ql-size ml-2 font-semibold text-sm outline-none bg-transparent">
                        <option value="small">Kecil</option>
                        <option selected>Normal</option>
                        <option value="large">Besar</option>
                        <option value="huge">Ekstra Besar</option>
                    </select>
                </span>

                <span class="ql-formats bg-gray-50 px-2 py-1 rounded-lg border border-gray-100 flex gap-1">
                    <button type="button" class="ql-bold"></button>
                    <button type="button" class="ql-italic"></button>
                    <button type="button" class="ql-underline"></button>
                    <button type="button" class="ql-strike"></button>
                </span>

                <span class="ql-formats bg-gray-50 px-2 py-1 rounded-lg border border-gray-100 flex gap-1">
                    <button type="button" class="ql-script" value="sub"></button>
                    <button type="button" class="ql-script" value="super"></button>
                </span>

                <span class="ql-formats bg-gray-50 px-2 py-1 rounded-lg border border-gray-100 flex gap-1">
                    <select class="ql-align"></select>
                    <button type="button" class="ql-list" value="ordered"></button>
                    <button type="button" class="ql-list" value="bullet"></button>
                    <button type="button" class="ql-indent" value="-1"></button>
                    <button type="button" class="ql-indent" value="+1"></button>
                </span>

                <span class="ql-formats bg-gray-50 px-2 py-1 rounded-lg border border-gray-100 flex gap-1">
                    <button type="button" class="ql-blockquote"></button>
                    <button type="button" class="ql-code-block"></button>
                </span>

                <span class="ql-formats bg-gray-50 px-2 py-1 rounded-lg border border-gray-100 flex gap-1">
                    <select class="ql-color"></select>
                    <select class="ql-background"></select>
                </span>

                <span class="ql-formats bg-gray-50 px-2 py-1 rounded-lg border border-gray-100 flex gap-1">
                    <button type="button" class="ql-image" title="Sisipkan Gambar"></button>
                    <button type="button" id="custom-divider" title="Sisipkan Garis Pembatas">
                        <svg class="w-4 h-4 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 12h16"/></svg>
                    </button>
                    <button type="button" class="ql-clean" title="Hapus Format"></button>
                </span>
            </div>

            <div class="w-px h-6 bg-gray-200 hidden md:block"></div>

            <div class="relative group" x-data="{ open: false }">
                <button type="button" @click="open = !open" @click.away="open = false" class="flex items-center gap-2 text-xs font-bold bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Sisipkan Variabel Data
                </button>

                <div x-show="open" x-transition class="absolute top-full left-0 mt-2 w-72 bg-white border border-gray-100 rounded-xl shadow-xl py-2 z-50 max-h-96 overflow-y-auto custom-scrollbar">
                    <div class="px-4 py-2 text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50 mb-1">Informasi Umum</div>
                    <button type="button" class="w-full text-left px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 hover:text-black transition-colors"
                        onclick="insertPlaceholder('&#123;&#123;company_name&#125;&#125;', 'Nama Perusahaan');">
                        Nama Perusahaan Tujuan
                    </button>
                    <button type="button" class="w-full text-left px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 hover:text-black transition-colors"
                        onclick="insertPlaceholder('&#123;&#123;position_name&#125;&#125;', 'Posisi Lamaran');">
                        Posisi yang Dilamar
                    </button>
                    
                    <div class="px-4 py-2 text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-t border-gray-50 mb-1 mt-2 bg-gray-50">Auto-Generate Section</div>
                    @foreach ($sectionTypes as $st)
                        <button type="button" class="w-full text-left px-4 py-1.5 text-sm font-semibold text-gray-700 hover:bg-gray-100 hover:text-black transition-colors"
                            onclick="insertPlaceholder('&#123;&#123;section:{{ $st->slug }}{{ in_array($st->slug, ['experience','education','organization','project','achievement','certification']) ? '[]' : '' }}&#125;&#125;', 'Auto Blok: {{ $st->name }}');">
                            Auto {{ $st->name }}
                        </button>
                    @endforeach

                    <div class="px-4 py-2 text-[10px] font-black text-indigo-500 uppercase tracking-widest border-b border-t border-indigo-50 mb-1 mt-2 bg-indigo-50">Sisipkan Blok Layout</div>
                    <div class="px-4 pb-2 text-[10px] text-gray-500 italic">Otomatis menyisipkan kerangka layout untuk Anda desain.</div>
                    @foreach ($sectionTypes as $st)
                        @if(in_array($st->slug, ['experience','education','organization','project','achievement','certification', 'skill']))
                            <button type="button" class="w-full text-left px-4 py-1.5 text-sm font-semibold text-indigo-700 hover:bg-indigo-100 transition-colors"
                                onclick="insertBlockLayout('{{ $st->slug }}', '{{ $st->name }}');">
                                Blok Layout {{ $st->name }}
                            </button>
                        @endif
                    @endforeach

                    <div class="px-4 py-2 text-[10px] font-black text-emerald-600 uppercase tracking-widest border-b border-t border-emerald-50 mb-1 mt-2 bg-emerald-50">Variabel Satuan</div>
                    <div class="grid grid-cols-2 gap-1 px-2">
                        <button type="button" class="text-left px-2 py-1 text-xs text-gray-600 hover:bg-emerald-100 rounded" onclick="insertPlaceholder('&#123;&#123;section_title&#125;&#125;', 'Judul Section');">Judul Section</button>
                        <button type="button" class="text-left px-2 py-1 text-xs text-gray-600 hover:bg-emerald-100 rounded" onclick="insertPlaceholder('&#123;&#123;company&#125;&#125;', 'Perusahaan');">Company</button>
                        <button type="button" class="text-left px-2 py-1 text-xs text-gray-600 hover:bg-emerald-100 rounded" onclick="insertPlaceholder('&#123;&#123;position&#125;&#125;', 'Posisi');">Position</button>
                        <button type="button" class="text-left px-2 py-1 text-xs text-gray-600 hover:bg-emerald-100 rounded" onclick="insertPlaceholder('&#123;&#123;start_date&#125;&#125;', 'Tgl Mulai');">Start Date</button>
                        <button type="button" class="text-left px-2 py-1 text-xs text-gray-600 hover:bg-emerald-100 rounded" onclick="insertPlaceholder('&#123;&#123;end_date&#125;&#125;', 'Tgl Selesai');">End Date</button>
                        <button type="button" class="text-left px-2 py-1 text-xs text-gray-600 hover:bg-emerald-100 rounded" onclick="insertPlaceholder('&#123;&#123;description&#125;&#125;', 'Deskripsi');">Description</button>
                        <button type="button" class="text-left px-2 py-1 text-xs text-gray-600 hover:bg-emerald-100 rounded" onclick="insertPlaceholder('&#123;&#123;project_name&#125;&#125;', 'Nama Proyek');">Project Name</button>
                        <button type="button" class="text-left px-2 py-1 text-xs text-gray-600 hover:bg-emerald-100 rounded" onclick="insertPlaceholder('&#123;&#123;institution&#125;&#125;', 'Institusi');">Institution</button>
                        <button type="button" class="text-left px-2 py-1 text-xs text-gray-600 hover:bg-emerald-100 rounded" onclick="insertPlaceholder('&#123;&#123;degree&#125;&#125;', 'Gelar');">Degree</button>
                        <button type="button" class="text-left px-2 py-1 text-xs text-gray-600 hover:bg-emerald-100 rounded" onclick="insertPlaceholder('&#123;&#123;organization&#125;&#125;', 'Organisasi');">Organization</button>
                        <button type="button" class="text-left px-2 py-1 text-xs text-gray-600 hover:bg-emerald-100 rounded" onclick="insertPlaceholder('&#123;&#123;role&#125;&#125;', 'Peran');">Role</button>
                        <button type="button" class="text-left px-2 py-1 text-xs text-gray-600 hover:bg-emerald-100 rounded" onclick="insertPlaceholder('&#123;&#123;title&#125;&#125;', 'Penghargaan');">Title</button>
                        <button type="button" class="text-left px-2 py-1 text-xs text-gray-600 hover:bg-emerald-100 rounded" onclick="insertPlaceholder('&#123;&#123;achievement_year&#125;&#125;', 'Tahun');">Year</button>
                        <button type="button" class="text-left px-2 py-1 text-xs text-gray-600 hover:bg-emerald-100 rounded" onclick="insertPlaceholder('&#123;&#123;name&#125;&#125;', 'Sertifikasi');">Name</button>
                        <button type="button" class="text-left px-2 py-1 text-xs text-gray-600 hover:bg-emerald-100 rounded" onclick="insertPlaceholder('&#123;&#123;issuer&#125;&#125;', 'Penerbit');">Issuer</button>
                        <button type="button" class="text-left px-2 py-1 text-xs text-gray-600 hover:bg-emerald-100 rounded" onclick="insertPlaceholder('&#123;&#123;issuer_date&#125;&#125;', 'Tgl Terbit');">Issuer Date</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto w-full pb-20 custom-scrollbar">
            <div class="editor-paper">
                <div id="quilHtml">{!! $template?->html_template ?? old('html_template') !!}</div>
            </div>
        </div>

    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {

    let Font = Quill.import('formats/font');
    Font.whitelist = ['arial', 'times', 'courier', 'georgia'];
    Quill.register(Font, true);

    const quill = new Quill('#quilHtml', {
        theme: 'snow',
        placeholder: 'Mulai mendesain dokumen CV Anda di sini...',
        modules: {
            toolbar: '#toolbar-container'
        },
    });

    const existingHtml = document.getElementById('htmlOutput').value;
    if (existingHtml) {
        quill.root.innerHTML = existingHtml;
    }

    const customDividerButton = document.querySelector('#custom-divider');
    customDividerButton.addEventListener('click', function() {
        let range = quill.getSelection(true);
        quill.insertText(range.index, '\n', Quill.sources.USER);
        quill.clipboard.dangerouslyPasteHTML(range.index + 1, `<hr class="cv-divider">`);
        quill.setSelection(range.index + 2, 0);
    });

    window.insertPlaceholder = function(code, label, type = 'inline') {
        let range = quill.getSelection(true);
        let spanClass = 'section-placeholder';
        if (type === 'block-start') spanClass += ' block-start';
        if (type === 'block-end') spanClass += ' block-end';
        
        quill.clipboard.dangerouslyPasteHTML(range.index, `<span class="${spanClass}" data-var="${code}" contenteditable="false">${label}</span>&nbsp;`);
        quill.setSelection(range.index + 2, 0);
        quill.focus();
    };

    window.insertBlockLayout = function(slug, name) {
        let range = quill.getSelection(true);
        let html = '';
        html += `<p><span class="section-placeholder block-start" data-var="&#123;&#123;#${slug}&#125;&#125;" contenteditable="false">[ Mulai Blok: ${name} ]</span></p>`;
        
        if (slug === 'project') {
            html += `<p><strong><span class="section-placeholder" data-var="&#123;&#123;project_name&#125;&#125;" contenteditable="false">Nama Proyek</span></strong> (<span class="section-placeholder" data-var="&#123;&#123;start_date&#125;&#125;" contenteditable="false">Tgl Mulai</span> - <span class="section-placeholder" data-var="&#123;&#123;end_date&#125;&#125;" contenteditable="false">Tgl Selesai</span>)</p>`;
            html += `<p><span class="section-placeholder" data-var="&#123;&#123;description&#125;&#125;" contenteditable="false">Deskripsi Proyek</span></p>`;
        } else if (slug === 'experience') {
            html += `<p><strong><span class="section-placeholder" data-var="&#123;&#123;position&#125;&#125;" contenteditable="false">Posisi</span></strong> di <strong><span class="section-placeholder" data-var="&#123;&#123;company&#125;&#125;" contenteditable="false">Perusahaan</span></strong></p>`;
            html += `<p>(<span class="section-placeholder" data-var="&#123;&#123;start_date&#125;&#125;" contenteditable="false">Tgl Mulai</span> - <span class="section-placeholder" data-var="&#123;&#123;end_date&#125;&#125;" contenteditable="false">Tgl Selesai</span>)</p>`;
            html += `<p><span class="section-placeholder" data-var="&#123;&#123;description&#125;&#125;" contenteditable="false">Deskripsi Pekerjaan</span></p>`;
        } else if (slug === 'education') {
            html += `<p><strong><span class="section-placeholder" data-var="&#123;&#123;institution&#125;&#125;" contenteditable="false">Institusi</span></strong> - <span class="section-placeholder" data-var="&#123;&#123;degree&#125;&#125;" contenteditable="false">Gelar</span></p>`;
            html += `<p>(<span class="section-placeholder" data-var="&#123;&#123;start_date&#125;&#125;" contenteditable="false">Tgl Mulai</span> - <span class="section-placeholder" data-var="&#123;&#123;end_date&#125;&#125;" contenteditable="false">Tgl Selesai</span>)</p>`;
            html += `<p><span class="section-placeholder" data-var="&#123;&#123;description&#125;&#125;" contenteditable="false">Deskripsi Pendidikan</span></p>`;
        } else if (slug === 'organization') {
            html += `<p><strong><span class="section-placeholder" data-var="&#123;&#123;organization&#125;&#125;" contenteditable="false">Organisasi</span></strong> - <span class="section-placeholder" data-var="&#123;&#123;role&#125;&#125;" contenteditable="false">Peran</span></p>`;
            html += `<p>(<span class="section-placeholder" data-var="&#123;&#123;start_date&#125;&#125;" contenteditable="false">Tgl Mulai</span> - <span class="section-placeholder" data-var="&#123;&#123;end_date&#125;&#125;" contenteditable="false">Tgl Selesai</span>)</p>`;
            html += `<p><span class="section-placeholder" data-var="&#123;&#123;description&#125;&#125;" contenteditable="false">Deskripsi Organisasi</span></p>`;
        } else if (slug === 'achievement') {
            html += `<p><strong><span class="section-placeholder" data-var="&#123;&#123;title&#125;&#125;" contenteditable="false">Penghargaan</span></strong> (<span class="section-placeholder" data-var="&#123;&#123;achievement_year&#125;&#125;" contenteditable="false">Tahun</span>)</p>`;
            html += `<p><span class="section-placeholder" data-var="&#123;&#123;description&#125;&#125;" contenteditable="false">Deskripsi Penghargaan</span></p>`;
        } else if (slug === 'certification') {
            html += `<p><strong><span class="section-placeholder" data-var="&#123;&#123;name&#125;&#125;" contenteditable="false">Sertifikasi</span></strong> dari <span class="section-placeholder" data-var="&#123;&#123;issuer&#125;&#125;" contenteditable="false">Penerbit</span> (<span class="section-placeholder" data-var="&#123;&#123;issuer_date&#125;&#125;" contenteditable="false">Tanggal</span>)</p>`;
        } else {
            html += `<h3><span class="section-placeholder" data-var="&#123;&#123;section_title&#125;&#125;" contenteditable="false">Judul Section</span></h3>`;
            html += `<p><span class="section-placeholder" data-var="&#123;&#123;description&#125;&#125;" contenteditable="false">Deskripsi Konten</span></p>`;
        }
        
        html += `<p><span class="section-placeholder block-end" data-var="&#123;&#123;/${slug}&#125;&#125;" contenteditable="false">[ Akhir Blok: ${name} ]</span></p><p><br></p>`;
        
        quill.clipboard.dangerouslyPasteHTML(range.index, html);
        document.querySelector('[x-data]').__x.$data.open = false;
        quill.focus();
    };

    document.getElementById('templateForm').addEventListener('submit', function(e) {
        const html = quill.root.innerHTML;
        document.getElementById('htmlOutput').value = html;
    });
});
</script>
@endpush

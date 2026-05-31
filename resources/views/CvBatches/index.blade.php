@extends('Layout.main')

@section('content')
<div class="drawer-content flex flex-col min-h-screen bg-gray-50">

  <div class="navbar bg-white border-b border-gray-200 px-6 py-2 sticky top-0 z-10">
    <div class="flex-none lg:hidden">
      <label for="my-drawer" class="btn btn-square btn-ghost">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </label>
    </div>
    <div class="flex-1 px-2">
      <h1 class="text-xl font-bold text-black">CV Builder: Tokopedia</h1>
      <p class="text-xs text-gray-500">Batch: Backend Developer</p>
    </div>
    <div class="flex-none gap-2">
      <button class="btn btn-sm btn-outline border-gray-300 text-black hover:bg-gray-100">Kembali</button>
      <button class="btn btn-sm bg-black text-white hover:bg-gray-800 border-none px-4">Simpan Perubahan</button>
    </div>
  </div>

  <div class="p-6 lg:p-8 flex flex-col lg:flex-row gap-8 items-start flex-1">

    <div class="w-full lg:w-1/2 flex flex-col gap-6">

      <div class="p-6 bg-white border border-gray-200 rounded-xl shadow-sm">
        <div class="flex justify-between items-center mb-4">
          <label class="block text-sm font-bold text-black tracking-wide uppercase">Pengaturan Dokumen</label>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <label class="form-control w-full">
            <span class="label-text text-xs font-semibold text-gray-600 mb-1">Nama Perusahaan</span>
            <input type="text" value="Tokopedia" class="input input-bordered w-full bg-white text-black" />
          </label>
          <label class="form-control w-full">
            <span class="label-text text-xs font-semibold text-gray-600 mb-1">Template PDF</span>
            <select class="select select-bordered w-full bg-white text-black">
              <option selected>ATS Standard Clean</option>
              <option>Modern Minimalist</option>
              <option>Executive Professional</option>
            </select>
          </label>
        </div>
      </div>

      <div class="p-6 bg-white border border-gray-200 rounded-xl shadow-sm">
        <div class="flex justify-between items-center mb-3">
          <h3 class="font-bold text-base text-black">Professional Summary</h3>
          <button class="text-xs text-blue-600 font-bold hover:underline">Gunakan Sebelumnya</button>
        </div>
        <textarea class="textarea textarea-bordered w-full bg-white text-black leading-relaxed" rows="4">Backend Engineer berpengalaman dalam membangun arsitektur server yang skalabel menggunakan ekosistem Laravel. Memiliki pemahaman mendalam tentang manajemen database, optimalisasi query, serta penerapan sistem keamanan data.</textarea>
      </div>

      <div class="p-6 bg-white border border-gray-200 rounded-xl shadow-sm">
        <div class="flex justify-between items-center mb-3">
          <h3 class="font-bold text-base text-black">Work Experience</h3>
          <button class="text-xs text-blue-600 font-bold hover:underline">Tambah dari Riwayat</button>
        </div>
        <div class="p-4 bg-gray-50 border border-gray-200 rounded-lg flex flex-col gap-3">
          <div class="grid grid-cols-2 gap-2">
            <input type="text" value="PT Sat Set Indonesia" class="input input-sm input-bordered bg-white text-black font-bold" />
            <input type="text" value="Backend Engineer" class="input input-sm input-bordered bg-white text-black" />
          </div>
          <textarea class="textarea textarea-sm textarea-bordered w-full bg-white text-black" rows="3">Mengembangkan sistem manajemen tugas dan modul penggajian internal perusahaan menggunakan arsitektur layanan modular.</textarea>
        </div>
      </div>

      <button class="w-full py-4 border border-dashed border-gray-300 rounded-xl flex justify-center items-center gap-2 text-gray-500 font-bold hover:border-black hover:text-black hover:bg-white transition bg-transparent">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Tambah Komponen Bagian Baru
      </button>

    </div>

    <div class="w-full lg:w-1/2 lg:sticky lg:top-20">

      <div class="flex justify-between items-center mb-3 px-2">
        <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Live Preview Dokumen</span>
        <span class="badge badge-sm bg-gray-200 text-gray-700 border-none font-semibold">Sinkron Otomatis</span>
      </div>

      <div class="w-full aspect-[1/1.414] bg-white border border-gray-200 shadow-lg rounded-md p-10 text-black font-serif overflow-y-auto">

        <div class="text-center border-b border-gray-800 pb-4 mb-6">
          <h2 class="text-2xl font-bold tracking-wide uppercase text-black">Emerio Kevin Aryaputra</h2>
          <p class="text-xs mt-1 font-sans text-gray-600">Semarang, Indonesia • email@domain.com • +62 812-3456-7890</p>
        </div>

        <div class="mb-5">
          <h3 class="text-sm font-bold tracking-wider uppercase border-b border-gray-300 text-black mb-2">Summary</h3>
          <p class="text-xs leading-relaxed text-justify text-gray-800">
            Backend Engineer berpengalaman dalam membangun arsitektur server yang skalabel menggunakan ekosistem Laravel. Memiliki pemahaman mendalam tentang manajemen database, optimalisasi query, serta penerapan sistem keamanan data.
          </p>
        </div>

        <div class="mb-5">
          <h3 class="text-sm font-bold tracking-wider uppercase border-b border-gray-300 text-black mb-2">Experience</h3>
          <div class="mb-3">
            <div class="flex justify-between items-baseline font-sans text-xs font-bold text-black">
              <span>PT Sat Set Indonesia</span>
              <span class="font-normal text-gray-600">2025 – Sekarang</span>
            </div>
            <p class="text-xs italic text-gray-700 font-sans mb-1">Backend Engineer</p>
            <p class="text-xs leading-relaxed text-gray-800">
              Mengembangkan sistem manajemen tugas dan modul penggajian internal perusahaan menggunakan arsitektur layanan modular untuk skalabilitas jangka panjang.
            </p>
          </div>
        </div>

        <div>
          <h3 class="text-sm font-bold tracking-wider uppercase border-b border-gray-300 text-black mb-2">Skills</h3>
          <p class="text-xs font-sans text-gray-800">
            <span class="font-bold">Backend:</span> PHP, Laravel, PostgreSQL, MySQL <br>
            <span class="font-bold">Tools & DevOps:</span> Linux, Nginx, Apache, Git
          </p>
        </div>

      </div>

    </div>

  </div>
</div>
@endsection

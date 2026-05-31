@extends('Layout.main')

@section('content')
<div class="drawer-content flex flex-col">

  <div class="navbar bg-white border-b border-gray-200 px-4 py-2 sticky top-0 z-10">
    <div class="flex-none lg:hidden">
      <label for="my-drawer" class="btn btn-square btn-ghost">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-black" fill="none" viewBox="0 0 24 24"
          stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </label>
    </div>

    <div class="flex-1 px-2 text-xl font-bold text-black">
      Dashboard
    </div>
  </div>

  <div class="p-8">
    <h1 class="text-2xl font-extrabold text-black mb-2">Selamat Datang</h1>
    <p class="text-gray-600">Ini adalah area konten utama Anda. Silakan buka atau tutup sidebar pada layar kecil.
    </p>
  </div>

</div>
@endsection

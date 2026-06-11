@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="p-6 lg:p-8 max-w-6xl mx-auto w-full">
    <div class="mb-8">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Dashboard</h1>
        <p class="text-sm text-gray-500 mt-1">Ringkasan aktivitas pembuatan dokumen dan lamaran Anda</p>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
            <div class="text-3xl font-bold text-gray-900">{{ $totalBatches }}</div>
            <div class="text-sm font-medium text-gray-500 mt-1">Batches</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
            <div class="text-3xl font-bold text-gray-900">{{ $totalCvs }}</div>
            <div class="text-sm font-medium text-gray-500 mt-1">Total CV</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
            <div class="text-3xl font-bold text-amber-600">{{ $draftCvs }}</div>
            <div class="text-sm font-medium text-gray-500 mt-1">Draft</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
            <div class="text-3xl font-bold text-blue-600">{{ $readyCvs }}</div>
            <div class="text-sm font-medium text-gray-500 mt-1">Ready</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
            <div class="text-3xl font-bold text-green-600">{{ $sentCvs }}</div>
            <div class="text-sm font-medium text-gray-500 mt-1">Sent</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
            <h2 class="text-base font-bold text-gray-900 mb-5">Penggunaan Komponen</h2>
            @if ($sectionTypeCounts->count())
                <div class="space-y-4">
                    @foreach ($sectionTypeCounts as $type)
                        <div>
                            <div class="flex justify-between text-sm font-medium mb-1.5">
                                <span class="text-gray-700">{{ $type->name }}</span>
                                <span class="text-gray-500">{{ $type->cv_sections_count }}</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-1.5">
                                @php $max = $sectionTypeCounts->max('cv_sections_count') ?: 1; @endphp
                                <div class="bg-gray-900 h-1.5 rounded-full" style="width: {{ ($type->cv_sections_count / $max) * 100 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-400 py-6 text-center">Belum ada komponen yang digunakan</p>
            @endif
        </div>

        <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm flex flex-col">
            <h2 class="text-base font-bold text-gray-900 mb-5">Tren Pembuatan CV</h2>
            @if (count($cvsByDay))
                <div class="flex-1 flex items-end justify-between gap-2 h-32">
                    @php $maxDay = max($cvsByDay->toArray()) ?: 1; @endphp
                    @foreach ($cvsByDay as $date => $count)
                        <div class="flex-1 flex flex-col items-center gap-1.5 h-full justify-end group">
                            <span class="text-xs text-gray-500 font-medium">{{ $count }}</span>
                            <div class="w-full max-w-[2rem] bg-gray-100 rounded-t-md relative flex items-end h-[120px]">
                                <div class="w-full bg-gray-900 rounded-t-md group-hover:bg-gray-700 transition-colors" style="height: {{ ($count / $maxDay) * 100 }}%"></div>
                            </div>
                            <span class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($date)->translatedFormat('D') }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-400 py-6 text-center m-auto">Belum ada CV yang dibuat minggu ini</p>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
        <div class="flex justify-between items-center mb-5">
            <h2 class="text-base font-bold text-gray-900">Batch Terakhir</h2>
            <a href="{{ route('cv-batches.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-900">Lihat Semua</a>
        </div>

        @if ($recentBatches->count())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach ($recentBatches as $batch)
                    <a href="{{ route('cv-batches.show', $batch) }}" class="flex items-center justify-between p-4 rounded-xl border border-gray-100 hover:border-gray-300 hover:bg-gray-50 transition-colors">
                        <div>
                            <div class="font-semibold text-sm text-gray-900">{{ $batch->name }}</div>
                            <div class="text-xs text-gray-500 mt-1">{{ $batch->cvs_count }} CV terdaftar</div>
                        </div>
                        <div class="text-xs text-gray-400 font-medium">
                            {{ $batch->created_at->diffForHumans() }}
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <p class="text-sm text-gray-500 mb-3">Anda belum memiliki kelompok lamaran.</p>
                <a href="{{ route('cv-batches.index') }}" class="text-sm font-semibold text-gray-900 hover:underline">Buat Batch Baru</a>
            </div>
        @endif
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Create CV')

@section('content')
<div class="p-6 lg:p-8 max-w-2xl mx-auto w-full">
    <a href="{{ route('cv-batches.show', $cvBatch) }}" class="text-sm text-gray-500 hover:underline">&larr; Back to Batch</a>
    <h1 class="text-2xl font-bold mt-2 mb-6">Create New CV</h1>

    <form method="POST" action="{{ route('cv-batches.cvs.store', $cvBatch) }}" class="bg-white rounded-xl border border-gray-200 p-6">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Company Name</label>
            <input type="text" name="company_name" value="{{ old('company_name') }}" required
                   class="input input-bordered w-full bg-white">
            @error('company_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Position Name</label>
            <input type="text" name="position_name" value="{{ old('position_name') }}" required
                   class="input input-bordered w-full bg-white">
            @error('position_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Template</label>
            <select name="template_id" required class="select select-bordered w-full bg-white">
                <option value="">Select template...</option>
                @foreach ($templates as $template)
                    <option value="{{ $template->id }}" {{ old('template_id') == $template->id ? 'selected' : '' }}>
                        {{ $template->name }}
                    </option>
                @endforeach
            </select>
            @error('template_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Auto-populate from Master Data --}}
        @if($masterDataSummary['projects'] > 0 || $masterDataSummary['certifications'] > 0 || $masterDataSummary['achievements'] > 0 || $masterDataSummary['skills'] > 0)
        <div class="mb-6 p-4 bg-blue-50 rounded-xl border border-blue-100">
            <div class="flex items-start gap-3">
                <div class="mt-0.5">
                    <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="font-semibold text-blue-900 text-sm mb-1">Auto-fill from Master Data</h3>
                    <p class="text-xs text-blue-700 mb-3">Automatically populate your CV with existing data:</p>
                    <div class="flex flex-wrap gap-2 text-xs">
                        @if($masterDataSummary['projects'] > 0)
                        <span class="bg-white px-2 py-1 rounded-lg border border-blue-200">{{ $masterDataSummary['projects'] }} Projects</span>
                        @endif
                        @if($masterDataSummary['certifications'] > 0)
                        <span class="bg-white px-2 py-1 rounded-lg border border-blue-200">{{ $masterDataSummary['certifications'] }} Certifications</span>
                        @endif
                        @if($masterDataSummary['achievements'] > 0)
                        <span class="bg-white px-2 py-1 rounded-lg border border-blue-200">{{ $masterDataSummary['achievements'] }} Achievements</span>
                        @endif
                        @if($masterDataSummary['skills'] > 0)
                        <span class="bg-white px-2 py-1 rounded-lg border border-blue-200">{{ $masterDataSummary['skills'] }} Skills</span>
                        @endif
                    </div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="auto_populate" value="1" class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
            </div>
        </div>
        @endif

        <button type="submit" class="btn bg-black text-white hover:bg-gray-800 border-none w-full">Create CV</button>
    </form>
</div>
@endsection

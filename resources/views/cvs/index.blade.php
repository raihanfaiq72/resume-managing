@extends('layouts.app')

@section('title', 'CVs in ' . $cvBatch->name)

@section('content')
<div class="p-6 lg:p-8 max-w-6xl mx-auto w-full">
    <a href="{{ route('cv-batches.show', $cvBatch) }}" class="text-sm text-gray-500 hover:underline">&larr; Back to Batch</a>
    <div class="flex justify-between items-center mt-2 mb-6">
        <h1 class="text-2xl font-bold">CVs in "{{ $cvBatch->name }}"</h1>
        <a href="{{ route('cv-batches.cvs.create', $cvBatch) }}" class="btn bg-black text-white hover:bg-gray-800 border-none">
            + New CV
        </a>
    </div>

    <div class="grid gap-4">
        @forelse ($cvs as $cv)
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <a href="{{ route('cv-batches.cvs.edit', [$cvBatch, $cv]) }}" class="text-lg font-bold text-black hover:underline">
                            {{ $cv->company_name }}
                        </a>
                        <p class="text-sm text-gray-600">{{ $cv->position_name }}</p>
                        <div class="flex gap-4 mt-2 text-xs text-gray-500">
                            <span class="badge badge-sm {{ $cv->status === 'draft' ? 'badge-ghost' : ($cv->status === 'ready' ? 'badge-success' : 'badge-info') }}">
                                {{ $cv->status }}
                            </span>
                            <span>{{ $cv->sections->count() }} sections</span>
                            <span>{{ $cv->template?->name ?? 'No template' }}</span>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('cv-batches.cvs.edit', [$cvBatch, $cv]) }}" class="btn btn-sm">Edit</a>
                        <form method="POST" action="{{ route('cv-batches.cvs.destroy', [$cvBatch, $cv]) }}"
                              onsubmit="return confirm('Delete this CV?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-ghost text-red-600">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-12 text-gray-400">
                <p class="text-lg">No CVs yet</p>
                <p class="text-sm">Create your first CV to start building</p>
            </div>
        @endforelse
    </div>
</div>
@endsection

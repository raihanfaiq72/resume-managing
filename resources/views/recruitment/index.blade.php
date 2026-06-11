@extends('layouts.app')
@section('title', 'Board — ' . $batch->name)
@section('content')
<div class="p-6 lg:p-8 max-w-full mx-auto w-full" x-data="kanbanBoard('{{ $batch->id }}', '{{ csrf_token() }}')">
    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <a href="{{ route('cv-batches.show', $batch) }}" class="text-sm text-gray-400 hover:text-black transition-colors">&larr; Back to Batch</a>
            <h1 class="text-2xl font-semibold tracking-tight mt-1">Recruitment Board</h1>
            <p class="text-sm text-gray-500">{{ $batch->name }}</p>
        </div>
        <div class="flex gap-2">
            <button class="btn-apple-outline px-4 py-2 text-sm" onclick="document.getElementById('stageModal').showModal()">
                + Add Stage
            </button>
            <a href="{{ route('cv-batches.show', $batch) }}" class="btn-apple px-4 py-2 text-sm">
                Manage CVs
            </a>
        </div>
    </div>

    {{-- Kanban Board --}}
    <div class="flex gap-4 overflow-x-auto pb-4" style="min-height: 70vh;">
        <template x-for="stage in stages" :key="stage.id">
            <div class="flex-shrink-0 w-72 bg-gray-100/70 rounded-2xl flex flex-col" style="max-height: calc(100vh - 200px);">
                {{-- Stage header --}}
                <div class="flex items-center justify-between px-4 py-3">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full" :style="'background:' + stage.color"></div>
                        <span class="font-semibold text-sm" x-text="stage.name"></span>
                        <span class="text-xs text-gray-400" x-text="stage.cvs.length"></span>
                    </div>
                    <div class="dropdown dropdown-end" x-data="{ open: false }">
                        <button class="text-gray-400 hover:text-black text-xs" @click="open = !open">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01"/></svg>
                        </button>
                        <ul x-show="open" @click.outside="open = false" class="dropdown-content menu p-2 shadow bg-white rounded-xl text-xs" style="min-width: 120px;">
                            <li><button @click="openEditStage(stage); open=false" class="py-1.5">Edit Stage</button></li>
                            <li><button @click="deleteStage(stage.id); open=false" class="py-1.5 text-red-500">Delete</button></li>
                        </ul>
                    </div>
                </div>

                {{-- Cards container --}}
                <div class="flex-1 overflow-y-auto px-2 pb-2 space-y-2"
                     x-data="{}"
                     @dragover.prevent
                     @drop.prevent="handleDrop($event, stage.id)">
                    <template x-for="(cv, idx) in stage.cvs" :key="cv.id">
                        <div class="bg-white rounded-xl p-3 shadow-sm border border-gray-100 cursor-grab active:cursor-grabbing hover:shadow-md transition-shadow"
                             draggable="true"
                             :id="'cv-' + cv.id"
                             @dragstart="handleDragStart($event, cv, stage.id, idx)"
                             :style="stage.color ? 'border-left: 3px solid ' + stage.color : ''">
                            <a :href="'{{ url('cv-batches') }}/' + {{ $batch->id }} + '/cvs/' + cv.id + '/edit'" class="font-semibold text-sm block hover:underline" x-text="cv.company_name"></a>
                            <div class="text-xs text-gray-500 mt-0.5" x-text="cv.position_name"></div>
                            <div class="flex items-center gap-2 mt-2 text-xs text-gray-400">
                                <span class="px-2 py-0.5 rounded-full bg-gray-50 border border-gray-100" x-text="cv.status"></span>
                                <span x-text="cv.template?.name ?? 'No template'"></span>
                            </div>
                            <div class="text-xs text-gray-400 mt-2">
                                <a :href="'{{ url('cv-batches') }}/' + {{ $batch->id }} + '/cvs/' + cv.id + '/edit'" class="text-black font-medium hover:underline">Edit CV</a>
                            </div>
                        </div>
                    </template>

                    {{-- Empty state --}}
                    <div x-show="stage.cvs.length === 0"
                         class="text-center py-8 text-gray-400 text-xs border-2 border-dashed border-gray-200 rounded-xl">
                        Drop CV here
                    </div>
                </div>
            </div>
        </template>
    </div>

    {{-- Create/Edit Stage Modal --}}
    <dialog id="stageModal" class="modal" x-ref="stageModal">
        <div class="modal-box rounded-2xl">
            <h3 class="font-semibold mb-4" x-text="editingStageId ? 'Edit Stage' : 'New Stage'"></h3>
            <form :action="editingStageId ? '{{ url('cv-batches') }}/' + {{ $batch->id }} + '/recruitment/stages/' + editingStageId : '{{ route('cv-batches.recruitment.stages.store', $batch) }}'" method="POST">
                @csrf
                <input type="hidden" name="_method" :value="editingStageId ? 'PUT' : 'POST'">
                <div class="space-y-4">
                    <input type="text" name="name" x-model="stageForm.name" placeholder="Stage name" required class="input-apple w-full">
                    <div>
                        <label class="text-xs text-gray-500 mb-1 block">Color</label>
                        <input type="color" name="color" x-model="stageForm.color" class="w-full h-10 rounded-xl border border-gray-200 cursor-pointer">
                    </div>
                </div>
                <div class="modal-action">
                    <button type="button" class="btn btn-ghost rounded-xl" @click="$refs.stageModal.close()">Cancel</button>
                    <button type="submit" class="btn-apple px-6 py-2 text-sm">Save</button>
                </div>
            </form>
        </div>
    </dialog>
</div>

@push('scripts')
<script>
function kanbanBoard(batchId, csrfToken) {
    return {
        stages: @json($batch->stages),
        editingStageId: null,
        stageForm: { name: '', color: '#6b7280' },
        draggedCv: null,
        draggedFromStage: null,
        draggedIdx: null,

        openEditStage(stage) {
            this.editingStageId = stage.id;
            this.stageForm = { name: stage.name, color: stage.color };
            this.$refs.stageModal.showModal();
        },

        handleDragStart(e, cv, stageId, idx) {
            this.draggedCv = cv;
            this.draggedFromStage = stageId;
            this.draggedIdx = idx;
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', cv.id);
        },

        async handleDrop(e, targetStageId) {
            if (!this.draggedCv) return;

            const cvId = this.draggedCv.id;
            const fromStageId = this.draggedFromStage;

            // Optimistic UI update
            const fromStage = this.stages.find(s => s.id === fromStageId);
            if (fromStage) {
                fromStage.cvs = fromStage.cvs.filter(c => c.id !== cvId);
            }

            const toStage = this.stages.find(s => s.id === targetStageId);
            if (toStage) {
                const movedCv = {...this.draggedCv, stage_id: targetStageId};
                toStage.cvs.push(movedCv);
            }

            this.draggedCv = null;
            this.draggedFromStage = null;

            // Server sync
            const resp = await fetch(`/cv-batches/${batchId}/recruitment/cvs/${cvId}/move`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ stage_id: targetStageId }),
            });

            if (!resp.ok) {
                // Revert on failure — reload board
                location.reload();
            }
        },
    };
}
</script>
@endpush
@endsection

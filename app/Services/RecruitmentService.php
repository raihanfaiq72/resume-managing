<?php

namespace App\Services;

use App\Models\CvBatches;
use App\Models\Cvs;
use App\Models\RecruitmentStages;

class RecruitmentService
{
    public function getBoard(CvBatches $batch, int $userId): CvBatches
    {
        if ($batch->user_id !== $userId) {
            abort(403);
        }

        return $batch->load(['stages' => function ($q) {
            $q->orderBy('position')->with(['cvs' => function ($q) {
                $q->orderBy('stage_order')->with('template');
            }]);
        }]);
    }

    public function ensureDefaultStages(CvBatches $batch): void
    {
        if ($batch->stages()->count() > 0) {
            return;
        }

        $defaults = [
            ['name' => 'Applied', 'color' => '#6b7280', 'position' => 0],
            ['name' => 'Screening', 'color' => '#3b82f6', 'position' => 1],
            ['name' => 'Interview', 'color' => '#f59e0b', 'position' => 2],
            ['name' => 'Offer', 'color' => '#8b5cf6', 'position' => 3],
            ['name' => 'Hired', 'color' => '#22c55e', 'position' => 4],
            ['name' => 'Rejected', 'color' => '#ef4444', 'position' => 5],
        ];

        foreach ($defaults as $stage) {
            $batch->stages()->create($stage);
        }
    }

    public function moveCv(Cvs $cv, int $stageId, ?int $userId): Cvs
    {
        if ($cv->batch->user_id !== $userId) {
            abort(403);
        }

        $stage = RecruitmentStages::where('id', $stageId)
            ->where('batch_id', $cv->batch_id)
            ->firstOrFail();

        $maxOrder = Cvs::where('stage_id', $stageId)->max('stage_order') ?? -1;

        $cv->update([
            'stage_id' => $stage->id,
            'stage_order' => $maxOrder + 1,
        ]);

        return $cv->fresh()->load('stage');
    }

    public function reorder(CvBatches $batch, array $order, ?int $userId): void
    {
        if ($batch->user_id !== $userId) {
            abort(403);
        }

        foreach ($order as $item) {
            Cvs::where('id', $item['id'])
                ->where('batch_id', $batch->id)
                ->update([
                    'stage_id' => $item['stage_id'],
                    'stage_order' => $item['position'],
                ]);
        }
    }

    public function createStage(CvBatches $batch, array $data, ?int $userId): RecruitmentStages
    {
        if ($batch->user_id !== $userId) {
            abort(403);
        }

        $maxPos = $batch->stages()->max('position') ?? -1;

        return $batch->stages()->create([
            'name' => $data['name'],
            'color' => $data['color'] ?? '#6b7280',
            'position' => $maxPos + 1,
        ]);
    }

    public function updateStage(RecruitmentStages $stage, array $data, ?int $userId): RecruitmentStages
    {
        if ($stage->batch->user_id !== $userId) {
            abort(403);
        }

        $stage->update($data);
        return $stage->fresh();
    }

    public function deleteStage(RecruitmentStages $stage, ?int $userId): void
    {
        if ($stage->batch->user_id !== $userId) {
            abort(403);
        }

        // move CVs in this stage to no stage
        Cvs::where('stage_id', $stage->id)->update(['stage_id' => null, 'stage_order' => 0]);
        $stage->delete();
    }

    public function reorderStages(CvBatches $batch, array $order, ?int $userId): void
    {
        if ($batch->user_id !== $userId) {
            abort(403);
        }

        foreach ($order as $item) {
            RecruitmentStages::where('id', $item['id'])
                ->where('batch_id', $batch->id)
                ->update(['position' => $item['position']]);
        }
    }
}

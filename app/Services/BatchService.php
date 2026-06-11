<?php

namespace App\Services;

use App\Models\CvBatches;

class BatchService
{
    public function getAllForUser(int $userId)
    {
        return CvBatches::where('user_id', $userId)
            ->withCount('cvs')
            ->latest()
            ->get();
    }

    public function getById(int $batchId, int $userId): CvBatches
    {
        return CvBatches::where('user_id', $userId)
            ->findOrFail($batchId);
    }

    public function getWithCvs(int $batchId, int $userId): CvBatches
    {
        return CvBatches::where('user_id', $userId)
            ->with(['cvs.template', 'cvs.sections'])
            ->withCount('cvs')
            ->findOrFail($batchId);
    }

    public function create(array $data, int $userId): CvBatches
    {
        return CvBatches::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'user_id' => $userId,
        ]);
    }

    public function update(CvBatches $batch, array $data): CvBatches
    {
        $batch->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);
        return $batch->fresh();
    }

    public function delete(CvBatches $batch): void
    {
        $batch->cvs->each(function ($cv) {
            $cv->sections()->delete();
            $cv->delete();
        });
        $batch->delete();
    }

    public function authorize(CvBatches $batch, int $userId): void
    {
        if ($batch->user_id !== $userId) {
            abort(403);
        }
    }
}

<?php

namespace App\Services;

use App\Models\Cvs;
use App\Models\CvBatches;
use App\Models\CvSections;
use App\Models\SectionTypes;

class CVService
{
    public function getForBatch(int $batchId)
    {
        return Cvs::where('batch_id', $batchId)
            ->with(['template', 'sections.sectionType'])
            ->get();
    }

    public function getForEdit(int $cvId, int $batchId): Cvs
    {
        return Cvs::where('batch_id', $batchId)
            ->with(['sections.sectionType', 'template'])
            ->findOrFail($cvId);
    }

    public function create(array $data, int $batchId): Cvs
    {
        $cv = Cvs::create([
            'batch_id' => $batchId,
            'company_name' => $data['company_name'],
            'position_name' => $data['position_name'],
            'template_id' => $data['template_id'],
            'status' => 'draft',
        ]);

        // Auto-populate from master data if requested
        if (!empty($data['auto_populate']) && $data['auto_populate'] === true) {
            app(\App\Services\MasterDataIntegrationService::class)->populateFromMasterData($cv);
        }

        return $cv;
    }

    public function update(Cvs $cv, array $data): Cvs
    {
        $cv->update($data);
        return $cv->fresh();
    }

    public function delete(Cvs $cv): void
    {
        $cv->sections()->delete();
        $cv->delete();
    }

    public function duplicate(Cvs $cv): Cvs
    {
        $newCv = $cv->replicate();
        $newCv->company_name = $cv->company_name . ' (Copy)';
        $newCv->status = 'draft';
        $newCv->save();

        foreach ($cv->sections as $section) {
            $newSection = $section->replicate();
            $newSection->cv_id = $newCv->id;
            $newSection->save();
        }

        return $newCv->fresh(['sections.sectionType', 'template']);
    }

    public function getSectionTypes()
    {
        return SectionTypes::orderBy('sort_order')->get();
    }

    public function authorizeCv(Cvs $cv, int $batchId): void
    {
        if ($cv->batch_id !== $batchId) {
            abort(404);
        }
    }
}

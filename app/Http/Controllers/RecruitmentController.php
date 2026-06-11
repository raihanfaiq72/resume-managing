<?php

namespace App\Http\Controllers;

use App\Models\CvBatches;
use App\Models\Cvs;
use App\Models\RecruitmentStages;
use App\Services\RecruitmentService;
use Illuminate\Http\Request;

class RecruitmentController extends Controller
{
    public function __construct(protected RecruitmentService $recruitmentService) {}

    public function show(CvBatches $cvBatch)
    {
        $this->recruitmentService->ensureDefaultStages($cvBatch);
        $batch = $this->recruitmentService->getBoard($cvBatch, auth()->id());

        return view('recruitment.index', [
            'batch' => $batch,
        ]);
    }

    public function moveCv(Request $request, CvBatches $cvBatch, Cvs $cv)
    {
        $validated = $request->validate([
            'stage_id' => 'required|exists:recruitment_stages,id',
        ]);

        $cv = $this->recruitmentService->moveCv($cv, $validated['stage_id'], auth()->id());

        return response()->json([
            'success' => true,
            'cv' => $cv,
        ]);
    }

    public function reorder(Request $request, CvBatches $cvBatch)
    {
        $validated = $request->validate([
            'order' => 'required|array',
            'order.*.id' => 'required|integer|exists:cvs,id',
            'order.*.stage_id' => 'required|integer|exists:recruitment_stages,id',
            'order.*.position' => 'required|integer',
        ]);

        $this->recruitmentService->reorder($cvBatch, $validated['order'], auth()->id());

        return response()->json(['success' => true]);
    }

    public function storeStage(Request $request, CvBatches $cvBatch)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'nullable|string|max:7',
        ]);

        $stage = $this->recruitmentService->createStage($cvBatch, $validated, auth()->id());

        return redirect()->back()->with('success', 'Stage created successfully');
    }

    public function updateStage(Request $request, CvBatches $cvBatch, RecruitmentStages $stage)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'nullable|string|max:7',
        ]);

        $this->recruitmentService->updateStage($stage, $validated, auth()->id());

        return redirect()->back()->with('success', 'Stage updated successfully');
    }

    public function destroyStage(CvBatches $cvBatch, RecruitmentStages $stage)
    {
        $this->recruitmentService->deleteStage($stage, auth()->id());

        return redirect()->back()->with('success', 'Stage deleted successfully');
    }

    public function reorderStages(Request $request, CvBatches $cvBatch)
    {
        $validated = $request->validate([
            'order' => 'required|array',
            'order.*.id' => 'required|integer|exists:recruitment_stages,id',
            'order.*.position' => 'required|integer',
        ]);

        $this->recruitmentService->reorderStages($cvBatch, $validated['order'], auth()->id());

        return response()->json(['success' => true]);
    }
}

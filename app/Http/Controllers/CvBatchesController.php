<?php

namespace App\Http\Controllers;

use App\Models\CvBatches;
use App\Services\BatchService;
use Illuminate\Http\Request;

class CvBatchesController extends Controller
{
    public function __construct(protected BatchService $batchService) {}

    public function index()
    {
        return view('cv-batches.index', [
            'batches' => $this->batchService->getAllForUser(auth()->id()),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $this->batchService->create($validated, auth()->id());

        return redirect()->back()->with('success', 'Batch created successfully');
    }

    public function show(CvBatches $cvBatch)
    {
        $this->batchService->authorize($cvBatch, auth()->id());

        return view('cv-batches.show', [
            'batch' => $this->batchService->getWithCvs($cvBatch->id, auth()->id()),
        ]);
    }

    public function update(Request $request, CvBatches $cvBatch)
    {
        $this->batchService->authorize($cvBatch, auth()->id());

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $this->batchService->update($cvBatch, $validated);

        return redirect()->back()->with('success', 'Batch updated successfully');
    }

    public function destroy(CvBatches $cvBatch)
    {
        $this->batchService->authorize($cvBatch, auth()->id());
        $this->batchService->delete($cvBatch);

        return redirect()->route('cv-batches.index')->with('success', 'Batch deleted successfully');
    }
}

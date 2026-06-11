<?php

namespace App\Http\Controllers;

use App\Models\Cvs;
use App\Models\CvBatches;
use App\Services\BatchService;
use App\Services\CVService;
use App\Services\SectionService;
use App\Services\CVRenderService;
use App\Services\MasterDataIntegrationService;
use Illuminate\Http\Request;

class CvsController extends Controller
{
    public function __construct(
        protected BatchService $batchService,
        protected CVService $cvService,
        protected SectionService $sectionService,
        protected CVRenderService $renderService,
        protected MasterDataIntegrationService $masterDataService,
    ) {}

    public function index(CvBatches $cvBatch)
    {
        $this->batchService->authorize($cvBatch, auth()->id());

        return view('cvs.index', [
            'cvBatch' => $cvBatch,
            'cvs' => $this->cvService->getForBatch($cvBatch->id),
        ]);
    }

    public function create(CvBatches $cvBatch)
    {
        $this->batchService->authorize($cvBatch, auth()->id());

        return view('cvs.create', [
            'cvBatch' => $cvBatch,
            'templates' => \App\Models\CvTemplates::all(),
            'masterDataSummary' => $this->masterDataService->getMasterDataSummary(auth()->id()),
        ]);
    }

    public function store(Request $request, CvBatches $cvBatch)
    {
        $this->batchService->authorize($cvBatch, auth()->id());

        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'position_name' => 'required|string|max:255',
            'template_id' => 'required|exists:cv_templates,id',
            'auto_populate' => 'nullable|boolean',
        ]);

        $cv = $this->cvService->create($validated, $cvBatch->id);

        return redirect()->route('cv-batches.cvs.edit', [$cvBatch, $cv])
            ->with('success', 'CV created successfully');
    }

    public function edit(CvBatches $cvBatch, Cvs $cv)
    {
        $this->batchService->authorize($cvBatch, auth()->id());
        $this->cvService->authorizeCv($cv, $cvBatch->id);

        $cv = $this->cvService->getForEdit($cv->id, $cvBatch->id);

        return view('cvs.editor', [
            'cvBatch' => $cvBatch,
            'cv' => $cv,
            'sectionTypes' => $this->cvService->getSectionTypes(),
            'templates' => \App\Models\CvTemplates::all(),
            'library' => $this->sectionService->getLibraryForUser(auth()->id()),
            'previewHtml' => $this->renderService->renderPreview($cv),
            'masterDataSummary' => $this->masterDataService->getMasterDataSummary(auth()->id()),
        ]);
    }

    public function update(Request $request, CvBatches $cvBatch, Cvs $cv)
    {
        $this->batchService->authorize($cvBatch, auth()->id());
        $this->cvService->authorizeCv($cv, $cvBatch->id);

        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'position_name' => 'required|string|max:255',
            'template_id' => 'required|exists:cv_templates,id',
            'status' => 'nullable|in:draft,ready,sent',
        ]);

        $this->cvService->update($cv, $validated);

        return redirect()->back()->with('success', 'CV updated successfully');
    }

    public function destroy(CvBatches $cvBatch, Cvs $cv)
    {
        $this->batchService->authorize($cvBatch, auth()->id());
        $this->cvService->authorizeCv($cv, $cvBatch->id);
        $this->cvService->delete($cv);

        return redirect()->route('cv-batches.show', $cvBatch)->with('success', 'CV deleted successfully');
    }

    public function duplicate(CvBatches $cvBatch, Cvs $cv)
    {
        $this->batchService->authorize($cvBatch, auth()->id());
        $this->cvService->authorizeCv($cv, $cvBatch->id);
        $this->cvService->duplicate($cv);

        return redirect()->route('cv-batches.show', $cvBatch)->with('success', 'CV duplicated successfully');
    }

    public function preview(CvBatches $cvBatch, Cvs $cv)
    {
        $this->batchService->authorize($cvBatch, auth()->id());
        $this->cvService->authorizeCv($cv, $cvBatch->id);

        return response()->json([
            'html' => $this->renderService->renderPreview($cv),
        ]);
    }

    public function updateSection(Request $request, CvBatches $cvBatch, Cvs $cv)
    {
        $this->batchService->authorize($cvBatch, auth()->id());
        $this->cvService->authorizeCv($cv, $cvBatch->id);

        $validated = $request->validate([
            'section_type_id' => 'required|exists:section_types,id',
            'title' => 'required|string|max:255',
            'content' => 'required|json',
        ]);

        $this->sectionService->saveSection(
            $cv,
            $validated['section_type_id'],
            $validated['title'],
            json_decode($validated['content'], true)
        );

        return response()->json([
            'html' => $this->renderService->renderPreview($cv->fresh(['sections.sectionType', 'template'])),
        ]);
    }

    public function importFromMasterData(Request $request, CvBatches $cvBatch, Cvs $cv)
    {
        $this->batchService->authorize($cvBatch, auth()->id());
        $this->cvService->authorizeCv($cv, $cvBatch->id);

        $validated = $request->validate([
            'section_slug' => 'required|string|in:project,certification,achievement,skill',
        ]);

        $this->masterDataService->importSectionType($cv, $validated['section_slug']);

        $cv = $this->cvService->getForEdit($cv->id, $cvBatch->id);

        return response()->json([
            'success' => true,
            'sections' => $cv->sections->load('sectionType'),
            'html' => $this->renderService->renderPreview($cv),
        ]);
    }
}

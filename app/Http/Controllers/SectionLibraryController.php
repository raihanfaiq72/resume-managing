<?php

namespace App\Http\Controllers;

use App\Services\SectionService;
use App\Models\SectionLibrary;
use Illuminate\Http\Request;

class SectionLibraryController extends Controller
{
    public function __construct(protected SectionService $sectionService) {}

    public function index()
    {
        return view('section-library.index', [
            'libraries' => $this->sectionService->getLibraryForUser(auth()->id()),
            'sectionTypes' => $this->sectionService->getTypes(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'section_type_id' => 'required|exists:section_types,id',
            'name' => 'required|string|max:255',
            'content' => 'required|json',
        ]);

        $library = $this->sectionService->saveToLibrary(
            auth()->id(),
            $validated['section_type_id'],
            $validated['name'],
            json_decode($validated['content'], true)
        );

        return response()->json([
            'success' => true,
            'library' => $library->load('sectionType'),
        ]);
    }

    public function show(SectionLibrary $sectionLibrary)
    {
        if ($sectionLibrary->user_id !== auth()->id()) abort(403);
        return response()->json($sectionLibrary->load('sectionType'));
    }

    public function destroy(SectionLibrary $sectionLibrary)
    {
        $this->sectionService->deleteFromLibrary($sectionLibrary->id, auth()->id());
        return response()->json(['success' => true]);
    }

    public function byType(int $sectionTypeId)
    {
        return response()->json(
            $this->sectionService->getLibraryForUser(auth()->id(), $sectionTypeId)
        );
    }
}

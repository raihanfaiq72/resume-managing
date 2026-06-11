<?php

namespace App\Http\Controllers;

use App\Models\CvTemplates;
use App\Models\SectionTypes;
use App\Services\TemplateService;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    public function __construct(protected TemplateService $templateService) {}

    public function index()
    {
        return view('templates.index', [
            'templates' => $this->templateService->getAll(),
        ]);
    }

    public function create()
    {
        return view('templates.form', [
            'template' => null,
            'sectionTypes' => SectionTypes::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:cv_templates,slug',
            'html_template' => 'required|string',
            'css_template' => 'nullable|string',
        ]);

        $this->templateService->create($validated);

        return redirect()->route('templates.index')->with('success', 'Template berhasil disimpan');
    }

    public function edit(CvTemplates $template)
    {
        return view('templates.form', [
            'template' => $template,
            'sectionTypes' => SectionTypes::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, CvTemplates $template)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:cv_templates,slug,' . $template->id,
            'html_template' => 'required|string',
            'css_template' => 'nullable|string',
        ]);

        $this->templateService->update($template, $validated);

        return redirect()->route('templates.index')->with('success', 'Template berhasil diperbarui');
    }

    public function destroy(CvTemplates $template)
    {
        $this->templateService->delete($template);

        return redirect()->route('templates.index')->with('success', 'Template berhasil dihapus');
    }
}

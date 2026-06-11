<?php

namespace App\Services;

use App\Models\CvTemplates;

class TemplateService
{
    public function getAll()
    {
        return CvTemplates::latest()->get();
    }

    public function getById(int $id): CvTemplates
    {
        return CvTemplates::findOrFail($id);
    }

    public function create(array $data): CvTemplates
    {
        return CvTemplates::create([
            'name' => $data['name'],
            'slug' => $data['slug'] ?? str($data['name'])->slug(),
            'html_template' => $data['html_template'] ?? '',
            'css_template' => $data['css_template'] ?? '',
        ]);
    }

    public function update(CvTemplates $template, array $data): CvTemplates
    {
        $template->update([
            'name' => $data['name'] ?? $template->name,
            'slug' => $data['slug'] ?? $template->slug,
            'html_template' => $data['html_template'] ?? $template->html_template,
            'css_template' => $data['css_template'] ?? $template->css_template,
        ]);

        return $template->fresh();
    }

    public function delete(CvTemplates $template): void
    {
        $template->delete();
    }
}

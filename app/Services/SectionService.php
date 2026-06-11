<?php

namespace App\Services;

use App\Models\CvSections;
use App\Models\Cvs;
use App\Models\SectionLibrary;
use App\Models\SectionTypes;

class SectionService
{
    public function getTypes()
    {
        return SectionTypes::orderBy('sort_order')->get();
    }

    public function saveSection(Cvs $cv, int $sectionTypeId, string $title, array $content): CvSections
    {
        return CvSections::updateOrCreate(
            ['cv_id' => $cv->id, 'section_type_id' => $sectionTypeId],
            ['title' => $title, 'content' => $content]
        );
    }

    public function deleteSection(Cvs $cv, int $sectionTypeId): void
    {
        CvSections::where('cv_id', $cv->id)
            ->where('section_type_id', $sectionTypeId)
            ->delete();
    }

    public function saveToLibrary(int $userId, int $sectionTypeId, string $name, array $content): SectionLibrary
    {
        return SectionLibrary::create([
            'user_id' => $userId,
            'section_type_id' => $sectionTypeId,
            'name' => $name,
            'content' => $content,
        ]);
    }

    public function loadFromLibrary(int $cvId, int $libraryId): ?CvSections
    {
        $library = SectionLibrary::findOrFail($libraryId);
        $cv = Cvs::findOrFail($cvId);

        return CvSections::updateOrCreate(
            ['cv_id' => $cv->id, 'section_type_id' => $library->section_type_id],
            ['title' => $library->name, 'content' => $library->content]
        );
    }

    public function getLibraryForUser(int $userId, ?int $sectionTypeId = null)
    {
        $query = SectionLibrary::with('sectionType')->where('user_id', $userId);
        if ($sectionTypeId) {
            $query->where('section_type_id', $sectionTypeId);
        }
        return $query->latest()->get();
    }

    public function deleteFromLibrary(int $id, int $userId): void
    {
        $library = SectionLibrary::where('id', $id)->where('user_id', $userId)->firstOrFail();
        $library->delete();
    }

    public function duplicateSection(int $sourceCvId, int $targetCvId, int $sectionTypeId): ?CvSections
    {
        $source = CvSections::where('cv_id', $sourceCvId)
            ->where('section_type_id', $sectionTypeId)
            ->first();

        if (!$source) return null;

        return $this->saveSection(
            Cvs::findOrFail($targetCvId),
            $sectionTypeId,
            $source->title,
            $source->content
        );
    }
}

<?php

namespace App\Services;

use App\Models\Cvs;
use App\Models\CvSections;
use App\Models\Projects;
use App\Models\Certifications;
use App\Models\Achievements;
use App\Models\Skills;
use App\Models\SectionTypes;

class MasterDataIntegrationService
{
    /**
     * Auto-populate CV sections from master data
     */
    public function populateFromMasterData(Cvs $cv): void
    {
        $userId = $cv->batch->user_id;
        $sectionTypes = SectionTypes::all();

        foreach ($sectionTypes as $type) {
            // Skip if section already exists
            if ($cv->sections()->where('section_type_id', $type->id)->exists()) {
                continue;
            }

            $content = $this->getContentForSectionType($type->slug, $userId);
            
            // Only create section if there's content OR if it's a commonly used section type
            if (!empty($content) || in_array($type->slug, ['summary', 'experience', 'education'])) {
                CvSections::create([
                    'cv_id' => $cv->id,
                    'section_type_id' => $type->id,
                    'title' => $type->name,
                    'content' => $content ?: $this->getDefaultContent($type->slug),
                ]);
            }
        }
    }

    /**
     * Get default empty content for section types
     */
    private function getDefaultContent(string $slug): array
    {
        return match ($slug) {
            'summary' => ['text' => ''],
            'experience' => [['company' => '', 'position' => '', 'start_date' => '', 'end_date' => '', 'description' => '']],
            'education' => [['institution' => '', 'degree' => '', 'start_date' => '', 'end_date' => '', 'description' => '']],
            'organization' => [['organization' => '', 'role' => '', 'start_date' => '', 'end_date' => '', 'description' => '']],
            default => [],
        };
    }

    /**
     * Get content for specific section type from master data
     */
    private function getContentForSectionType(string $slug, int $userId): array
    {
        return match ($slug) {
            'project' => $this->getProjectsContent($userId),
            'certification' => $this->getCertificationsContent($userId),
            'achievement' => $this->getAchievementsContent($userId),
            'skill' => $this->getSkillsContent($userId),
            default => [],
        };
    }

    /**
     * Get projects formatted for CV section
     */
    private function getProjectsContent(int $userId): array
    {
        $projects = Projects::where('user_id', $userId)
            ->orderBy('start_date', 'desc')
            ->get();

        return $projects->map(function ($project) {
            return [
                'project_name' => $project->project_name,
                'description' => $project->description,
                'start_date' => $project->start_date?->format('M Y'),
                'end_date' => $project->end_date?->format('M Y') ?? 'Present',
            ];
        })->toArray();
    }

    /**
     * Get certifications formatted for CV section
     */
    private function getCertificationsContent(int $userId): array
    {
        $certifications = Certifications::where('user_id', $userId)
            ->orderBy('issuer_date', 'desc')
            ->get();

        return $certifications->map(function ($cert) {
            return [
                'name' => $cert->name,
                'issuer' => $cert->issuer,
                'issuer_date' => $cert->issuer_date?->format('M Y'),
            ];
        })->toArray();
    }

    /**
     * Get achievements formatted for CV section
     */
    private function getAchievementsContent(int $userId): array
    {
        $achievements = Achievements::where('user_id', $userId)
            ->orderBy('achievement_year', 'desc')
            ->get();

        return $achievements->map(function ($achievement) {
            return [
                'title' => $achievement->title,
                'description' => $achievement->description,
                'achievement_year' => $achievement->achievement_year,
            ];
        })->toArray();
    }

    /**
     * Get skills formatted for CV section
     */
    private function getSkillsContent(int $userId): array
    {
        $skills = Skills::where('user_id', $userId)
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return $skills->map(function ($skill) {
            return [
                'name' => $skill->name,
                'category' => $skill->category,
            ];
        })->toArray();
    }

    /**
     * Import specific section type from master data (replaces existing content)
     */
    public function importSectionType(Cvs $cv, string $sectionSlug): void
    {
        $sectionType = SectionTypes::where('slug', $sectionSlug)->firstOrFail();
        $userId = $cv->batch->user_id;

        $content = $this->getContentForSectionType($sectionSlug, $userId);

        if (!empty($content)) {
            CvSections::updateOrCreate(
                [
                    'cv_id' => $cv->id,
                    'section_type_id' => $sectionType->id,
                ],
                [
                    'title' => $sectionType->name,
                    'content' => $content,
                ]
            );
        } else {
            // If no master data exists, create empty section
            CvSections::updateOrCreate(
                [
                    'cv_id' => $cv->id,
                    'section_type_id' => $sectionType->id,
                ],
                [
                    'title' => $sectionType->name,
                    'content' => $this->getDefaultContent($sectionSlug),
                ]
            );
        }
    }

    /**
     * Check if master data has content for specific section type
     */
    public function hasMasterDataForSection(int $userId, string $sectionSlug): bool
    {
        return match ($sectionSlug) {
            'project' => Projects::where('user_id', $userId)->exists(),
            'certification' => Certifications::where('user_id', $userId)->exists(),
            'achievement' => Achievements::where('user_id', $userId)->exists(),
            'skill' => Skills::where('user_id', $userId)->exists(),
            default => false,
        };
    }

    /**
     * Get summary of available master data
     */
    public function getMasterDataSummary(int $userId): array
    {
        return [
            'projects' => Projects::where('user_id', $userId)->count(),
            'certifications' => Certifications::where('user_id', $userId)->count(),
            'achievements' => Achievements::where('user_id', $userId)->count(),
            'skills' => Skills::where('user_id', $userId)->count(),
        ];
    }
}

<?php

namespace App\Services;

use App\Models\Projects;
use App\Models\Certifications;
use App\Models\Achievements;
use App\Models\Skills;

class MasterDataService
{
    public function getProjects(int $userId)
    {
        return Projects::where('user_id', $userId)->latest()->get();
    }

    public function createProject(array $data, int $userId): Projects
    {
        return Projects::create(array_merge($data, ['user_id' => $userId]));
    }

    public function updateProject(Projects $project, array $data, int $userId): Projects
    {
        $this->authorize($project, $userId);
        $project->update($data);
        return $project->fresh();
    }

    public function deleteProject(Projects $project, int $userId): void
    {
        $this->authorize($project, $userId);
        $project->delete();
    }

    public function getCertifications(int $userId)
    {
        return Certifications::where('user_id', $userId)->latest()->get();
    }

    public function createCertification(array $data, int $userId): Certifications
    {
        return Certifications::create(array_merge($data, ['user_id' => $userId]));
    }

    public function updateCertification(Certifications $cert, array $data, int $userId): Certifications
    {
        $this->authorize($cert, $userId);
        $cert->update($data);
        return $cert->fresh();
    }

    public function deleteCertification(Certifications $cert, int $userId): void
    {
        $this->authorize($cert, $userId);
        $cert->delete();
    }

    public function getAchievements(int $userId)
    {
        return Achievements::where('user_id', $userId)->latest()->get();
    }

    public function createAchievement(array $data, int $userId): Achievements
    {
        return Achievements::create(array_merge($data, ['user_id' => $userId]));
    }

    public function updateAchievement(Achievements $achievement, array $data, int $userId): Achievements
    {
        $this->authorize($achievement, $userId);
        $achievement->update($data);
        return $achievement->fresh();
    }

    public function deleteAchievement(Achievements $achievement, int $userId): void
    {
        $this->authorize($achievement, $userId);
        $achievement->delete();
    }

    public function getSkills(int $userId)
    {
        return Skills::where('user_id', $userId)->latest()->get();
    }

    public function createSkill(array $data, int $userId): Skills
    {
        return Skills::create(array_merge($data, ['user_id' => $userId]));
    }

    public function updateSkill(Skills $skill, array $data, int $userId): Skills
    {
        $this->authorize($skill, $userId);
        $skill->update($data);
        return $skill->fresh();
    }

    public function deleteSkill(Skills $skill, int $userId): void
    {
        $this->authorize($skill, $userId);
        $skill->delete();
    }

    private function authorize($model, int $userId): void
    {
        if ($model->user_id !== $userId) {
            abort(403);
        }
    }
}

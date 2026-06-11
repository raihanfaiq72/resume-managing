<?php

namespace App\Http\Controllers;

use App\Models\Projects;
use App\Models\Certifications;
use App\Models\Achievements;
use App\Models\Skills;
use App\Services\MasterDataService;
use Illuminate\Http\Request;

class MasterDataController extends Controller
{
    public function __construct(protected MasterDataService $service) {}

    public function index()
    {
        return view('master-data.index', [
            'projects' => $this->service->getProjects(auth()->id()),
            'certifications' => $this->service->getCertifications(auth()->id()),
            'achievements' => $this->service->getAchievements(auth()->id()),
            'skills' => $this->service->getSkills(auth()->id()),
        ]);
    }

    public function storeProject(Request $request)
    {
        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);
        $this->service->createProject($validated, auth()->id());
        return redirect()->back()->with('success', 'Project created');
    }

    public function updateProject(Request $request, Projects $project)
    {
        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);
        $this->service->updateProject($project, $validated, auth()->id());
        return redirect()->back()->with('success', 'Project updated');
    }

    public function destroyProject(Projects $project)
    {
        $this->service->deleteProject($project, auth()->id());
        return redirect()->back()->with('success', 'Project deleted');
    }

    public function storeCertification(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'issuer' => 'required|string|max:255',
            'issuer_date' => 'nullable|date',
        ]);
        $this->service->createCertification($validated, auth()->id());
        return redirect()->back()->with('success', 'Certification created');
    }

    public function updateCertification(Request $request, Certifications $certification)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'issuer' => 'required|string|max:255',
            'issuer_date' => 'nullable|date',
        ]);
        $this->service->updateCertification($certification, $validated, auth()->id());
        return redirect()->back()->with('success', 'Certification updated');
    }

    public function destroyCertification(Certifications $certification)
    {
        $this->service->deleteCertification($certification, auth()->id());
        return redirect()->back()->with('success', 'Certification deleted');
    }

    public function storeAchievement(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'achievement_year' => 'nullable|integer|min:1900|max:2099',
        ]);
        $this->service->createAchievement($validated, auth()->id());
        return redirect()->back()->with('success', 'Achievement created');
    }

    public function updateAchievement(Request $request, Achievements $achievement)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'achievement_year' => 'nullable|integer|min:1900|max:2099',
        ]);
        $this->service->updateAchievement($achievement, $validated, auth()->id());
        return redirect()->back()->with('success', 'Achievement updated');
    }

    public function destroyAchievement(Achievements $achievement)
    {
        $this->service->deleteAchievement($achievement, auth()->id());
        return redirect()->back()->with('success', 'Achievement deleted');
    }

    public function storeSkill(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
        ]);
        $this->service->createSkill($validated, auth()->id());
        return redirect()->back()->with('success', 'Skill created');
    }

    public function updateSkill(Request $request, Skills $skill)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
        ]);
        $this->service->updateSkill($skill, $validated, auth()->id());
        return redirect()->back()->with('success', 'Skill updated');
    }

    public function destroySkill(Skills $skill)
    {
        $this->service->deleteSkill($skill, auth()->id());
        return redirect()->back()->with('success', 'Skill deleted');
    }
}

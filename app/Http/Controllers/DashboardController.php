<?php

namespace App\Http\Controllers;

use App\Models\CvBatches;
use App\Models\Cvs;
use App\Models\SectionTypes;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $totalBatches = CvBatches::where('user_id', $userId)->count();
        $totalCvs = Cvs::whereIn('batch_id', CvBatches::where('user_id', $userId)->pluck('id'))->count();
        $cvsByStatus = Cvs::select('status', DB::raw('count(*) as total'))
            ->whereIn('batch_id', CvBatches::where('user_id', $userId)->pluck('id'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentBatches = CvBatches::where('user_id', $userId)
            ->withCount('cvs')
            ->latest()
            ->take(5)
            ->get();

        $sectionTypeCounts = SectionTypes::withCount(['cvSections' => function ($q) {
            $q->whereIn('cv_id', Cvs::whereIn('batch_id', CvBatches::where('user_id', auth()->id())->pluck('id'))->pluck('id'));
        }])->get();

        $cvsByDay = Cvs::select(DB::raw("strftime('%Y-%m-%d', created_at) as date"), DB::raw('count(*) as total'))
            ->whereIn('batch_id', CvBatches::where('user_id', $userId)->pluck('id'))
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        return view('dashboard.index', [
            'totalBatches' => $totalBatches,
            'totalCvs' => $totalCvs,
            'draftCvs' => $cvsByStatus['draft'] ?? 0,
            'readyCvs' => $cvsByStatus['ready'] ?? 0,
            'sentCvs' => $cvsByStatus['sent'] ?? 0,
            'recentBatches' => $recentBatches,
            'sectionTypeCounts' => $sectionTypeCounts,
            'cvsByDay' => $cvsByDay,
        ]);
    }
}

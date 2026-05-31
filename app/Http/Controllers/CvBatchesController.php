<?php

namespace App\Http\Controllers;

use App\Models\CvBatches;
use Illuminate\Http\Request;

class CvBatchesController extends Controller
{
    private string $views = "CvBatches.";
    private string $route = "cv-batches.";

    public function index()
    {
        return view($this->views . "index", [
            "data" => CvBatches::where("user_id", auth()->id())
                ->latest()
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate($this->rules());

            CvBatches::create([
                "name" => $validated["name"],
                "description" => $validated["description"] ?? null,
                "user_id" => auth()->id(),
            ]);

            return redirect()
                ->back()
                ->with("success", "Batch created successfully");
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with("error", $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate($this->rules());

            $batch = CvBatches::where("id", $id)
                ->where("user_id", auth()->id())
                ->firstOrFail();

            $batch->update([
                "name" => $validated["name"],
                "description" => $validated["description"] ?? null,
            ]);

            return redirect()
                ->back()
                ->with("success", "Batch updated successfully");
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with("error", $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $batch = CvBatches::where("id", $id)
                ->where("user_id", auth()->id())
                ->firstOrFail();

            $batch->delete();

            return redirect()
                ->back()
                ->with("success", "Batch deleted successfully");
        } catch (\Exception $e) {
            return redirect()->back()->with("error", $e->getMessage());
        }
    }

    private function rules(): array
    {
        return [
            "name" => "required|string|max:255",
            "description" => "nullable|string",
        ];
    }
}

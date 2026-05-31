<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cvs;

class CvsController extends Controller
{
    private string $views = "Cvs.";
    private string $route = "cv.";

    public function index($batch_id)
    {
        return view($this->views . "index", [
            "data" => Cvs::where("batch_id", $batch_id)->get(),
        ]);
    }

    public function rules()
    {
        $data = [
            "company_name" => "required|string|max:255",
            "position_name" => "required|string|max:255",
            "template_id" => "required",
        ];

        return $data;
    }
}

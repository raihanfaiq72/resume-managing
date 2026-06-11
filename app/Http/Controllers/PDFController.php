<?php

namespace App\Http\Controllers;

use App\Models\CvBatches;
use App\Models\Cvs;
use App\Services\CVRenderService;
use Illuminate\Http\Response;

class PDFController extends Controller
{
    protected CVRenderService $renderService;

    public function __construct()
    {
        $this->renderService = app(CVRenderService::class);
    }

    public function generate(CvBatches $cvBatch, Cvs $cv)
    {
        if ($cvBatch->user_id !== auth()->id() || $cv->batch_id !== $cvBatch->id) {
            abort(403);
        }

        $html = $this->renderService->render($cv);

        $filename = 'CV_' . str_replace(' ', '_', $cv->company_name) . '_' . str_replace(' ', '_', $cv->position_name) . '.pdf';

        try {
            if (class_exists('\Spatie\Browsershot\Browsershot')) {
                $pdf = \Spatie\Browsershot\Browsershot::html($html)
                    ->setOption('landscape', false)
                    ->setOption('printBackground', true)
                    ->setOption('margin', ['top' => 10, 'right' => 10, 'bottom' => 10, 'left' => 10])
                    ->setNodeBinary(env('NODE_BINARY', '/usr/local/bin/node'))
                    ->setNpmBinary(env('NPM_BINARY', '/usr/local/bin/npm'))
                    ->pdf();

                return new Response($pdf, 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                ]);
            }
        } catch (\Exception $e) {
        }

        return response()->json([
            'success' => false,
            'message' => 'PDF generation requires spatie/browsershot. Run: composer require spatie/browsershot',
        ]);
    }
}

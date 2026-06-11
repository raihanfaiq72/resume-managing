<?php
require 'vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$service = new \App\Services\CVRenderService();

$cv = \App\Models\Cvs::first();
if ($cv) {
    // Generate a temporary template with data-var syntax from the frontend
    $html = <<<HTML
    <p><span class="section-placeholder block-start" data-var="{{#project}}" contenteditable="false">Mulai Blok: Project</span></p>
    <div>
        <h1><span class="section-placeholder" data-var="{{project_name}}" contenteditable="false">Nama Proyek</span></h1>
        <p><span class="section-placeholder" data-var="{{description}}" contenteditable="false">Deskripsi Proyek</span></p>
    </div>
    <p><span class="section-placeholder block-end" data-var="{{/project}}" contenteditable="false">Akhir Blok: Project</span></p>
HTML;

    // Use reflection to call private method
    $reflection = new \ReflectionClass($service);
    $method = $reflection->getMethod('injectSections');
    $method->setAccessible(true);
    
    // We need sections
    $sections = $cv->sections()->with('sectionType')->get()->groupBy(fn($s) => $s->sectionType->slug);
    
    if (isset($sections['project'])) {
        $result = $method->invoke($service, $html, $sections);
        echo "RESULT:\n$result\n";
    } else {
        echo "No project sections found in CV id " . $cv->id . "\n";
    }
} else {
    echo "No CVs found.\n";
}

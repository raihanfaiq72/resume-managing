<?php
require 'vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$service = new \App\Services\CVRenderService();

$cv = \App\Models\Cvs::first();
if ($cv) {
    // Generate a temporary template
    $html = <<<HTML
    <p><span class="section-placeholder" contenteditable="false">{{#project}}</span>&nbsp;</p>
    <div>
        <h1><span class="section-placeholder" contenteditable="false">{{project_name}}</span>&nbsp;</h1>
        <p><span class="section-placeholder" contenteditable="false">{{description}}</span>&nbsp;</p>
    </div>
    <p><span class="section-placeholder" contenteditable="false">{{/project}}</span>&nbsp;</p>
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

<?php

namespace Database\Seeders;

use App\Models\CvTemplates;
use Illuminate\Database\Seeder;

class CvTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'name' => 'ATS Standard Clean',
                'slug' => 'ats-standard',
                'html_template' => $this->atsHtml(),
                'css_template' => $this->atsCss(),
            ],
            [
                'name' => 'Modern Minimalist',
                'slug' => 'modern-minimal',
                'html_template' => $this->modernHtml(),
                'css_template' => $this->modernCss(),
            ],
        ];

        foreach ($templates as $data) {
            CvTemplates::create($data);
        }
    }

    private function atsHtml(): string
    {
        return <<<'HTML'
<div class="cv-ats">
  <div class="cv-header">
    <h1 class="cv-name">{{company_name}}</h1>
    <p class="cv-position">{{position_name}}</p>
  </div>
  <div class="cv-body">
    {{section:summary}}
    {{section:experience[]}}
    {{section:education[]}}
    {{section:organization[]}}
    {{section:project[]}}
    {{section:skill}}
    {{section:achievement[]}}
    {{section:certification[]}}
  </div>
</div>
HTML;
    }

    private function atsCss(): string
    {
        return <<<'CSS'
.cv-ats { font-family: 'Arial', sans-serif; max-width: 800px; margin: 0 auto; padding: 40px; color: #333; }
.cv-header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 30px; }
.cv-name { font-size: 26px; font-weight: bold; text-transform: uppercase; margin: 0; letter-spacing: 1px; }
.cv-position { font-size: 14px; color: #666; margin: 5px 0 0; }
.cv-section { margin-bottom: 22px; }
.cv-section-title { font-size: 13px; font-weight: bold; text-transform: uppercase; border-bottom: 1px solid #999; padding-bottom: 4px; margin-bottom: 10px; letter-spacing: 0.5px; }
.cv-entry { margin-bottom: 14px; }
.cv-entry-header { display: flex; justify-content: space-between; align-items: baseline; }
.cv-entry-title { font-weight: bold; font-size: 13px; }
.cv-entry-date { font-size: 11px; color: #777; }
.cv-entry-subtitle { font-style: italic; font-size: 12px; color: #555; margin-top: 2px; }
.cv-entry-desc { font-size: 12px; line-height: 1.5; margin: 4px 0 0; color: #444; }
.cv-summary-text { font-size: 12px; line-height: 1.6; text-align: justify; }
.cv-skill-category { font-weight: bold; }
.cv-entry { page-break-inside: avoid; }
CSS;
    }

    private function modernHtml(): string
    {
        return <<<'HTML'
<div class="cv-modern">
  <div class="cv-sidebar">
    <div class="cv-header">
      <h1 class="cv-name">{{company_name}}</h1>
      <p class="cv-position">{{position_name}}</p>
    </div>
    {{section:skill}}
    {{section:certification[]}}
  </div>
  <div class="cv-main">
    {{section:summary}}
    {{section:experience[]}}
    {{section:education[]}}
    {{section:project[]}}
    {{section:organization[]}}
    {{section:achievement[]}}
  </div>
</div>
HTML;
    }

    private function modernCss(): string
    {
        return <<<'CSS'
.cv-modern { display: flex; max-width: 800px; margin: 0 auto; font-family: 'Helvetica Neue', Arial, sans-serif; color: #333; }
.cv-sidebar { width: 35%; background: #2d2d2d; color: #fff; padding: 30px 20px; }
.cv-main { width: 65%; padding: 30px 25px; }
.cv-header { margin-bottom: 25px; }
.cv-name { font-size: 22px; font-weight: 300; text-transform: uppercase; margin: 0; color: #fff; letter-spacing: 2px; }
.cv-position { font-size: 12px; color: #aaa; margin: 5px 0 0; }
.cv-section { margin-bottom: 20px; }
.cv-section-title { font-size: 12px; font-weight: bold; text-transform: uppercase; border-bottom: 1px solid currentColor; padding-bottom: 4px; margin-bottom: 10px; letter-spacing: 1px; }
.cv-sidebar .cv-section-title { border-bottom-color: rgba(255,255,255,0.3); }
.cv-main .cv-section-title { border-bottom-color: #2d2d2d; }
.cv-main .cv-section-title { color: #2d2d2d; }
.cv-entry { margin-bottom: 12px; }
.cv-entry-header { display: flex; justify-content: space-between; align-items: baseline; }
.cv-entry-title { font-weight: bold; font-size: 12px; }
.cv-entry-date { font-size: 11px; color: #999; }
.cv-entry-subtitle { font-style: italic; font-size: 11px; color: #777; }
.cv-entry-desc { font-size: 11px; line-height: 1.5; margin: 3px 0 0; color: #555; }
.cv-summary-text { font-size: 11px; line-height: 1.6; }
.cv-skill-category { font-weight: bold; }
.cv-sidebar .cv-entry-desc, .cv-sidebar .cv-entry-subtitle, .cv-sidebar .cv-entry-date { color: #ccc; }
.cv-sidebar .cv-entry-title { color: #fff; }
.cv-sidebar .cv-summary-text { color: #ccc; }
.cv-sidebar .cv-skill-category { color: #fff; }
CSS;
    }
}

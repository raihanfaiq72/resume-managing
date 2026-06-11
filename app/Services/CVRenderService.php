<?php

namespace App\Services;

use App\Models\Cvs;
use App\Models\CvSections;
use Illuminate\Support\Collection;

class CVRenderService
{
    public function render(Cvs $cv): string
    {
        $sections = $cv->sections()
            ->with('sectionType')
            ->get()
            ->groupBy(fn($s) => $s->sectionType->slug);

        $template = $cv->template;

        if (!$template) {
            return $this->renderDefault($cv, $sections);
        }

        $html = $this->injectSections($template->html_template, $sections);
        $html = $this->injectMeta($html, $cv);

        return $this->wrap($html, $template->css_template);
    }

    public function renderPreview(Cvs $cv): string
    {
        return $this->render($cv);
    }

    private function injectMeta(string $html, Cvs $cv): string
    {
        // Decode data-var placeholders back to raw syntax
        $html = preg_replace('/<span[^>]*data-var="([^"]+)"[^>]*>.*?<\/span>/is', '$1', $html);

        $replacements = [
            'company_name' => e($cv->company_name),
            'position_name' => e($cv->position_name),
            'batch_name' => e($cv->batch?->name ?? ''),
        ];
        
        foreach ($replacements as $key => $val) {
            $html = preg_replace('/\{\{' . $key . '\}\}/is', $val, $html);
        }
        
        return $html;
    }

    private function injectSections(string $html, Collection $sections): string
    {
        // Decode data-var placeholders back to raw syntax
        $html = preg_replace('/<span[^>]*data-var="([^"]+)"[^>]*>.*?<\/span>/is', '$1', $html);

        // Pre-clean block placeholders to remove wrapping paragraphs if they are alone
        $html = preg_replace('/<p[^>]*>\s*(\{\{#[a-z_]+\}\})\s*(?:&nbsp;|\s)*<\/p>/is', '$1', $html);
        $html = preg_replace('/<p[^>]*>\s*(\{\{\/[a-z_]+\}\})\s*(?:&nbsp;|\s)*<\/p>/is', '$1', $html);

        foreach ($sections as $slug => $group) {
            // Handle Custom Block Layout: {{#slug}} ... {{/slug}}
            $pattern = '/\{\{#' . $slug . '\}\}(.*?)\{\{\/' . $slug . '\}\}/is';
            if (preg_match_all($pattern, $html, $matches, PREG_SET_ORDER)) {
                foreach ($matches as $match) {
                    $blockHtml = $match[0];
                    $innerHtml = $match[1];
                    $renderedBlock = '';

                    foreach ($group as $section) {
                        $items = is_array($section->content) && isset($section->content[0]) 
                            ? $section->content 
                            : (is_array($section->content) ? [$section->content] : []);
                            
                        foreach ($items as $item) {
                            $itemHtml = $innerHtml;
                            if (is_array($item)) {
                                foreach ($item as $key => $value) {
                                    if (is_string($value) || is_numeric($value)) {
                                        $varPattern = '/\{\{' . preg_quote($key, '/') . '\}\}/is';
                                        $itemHtml = preg_replace($varPattern, e((string)$value), $itemHtml);
                                    }
                                }
                            }
                            // Replace section_title
                            $varPattern = '/\{\{section_title\}\}/is';
                            $itemHtml = preg_replace($varPattern, e($section->title), $itemHtml);
                            
                            $renderedBlock .= $itemHtml;
                        }
                    }
                    
                    $html = str_replace($blockHtml, $renderedBlock, $html);
                }
            }

            // Fallback for Auto Section: {{section:slug}}
            $rendered = $group->map(fn($s) => $this->renderBlock($s, $slug))->implode('');
            $html = preg_replace('/\{\{section:' . $slug . '(?:\[\])?\}\}/is', $rendered, $html);
        }

        // Clean any leftover block placeholders or general placeholders except meta ones
        $html = preg_replace('/\{\{#[a-z_]+\}\}|\{\{\/[a-z_]+\}\}/is', '', $html);
        $html = preg_replace('/\{\{section:[a-z_]+(?:\[\])?\}\}/is', '', $html);
        
        // Remove left-over unreplaced variables from items (like {{project_name}} if not provided)
        // But exclude company_name, position_name, batch_name because they are replaced in injectMeta
        $html = preg_replace_callback('/\{\{([a-z_]+)\}\}/is', function ($matches) {
            if (in_array($matches[1], ['company_name', 'position_name', 'batch_name'])) {
                return $matches[0]; // keep it
            }
            return ''; // remove it
        }, $html);

        return $html;
    }

    private function renderBlock(CvSections $section, string $slug): string
    {
        $title = e($section->title);
        $content = $section->content;

        return match ($slug) {
            'summary' => $this->summary($content, $title),
            'education' => $this->listBlock($content, $title, ['institution', 'degree', 'start_date', 'end_date', 'description']),
            'experience' => $this->listBlock($content, $title, ['company', 'position', 'start_date', 'end_date', 'description']),
            'organization' => $this->listBlock($content, $title, ['organization', 'role', 'start_date', 'end_date', 'description']),
            'project' => $this->listBlock($content, $title, ['project_name', 'description']),
            'achievement' => $this->listBlock($content, $title, ['title', 'description', 'achievement_year']),
            'certification' => $this->listBlock($content, $title, ['name', 'issuer', 'issuer_date']),
            'skill' => $this->skills($content, $title),
            default => $this->fallback($content, $title),
        };
    }

    private function summary($content, string $title): string
    {
        $text = e(is_array($content) ? ($content['text'] ?? '') : $content);
        return <<<HTML
        <div class="cv-section cv-summary">
            <h3 class="cv-section-title">{$title}</h3>
            <p class="cv-summary-text">{$text}</p>
        </div>
        HTML;
    }

    private function listBlock($content, string $title, array $fields): string
    {
        $items = is_array($content) && isset($content[0]) ? $content : [$content];
        $html = '<div class="cv-section"><h3 class="cv-section-title">' . $title . '</h3>';

        foreach ($items as $item) {
            $html .= '<div class="cv-entry">';
            if (in_array('company', $fields) || in_array('institution', $fields) || in_array('organization', $fields)) {
                $primary = e($item[$fields[0]] ?? '');
                $secondary = e($item[$fields[1]] ?? '');
                $start = e($item['start_date'] ?? '');
                $end = e($item['end_date'] ?? '');
                $html .= '<div class="cv-entry-header"><span class="cv-entry-title">' . $primary . '</span>';
                if ($start || $end) {
                    $html .= '<span class="cv-entry-date">' . $start . ' – ' . $end . '</span>';
                }
                $html .= '</div>';
                if ($secondary) {
                    $html .= '<div class="cv-entry-subtitle">' . $secondary . '</div>';
                }
            } elseif (in_array('project_name', $fields)) {
                $html .= '<div class="cv-entry-header"><span class="cv-entry-title">' . e($item['project_name'] ?? '') . '</span></div>';
            } elseif (in_array('title', $fields)) {
                $html .= '<div class="cv-entry-header"><span class="cv-entry-title">' . e($item['title'] ?? '') . '</span>';
                if (!empty($item['achievement_year'])) {
                    $html .= '<span class="cv-entry-date">' . e($item['achievement_year']) . '</span>';
                }
                $html .= '</div>';
            } elseif (in_array('name', $fields)) {
                $html .= '<div class="cv-entry-header"><span class="cv-entry-title">' . e($item['name'] ?? '') . '</span>';
                if (!empty($item['issuer_date'])) {
                    $html .= '<span class="cv-entry-date">' . e($item['issuer_date']) . '</span>';
                }
                $html .= '</div>';
                if (!empty($item['issuer'])) {
                    $html .= '<div class="cv-entry-subtitle">' . e($item['issuer']) . '</div>';
                }
            }

            if (!empty($item['description'])) {
                $html .= '<p class="cv-entry-desc">' . e($item['description']) . '</p>';
            }

            $html .= '</div>';
        }

        $html .= '</div>';
        return $html;
    }

    private function skills($content, string $title): string
    {
        $items = is_array($content) && isset($content[0]) ? $content : (is_array($content) ? [$content] : []);
        $grouped = [];
        foreach ($items as $item) {
            $cat = e($item['category'] ?? 'General');
            $grouped[$cat][] = e($item['name'] ?? '');
        }

        $html = '<div class="cv-section cv-skill"><h3 class="cv-section-title">' . $title . '</h3>';
        foreach ($grouped as $cat => $names) {
            $html .= '<div class="cv-entry"><span class="cv-skill-category">' . $cat . ':</span> ' . implode(', ', $names) . '</div>';
        }
        $html .= '</div>';
        return $html;
    }

    private function fallback($content, string $title): string
    {
        $text = e(is_array($content) ? json_encode($content) : $content);
        return '<div class="cv-section"><h3 class="cv-section-title">' . $title . '</h3><p>' . $text . '</p></div>';
    }

    private function renderDefault(Cvs $cv, Collection $sections): string
    {
        $html = '<div class="cv-default-template">';
        $html .= '<div class="cv-header"><h1 class="cv-name">' . e($cv->company_name) . '</h1>';
        $html .= '<p class="cv-position">' . e($cv->position_name) . '</p></div>';

        foreach ($sections as $slug => $group) {
            foreach ($group as $section) {
                $html .= $this->renderBlock($section, $slug);
            }
        }

        $html .= '</div>';

        $css = '
            .cv-default-template { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 40px; color: #333; }
            .cv-header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 30px; }
            .cv-name { font-size: 24px; font-weight: bold; text-transform: uppercase; margin: 0; }
            .cv-position { font-size: 14px; color: #666; margin: 5px 0 0; }
            .cv-section { margin-bottom: 20px; }
            .cv-section-title { font-size: 14px; font-weight: bold; text-transform: uppercase; border-bottom: 1px solid #ccc; padding-bottom: 5px; margin-bottom: 10px; }
            .cv-entry { margin-bottom: 12px; }
            .cv-entry-header { display: flex; justify-content: space-between; align-items: baseline; }
            .cv-entry-title { font-weight: bold; font-size: 13px; }
            .cv-entry-date { font-size: 12px; color: #666; }
            .cv-entry-subtitle { font-style: italic; font-size: 12px; color: #555; }
            .cv-entry-desc { font-size: 12px; line-height: 1.5; margin: 4px 0 0; }
            .cv-summary-text { font-size: 12px; line-height: 1.6; text-align: justify; }
            .cv-skill-category { font-weight: bold; }
        ';

        return $this->wrap($html, $css);
    }

    private function wrap(string $html, string $css): string
    {
        return '<style>' . $css . '</style><div class="cv-render">' . $html . '</div>';
    }
}

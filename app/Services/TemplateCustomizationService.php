<?php

namespace App\Services;

use App\Models\Resume;

class TemplateCustomizationService
{
    /**
     * Apply colors to resume
     */
    public function applyColors(Resume $resume, array $colors): Resume
    {
        $customization = $resume->customization ?? [];

        $customization['primary_color'] = $colors['primary'] ?? '#3B82F6';
        $customization['secondary_color'] = $colors['secondary'] ?? '#1E40AF';
        $customization['text_color'] = $colors['text'] ?? '#1F2937';
        $customization['background_color'] = $colors['background'] ?? '#FFFFFF';

        $resume->update(['customization' => $customization]);

        return $resume->fresh();
    }

    /**
     * Apply fonts to resume
     */
    public function applyFonts(Resume $resume, array $fonts): Resume
    {
        $customization = $resume->customization ?? [];

        $customization['font_family'] = $fonts['family'] ?? 'Inter';
        $customization['font_size'] = $fonts['size'] ?? 14;
        $customization['heading_font'] = $fonts['heading'] ?? 'Inter';
        $customization['line_height'] = $fonts['line_height'] ?? 1.6;

        $resume->update(['customization' => $customization]);

        return $resume->fresh();
    }

    /**
     * Apply layout to resume
     */
    public function applyLayout(Resume $resume, array $layout): Resume
    {
        $customization = $resume->customization ?? [];

        $customization['layout'] = $layout['type'] ?? 'single-column';
        $customization['margins'] = [
            'top' => $layout['margin_top'] ?? 20,
            'right' => $layout['margin_right'] ?? 20,
            'bottom' => $layout['margin_bottom'] ?? 20,
            'left' => $layout['margin_left'] ?? 20,
        ];
        $customization['spacing'] = $layout['spacing'] ?? 'normal';
        $customization['alignment'] = $layout['alignment'] ?? 'left';

        $resume->update(['customization' => $customization]);

        return $resume->fresh();
    }

    /**
     * Apply spacing to resume
     */
    public function applySpacing(Resume $resume, array $spacing): Resume
    {
        $customization = $resume->customization ?? [];

        $customization['section_spacing'] = $spacing['section'] ?? 16;
        $customization['paragraph_spacing'] = $spacing['paragraph'] ?? 8;
        $customization['item_spacing'] = $spacing['item'] ?? 12;

        $resume->update(['customization' => $customization]);

        return $resume->fresh();
    }

    /**
     * Apply complete customization
     */
    public function applyCustomization(Resume $resume, array $customization): Resume
    {
        if (isset($customization['colors'])) {
            $this->applyColors($resume, $customization['colors']);
        }

        if (isset($customization['fonts'])) {
            $this->applyFonts($resume, $customization['fonts']);
        }

        if (isset($customization['layout'])) {
            $this->applyLayout($resume, $customization['layout']);
        }

        if (isset($customization['spacing'])) {
            $this->applySpacing($resume, $customization['spacing']);
        }

        return $resume->fresh();
    }

    /**
     * Reset customization to defaults
     */
    public function resetCustomization(Resume $resume): Resume
    {
        $resume->update(['customization' => null]);

        return $resume->fresh();
    }

    /**
     * Get CSS from customization
     */
    public function generateCSS(Resume $resume): string
    {
        $customization = $resume->customization ?? [];

        $css = ":root {\n";

        // Colors
        $css .= "  --primary-color: " . ($customization['primary_color'] ?? '#3B82F6') . ";\n";
        $css .= "  --secondary-color: " . ($customization['secondary_color'] ?? '#1E40AF') . ";\n";
        $css .= "  --text-color: " . ($customization['text_color'] ?? '#1F2937') . ";\n";
        $css .= "  --background-color: " . ($customization['background_color'] ?? '#FFFFFF') . ";\n";

        // Fonts
        $css .= "  --font-family: " . ($customization['font_family'] ?? 'Inter') . ", sans-serif;\n";
        $css .= "  --font-size: " . ($customization['font_size'] ?? 14) . "px;\n";
        $css .= "  --heading-font: " . ($customization['heading_font'] ?? 'Inter') . ", sans-serif;\n";
        $css .= "  --line-height: " . ($customization['line_height'] ?? 1.6) . ";\n";

        // Spacing
        $css .= "  --section-spacing: " . ($customization['section_spacing'] ?? 16) . "px;\n";
        $css .= "  --paragraph-spacing: " . ($customization['paragraph_spacing'] ?? 8) . "px;\n";

        $css .= "}\n";

        return $css;
    }

    /**
     * Get default customization
     */
    public function getDefaults(): array
    {
        return [
            'primary_color' => '#3B82F6',
            'secondary_color' => '#1E40AF',
            'text_color' => '#1F2937',
            'background_color' => '#FFFFFF',
            'font_family' => 'Inter',
            'font_size' => 14,
            'heading_font' => 'Inter',
            'line_height' => 1.6,
            'layout' => 'single-column',
            'margins' => [
                'top' => 20,
                'right' => 20,
                'bottom' => 20,
                'left' => 20,
            ],
            'spacing' => 'normal',
            'alignment' => 'left',
            'section_spacing' => 16,
            'paragraph_spacing' => 8,
            'item_spacing' => 12,
        ];
    }
}

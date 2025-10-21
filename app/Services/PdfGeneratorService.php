<?php

namespace App\Services;

use App\Models\Resume;
use App\Models\Template;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\View;

class PdfGeneratorService
{
    /**
     * Generate PDF from resume
     */
    public function generate(Resume $resume, bool $withWatermark = false)
    {
        $resume->load('sections.sectionable', 'template', 'user');

        // Prepare data for template
        $data = [
            'resume' => $resume,
            'personalInfo' => $resume->getPersonalInfo(),
            'experiences' => $resume->getExperiences(),
            'educations' => $resume->getEducations(),
            'skills' => $resume->getSkills(),
            'languages' => $resume->getLanguages(),
            'certificates' => $resume->getCertificates(),
            'customization' => $resume->customization ?? [],
            'withWatermark' => $withWatermark,
        ];

        // Get template blade view
        $templateView = $resume->template->blade_view ?? 'templates.default';

        // Generate HTML
        $html = View::make($templateView, $data)->render();

        // Generate PDF
        $pdf = Pdf::loadHTML($html)
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'Arial',
                'fontDir' => storage_path('fonts'),
                'fontCache' => storage_path('fonts'),
                'chroot' => public_path(),
            ]);

        // Add watermark if needed
        if ($withWatermark) {
            $pdf = $this->addWatermark($pdf);
        }

        return $pdf;
    }

    /**
     * Generate PDF with specific template
     */
    public function generateWithTemplate(Resume $resume, Template $template, bool $withWatermark = false)
    {
        $originalTemplate = $resume->template_id;
        $resume->template_id = $template->id;
        $resume->load('template');

        $pdf = $this->generate($resume, $withWatermark);

        $resume->template_id = $originalTemplate;

        return $pdf;
    }

    /**
     * Add watermark to PDF
     */
    protected function addWatermark($pdf)
    {
        // Add watermark using DomPDF
        $pdf->setOption('watermarkText', 'CV Maker Pro - Free Version');
        $pdf->setOption('watermarkTextAlpha', 0.1);

        return $pdf;
    }

    /**
     * Save PDF to storage
     */
    public function savePdf(Resume $resume, bool $withWatermark = false): string
    {
        $pdf = $this->generate($resume, $withWatermark);

        $filename = 'resume-' . $resume->id . '-' . time() . '.pdf';
        $path = storage_path('app/exports/' . $filename);

        // Ensure directory exists
        if (!file_exists(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        $pdf->save($path);

        return $path;
    }

    /**
     * Get PDF as base64
     */
    public function getBase64(Resume $resume, bool $withWatermark = false): string
    {
        $pdf = $this->generate($resume, $withWatermark);
        return base64_encode($pdf->output());
    }

    /**
     * Stream PDF to browser
     */
    public function stream(Resume $resume, bool $withWatermark = false)
    {
        $pdf = $this->generate($resume, $withWatermark);
        $filename = $this->sanitizeFilename($resume->title) . '.pdf';

        return $pdf->stream($filename);
    }

    /**
     * Download PDF
     */
    public function download(Resume $resume, bool $withWatermark = false)
    {
        $pdf = $this->generate($resume, $withWatermark);
        $filename = $this->sanitizeFilename($resume->title) . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Sanitize filename
     */
    protected function sanitizeFilename(string $filename): string
    {
        $filename = preg_replace('/[^a-zA-Z0-9\s\-_\u0600-\u06FF]/', '', $filename);
        $filename = preg_replace('/\s+/', '-', $filename);
        $filename = trim($filename, '-');

        return $filename ?: 'resume';
    }
}

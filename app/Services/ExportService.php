<?php

namespace App\Services;

use App\Models\Resume;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use ZipArchive;

class ExportService
{
    protected $pdfService;

    public function __construct(PdfGeneratorService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    /**
     * Generate Word document
     */
    public function generateWord(Resume $resume): string
    {
        $resume->load('sections.sectionable', 'template');

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        // Add personal info
        $personalInfo = $resume->getPersonalInfo();
        if ($personalInfo) {
            $section->addText($personalInfo->full_name, ['bold' => true, 'size' => 20]);
            $section->addText($personalInfo->email);
            if ($personalInfo->phone) {
                $section->addText($personalInfo->phone);
            }
            $section->addTextBreak(1);
        }

        // Add summary
        if ($resume->summary) {
            $section->addText('نبذة تعريفية', ['bold' => true, 'size' => 14]);
            $section->addText($resume->summary);
            $section->addTextBreak(1);
        }

        // Add experiences
        $experiences = $resume->getExperiences();
        if ($experiences->isNotEmpty()) {
            $section->addText('الخبرات العملية', ['bold' => true, 'size' => 14]);
            foreach ($experiences as $exp) {
                $section->addText($exp->job_title . ' - ' . $exp->company, ['bold' => true]);
                $section->addText($exp->formatted_date_range, ['italic' => true]);
                if ($exp->description) {
                    $section->addText($exp->description);
                }
                $section->addTextBreak(1);
            }
        }

        // Add educations
        $educations = $resume->getEducations();
        if ($educations->isNotEmpty()) {
            $section->addText('التعليم', ['bold' => true, 'size' => 14]);
            foreach ($educations as $edu) {
                $section->addText($edu->degree . ' في ' . $edu->field_of_study, ['bold' => true]);
                $section->addText($edu->institution);
                $section->addText($edu->formatted_date_range, ['italic' => true]);
                $section->addTextBreak(1);
            }
        }

        // Add skills
        $skills = $resume->getSkills();
        if ($skills->isNotEmpty()) {
            $section->addText('المهارات', ['bold' => true, 'size' => 14]);
            $skillNames = $skills->pluck('name')->implode(', ');
            $section->addText($skillNames);
            $section->addTextBreak(1);
        }

        // Add languages
        $languages = $resume->getLanguages();
        if ($languages->isNotEmpty()) {
            $section->addText('اللغات', ['bold' => true, 'size' => 14]);
            foreach ($languages as $lang) {
                $section->addText($lang->name . ' - ' . $lang->proficiency_label);
            }
            $section->addTextBreak(1);
        }

        // Save to temp file
        $filename = 'resume-' . $resume->id . '-' . time() . '.docx';
        $path = storage_path('app/temp/' . $filename);

        // Ensure directory exists
        if (!file_exists(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($path);

        return $path;
    }

    /**
     * Generate HTML file
     */
    public function generateHtml(Resume $resume): string
    {
        $resume->load('sections.sectionable', 'template');

        $data = [
            'resume' => $resume,
            'personalInfo' => $resume->getPersonalInfo(),
            'experiences' => $resume->getExperiences(),
            'educations' => $resume->getEducations(),
            'skills' => $resume->getSkills(),
            'languages' => $resume->getLanguages(),
            'certificates' => $resume->getCertificates(),
            'customization' => $resume->customization ?? [],
        ];

        $templateView = $resume->template->blade_view ?? 'templates.default';

        return View::make($templateView, $data)->render();
    }

    /**
     * Generate Image (PNG) from resume
     */
    public function generateImage(Resume $resume): string
    {
        // First generate PDF
        $pdfPath = $this->pdfService->savePdf($resume);

        // Convert PDF to image using Imagick
        try {
            $imagick = new \Imagick();
            $imagick->setResolution(300, 300);
            $imagick->readImage($pdfPath . '[0]'); // First page only
            $imagick->setImageFormat('png');
            $imagick->setImageCompression(\Imagick::COMPRESSION_JPEG);
            $imagick->setImageCompressionQuality(90);

            $filename = 'resume-' . $resume->id . '-' . time() . '.png';
            $path = storage_path('app/temp/' . $filename);

            $imagick->writeImage($path);
            $imagick->clear();
            $imagick->destroy();

            // Delete temp PDF
            @unlink($pdfPath);

            return $path;

        } catch (\Exception $e) {
            throw new \Exception('تعذر تحويل السيرة الذاتية إلى صورة: ' . $e->getMessage());
        }
    }

    /**
     * Generate ZIP file containing multiple resumes
     */
    public function generateZip($resumes, bool $withWatermark = false): string
    {
        $zip = new ZipArchive();
        $zipFilename = 'resumes-' . time() . '.zip';
        $zipPath = storage_path('app/temp/' . $zipFilename);

        if ($zip->open($zipPath, ZipArchive::CREATE) !== true) {
            throw new \Exception('تعذر إنشاء ملف ZIP');
        }

        foreach ($resumes as $resume) {
            $pdfPath = $this->pdfService->savePdf($resume, $withWatermark);
            $pdfFilename = $this->sanitizeFilename($resume->title) . '.pdf';

            $zip->addFile($pdfPath, $pdfFilename);
        }

        $zip->close();

        // Clean up temporary PDFs
        foreach ($resumes as $resume) {
            $pdfPath = storage_path('app/exports/resume-' . $resume->id . '*.pdf');
            array_map('unlink', glob($pdfPath));
        }

        return $zipPath;
    }

    /**
     * Send resume via email
     */
    public function sendViaEmail(Resume $resume, string $email, string $format = 'pdf', ?string $message = null)
    {
        $filePath = match($format) {
            'pdf' => $this->pdfService->savePdf($resume),
            'word' => $this->generateWord($resume),
            'html' => $this->saveHtmlToFile($resume),
            default => throw new \Exception('Invalid format'),
        };

        $filename = $this->sanitizeFilename($resume->title) . '.' . $format;

        Mail::send('emails.resume-share', [
            'resume' => $resume,
            'message' => $message,
        ], function ($mail) use ($email, $filePath, $filename) {
            $mail->to($email)
                ->subject('تم مشاركة سيرة ذاتية معك')
                ->attach($filePath, ['as' => $filename]);
        });

        // Clean up temp file
        @unlink($filePath);
    }

    /**
     * Save HTML to file
     */
    protected function saveHtmlToFile(Resume $resume): string
    {
        $html = $this->generateHtml($resume);
        $filename = 'resume-' . $resume->id . '-' . time() . '.html';
        $path = storage_path('app/temp/' . $filename);

        file_put_contents($path, $html);

        return $path;
    }

    /**
     * Sanitize filename
     */
    public function sanitizeFilename(string $filename): string
    {
        $filename = preg_replace('/[^a-zA-Z0-9\s\-_\u0600-\u06FF]/', '', $filename);
        $filename = preg_replace('/\s+/', '-', $filename);
        $filename = trim($filename, '-');

        return $filename ?: 'resume';
    }
}

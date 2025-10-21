<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use App\Services\PdfGeneratorService;
use App\Services\ExportService;
use App\Jobs\GeneratePdfJob;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    protected $pdfService;
    protected $exportService;

    public function __construct(PdfGeneratorService $pdfService, ExportService $exportService)
    {
        $this->pdfService = $pdfService;
        $this->exportService = $exportService;
    }

    /**
     * Export resume as PDF
     */
    public function exportPdf(Request $request, Resume $resume)
    {
        $this->authorize('export', $resume);
        $this->authorize('downloadAs', [$resume, 'pdf']);

        $watermark = !auth()->user()->canRemoveWatermark();

        try {
            // Check if async export is needed
            if ($request->boolean('async')) {
                GeneratePdfJob::dispatch($resume, $watermark, auth()->id());

                return response()->json([
                    'success' => true,
                    'message' => 'جاري تجهيز ملف PDF... سيتم إرساله إلى بريدك الإلكتروني',
                ]);
            }

            // Generate PDF immediately
            $pdf = $this->pdfService->generate($resume, $watermark);

            $resume->markAsExported();

            $filename = $this->exportService->sanitizeFilename($resume->title) . '.pdf';

            return response()->streamDownload(function() use ($pdf) {
                echo $pdf->output();
            }, $filename, [
                'Content-Type' => 'application/pdf',
            ]);

        } catch (\Exception $e) {
            \Log::error('PDF Export Error: ' . $e->getMessage());

            return redirect()
                ->back()
                ->with('error', 'حدث خطأ أثناء تصدير ملف PDF. يرجى المحاولة مرة أخرى.');
        }
    }

    /**
     * Export resume as Word (DOCX)
     */
    public function exportWord(Resume $resume)
    {
        $this->authorize('export', $resume);
        $this->authorize('downloadAs', [$resume, 'word']);

        try {
            $docx = $this->exportService->generateWord($resume);

            $resume->markAsExported();

            $filename = $this->exportService->sanitizeFilename($resume->title) . '.docx';

            return response()->download($docx, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            ])->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            \Log::error('Word Export Error: ' . $e->getMessage());

            return redirect()
                ->back()
                ->with('error', 'حدث خطأ أثناء تصدير ملف Word. يرجى المحاولة مرة أخرى.');
        }
    }

    /**
     * Export resume as Image (PNG)
     */
    public function exportImage(Resume $resume)
    {
        $this->authorize('export', $resume);
        $this->authorize('downloadAs', [$resume, 'image']);

        try {
            $image = $this->exportService->generateImage($resume);

            $resume->markAsExported();

            $filename = $this->exportService->sanitizeFilename($resume->title) . '.png';

            return response()->download($image, $filename, [
                'Content-Type' => 'image/png',
            ])->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            \Log::error('Image Export Error: ' . $e->getMessage());

            return redirect()
                ->back()
                ->with('error', 'حدث خطأ أثناء تصدير الصورة. يرجى المحاولة مرة أخرى.');
        }
    }

    /**
     * Export resume as HTML
     */
    public function exportHtml(Resume $resume)
    {
        $this->authorize('export', $resume);
        $this->authorize('downloadAs', [$resume, 'html']);

        try {
            $html = $this->exportService->generateHtml($resume);

            $resume->markAsExported();

            $filename = $this->exportService->sanitizeFilename($resume->title) . '.html';

            return response()->streamDownload(function() use ($html) {
                echo $html;
            }, $filename, [
                'Content-Type' => 'text/html',
            ]);

        } catch (\Exception $e) {
            \Log::error('HTML Export Error: ' . $e->getMessage());

            return redirect()
                ->back()
                ->with('error', 'حدث خطأ أثناء تصدير ملف HTML. يرجى المحاولة مرة أخرى.');
        }
    }

    /**
     * Print resume (optimized for printing)
     */
    public function print(Resume $resume)
    {
        $this->authorize('view', $resume);

        $resume->load('sections.sectionable', 'template');

        return view('resumes.print', compact('resume'));
    }

    /**
     * Share resume via email
     */
    public function email(Request $request, Resume $resume)
    {
        $this->authorize('share', $resume);

        $validated = $request->validate([
            'email' => 'required|email',
            'message' => 'nullable|string|max:500',
            'format' => 'required|in:pdf,word,html',
        ]);

        try {
            $this->exportService->sendViaEmail(
                $resume,
                $validated['email'],
                $validated['format'],
                $validated['message'] ?? null
            );

            return response()->json([
                'success' => true,
                'message' => 'تم إرسال السيرة الذاتية بنجاح إلى ' . $validated['email'],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إرسال البريد الإلكتروني',
            ], 500);
        }
    }

    /**
     * Download all resumes as ZIP
     */
    public function downloadAll()
    {
        $user = auth()->user();
        $resumes = $user->resumes()->with('template', 'sections.sectionable')->get();

        if ($resumes->isEmpty()) {
            return redirect()
                ->back()
                ->with('error', 'ليس لديك سير ذاتية للتصدير');
        }

        try {
            $zipPath = $this->exportService->generateZip($resumes, !$user->canRemoveWatermark());

            return response()->download($zipPath, 'my-resumes.zip', [
                'Content-Type' => 'application/zip',
            ])->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            \Log::error('Bulk Export Error: ' . $e->getMessage());

            return redirect()
                ->back()
                ->with('error', 'حدث خطأ أثناء تصدير السير الذاتية');
        }
    }
}

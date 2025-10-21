<?php

namespace App\Jobs;

use App\Models\Resume;
use App\Models\User;
use App\Services\PdfGeneratorService;
use App\Events\PdfGenerated;
use App\Events\PdfGenerationFailed;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class GeneratePdfJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 120;

    protected $resume;
    protected $withWatermark;
    protected $userId;

    /**
     * Create a new job instance.
     */
    public function __construct(Resume $resume, bool $withWatermark, int $userId)
    {
        $this->resume = $resume;
        $this->withWatermark = $withWatermark;
        $this->userId = $userId;
    }

    /**
     * Execute the job.
     */
    public function handle(PdfGeneratorService $pdfService): void
    {
        try {
            // Generate PDF
            $pdfPath = $pdfService->savePdf($this->resume, $this->withWatermark);

            // Store in permanent location
            $filename = 'resume-' . $this->resume->id . '-' . time() . '.pdf';
            $storagePath = 'exports/' . $this->userId . '/' . $filename;

            Storage::put($storagePath, file_get_contents($pdfPath));

            // Delete temp file
            @unlink($pdfPath);

            // Get download URL
            $downloadUrl = Storage::url($storagePath);

            // Send email to user
            $user = User::find($this->userId);
            if ($user) {
                Mail::send('emails.pdf-ready', [
                    'resume' => $this->resume,
                    'downloadUrl' => $downloadUrl,
                ], function ($message) use ($user) {
                    $message->to($user->email)
                        ->subject('ملف PDF جاهز للتحميل');
                });
            }

            // Fire event
            event(new PdfGenerated($this->resume, $storagePath));

            // Mark as exported
            $this->resume->markAsExported();

        } catch (\Exception $e) {
            // Log error
            \Log::error('PDF Generation Failed: ' . $e->getMessage(), [
                'resume_id' => $this->resume->id,
                'user_id' => $this->userId,
            ]);

            // Fire failed event
            event(new PdfGenerationFailed($this->resume, $e->getMessage()));

            // Rethrow to mark job as failed
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        // Send notification to user
        $user = User::find($this->userId);
        if ($user) {
            Mail::send('emails.pdf-failed', [
                'resume' => $this->resume,
                'error' => $exception->getMessage(),
            ], function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('فشل في إنشاء ملف PDF');
            });
        }

        // Log failure
        \Log::error('PDF Job Failed After Retries', [
            'resume_id' => $this->resume->id,
            'user_id' => $this->userId,
            'error' => $exception->getMessage(),
        ]);
    }
}

<?php


namespace App\Http\Controllers;

use App\Models\CV;
use App\Services\WordExportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class ExportController extends Controller
{
    public function pdf(CV $cv)
    {
        $this->authorize('view', $cv);

        $cv->load([
            'personalInfo', 'educations', 'experiences', 'skills',
            'certifications', 'languages', 'projects', 'references', 'template'
        ]);

        $templateView = 'templates.' . $cv->template->slug;

        $pdf = Pdf::loadView($templateView, compact('cv'))
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'Arial',
            ]);

        $filename = Str::slug($cv->personalInfo->full_name) . '-cv.pdf';

        return $pdf->download($filename);
    }

    public function word(CV $cv)
    {
        $this->authorize('view', $cv);

        $cv->load([
            'personalInfo', 'educations', 'experiences', 'skills',
            'certifications', 'languages', 'projects'
        ]);

        $wordService = new WordExportService($cv);
        $wordService->generate();

        return response()->streamDownload(function() use ($wordService) {
            $wordService->download();
        }, Str::slug($cv->personalInfo->full_name) . '-cv.docx');
    }

    public function print(CV $cv)
    {
        $this->authorize('view', $cv);

        $cv->load([
            'personalInfo', 'educations', 'experiences', 'skills',
            'certifications', 'languages', 'projects', 'references', 'template'
        ]);

        $templateView = 'templates.' . $cv->template->slug;

        return view($templateView, compact('cv'));
    }
}


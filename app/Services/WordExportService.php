<?php

namespace App\Services;

use App\Models\CV;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Style\Font;

class WordExportService
{
    private $phpWord;
    private $section;
    private $cv;

    public function __construct(CV $cv)
    {
        $this->cv = $cv;
        $this->phpWord = new PhpWord();

// Set default font
        $this->phpWord->setDefaultFontName('Arial');
        $this->phpWord->setDefaultFontSize(11);

// Create section
        $this->section = $this->phpWord->addSection([
            'marginLeft' => 720,
            'marginRight' => 720,
            'marginTop' => 720,
            'marginBottom' => 720,
        ]);
    }

    public function generate()
    {
        $this->addHeader();
        $this->addPersonalInfo();
        $this->addSummary();
        $this->addExperience();
        $this->addEducation();
        $this->addSkills();
        $this->addCertifications();
        $this->addLanguages();
        $this->addProjects();

        return $this->phpWord;
    }

    private function addHeader()
    {
        $name = $this->cv->personalInfo->full_name;
        $this->section->addText(
            $name,
            ['bold' => true, 'size' => 20, 'color' => '000000'],
            ['alignment' => 'center', 'spaceAfter' => 100]
        );

        if ($this->cv->personalInfo->job_title) {
            $this->section->addText(
                $this->cv->personalInfo->job_title,
                ['size' => 14, 'color' => '666666'],
                ['alignment' => 'center', 'spaceAfter' => 200]
            );
        }
    }

    private function addPersonalInfo()
    {
        $info = $this->cv->personalInfo;

        $contactInfo = [];
        if ($info->phone) $contactInfo[] = $info->phone;
        if ($info->email) $contactInfo[] = $info->email;
        if ($info->city) $contactInfo[] = "{$info->city}, {$info->country}";

        if (!empty($contactInfo)) {
            $this->section->addText(
                implode(' | ', $contactInfo),
                ['size' => 10, 'color' => '666666'],
                ['alignment' => 'center', 'spaceAfter' => 300]
            );
        }

        if ($info->linkedin || $info->github) {
            $links = [];
            if ($info->linkedin) $links[] = "LinkedIn: {$info->linkedin}";
            if ($info->github) $links[] = "GitHub: {$info->github}";

            $this->section->addText(
                implode(' | ', $links),
                ['size' => 9, 'color' => '0066CC'],
                ['alignment' => 'center', 'spaceAfter' => 300]
            );
        }
    }

    private function addSummary()
    {
        if ($this->cv->personalInfo && $this->cv->personalInfo->professional_summary) {
            $this->addSectionTitle('Professional Summary');
            $this->section->addText(
                $this->cv->personalInfo->professional_summary,
                ['size' => 11],
                ['alignment' => 'both', 'spaceAfter' => 200]
            );
        }
    }

    private function addExperience()
    {
        if ($this->cv->experiences->count() > 0) {
            $this->addSectionTitle('Work Experience');

            foreach ($this->cv->experiences as $exp) {
// Job title
                $this->section->addText(
                    $exp->job_title,
                    ['bold' => true, 'size' => 12],
                    ['spaceAfter' => 100]
                );

// Company and duration
                $this->section->addText(
                    "{$exp->company_name}" . ($exp->location ? ", {$exp->location}" : ''),
                    ['italic' => true, 'size' => 11],
                    ['spaceAfter' => 50]
                );

                $this->section->addText(
                    $exp->duration,
                    ['size' => 10, 'color' => '666666'],
                    ['spaceAfter' => 100]
                );

// Description
                if ($exp->description) {
                    $this->section->addText(
                        $exp->description,
                        ['size' => 11],
                        ['spaceAfter' => 100]
                    );
                }

// Achievements
                if ($exp->achievements && count($exp->achievements) > 0) {
                    foreach ($exp->achievements as $achievement) {
                        $this->section->addListItem(
                            $achievement,
                            0,
                            ['size' => 11],
                            ['spaceAfter' => 50]
                        );
                    }
                }

                $this->section->addTextBreak(1);
            }
        }
    }

    private function addEducation()
    {
        if ($this->cv->educations->count() > 0) {
            $this->addSectionTitle('Education');

            foreach ($this->cv->educations as $edu) {
                $this->section->addText(
                    "{$edu->degree} in {$edu->field_of_study}",
                    ['bold' => true, 'size' => 12],
                    ['spaceAfter' => 100]
                );

                $this->section->addText(
                    $edu->institution,
                    ['italic' => true, 'size' => 11],
                    ['spaceAfter' => 50]
                );

                $duration = $edu->duration . ($edu->grade ? " | Grade: {$edu->grade}" : '');
                $this->section->addText(
                    $duration,
                    ['size' => 10, 'color' => '666666'],
                    ['spaceAfter' => 200]
                );
            }
        }
    }

    private function addSkills()
    {
        if ($this->cv->skills->count() > 0) {
            $this->addSectionTitle('Skills');

            $skillsByCategory = $this->cv->skills->groupBy('category');

            foreach ($skillsByCategory as $category => $skills) {
                $categoryName = $this->getCategoryName($category);
                $skillNames = $skills->pluck('skill_name')->implode(', ');

                $this->section->addText(
                    "{$categoryName}: {$skillNames}",
                    ['size' => 11],
                    ['spaceAfter' => 100]
                );
            }

            $this->section->addTextBreak(1);
        }
    }

    private function addCertifications()
    {
        if ($this->cv->certifications->count() > 0) {
            $this->addSectionTitle('Certifications');

            foreach ($this->cv->certifications as $cert) {
                $certText = "{$cert->certification_name} - {$cert->issuing_organization} ({$cert->issue_date->format('Y')})";
                $this->section->addText(
                    $certText,
                    ['size' => 11],
                    ['spaceAfter' => 100]
                );
            }

            $this->section->addTextBreak(1);
        }
    }

    private function addLanguages()
    {
        if ($this->cv->languages->count() > 0) {
            $this->addSectionTitle('Languages');

            $languages = $this->cv->languages->map(function($lang) {
                return "{$lang->language_name} ({$lang->proficiency_level})";
            })->implode(', ');

            $this->section->addText(
                $languages,
                ['size' => 11],
                ['spaceAfter' => 200]
            );
        }
    }

    private function addProjects()
    {
        if ($this->cv->projects->count() > 0) {
            $this->addSectionTitle('Projects');

            foreach ($this->cv->projects as $project) {
                $this->section->addText(
                    $project->project_name,
                    ['bold' => true, 'size' => 12],
                    ['spaceAfter' => 100]
                );

                if ($project->role) {
                    $this->section->addText(
                        "Role: {$project->role}",
                        ['italic' => true, 'size' => 11],
                        ['spaceAfter' => 50]
                    );
                }

                $this->section->addText(
                    $project->description,
                    ['size' => 11],
                    ['spaceAfter' => 100]
                );

                if ($project->technologies_used) {
                    $this->section->addText(
                        "Technologies: " . implode(', ', $project->technologies_used),
                        ['size' => 10, 'color' => '666666'],
                        ['spaceAfter' => 200]
                    );
                }
            }
        }
    }

    private function addSectionTitle($title)
    {
        $this->section->addText(
            strtoupper($title),
            ['bold' => true, 'size' => 14, 'color' => '000000'],
            ['spaceBefore' => 200, 'spaceAfter' => 200]
        );

        $this->section->addLine([
            'weight' => 2,
            'width' => 450,
            'height' => 0,
            'color' => '000000'
        ]);

        $this->section->addTextBreak(1);
    }

    private function getCategoryName($category)
    {
        return match($category) {
            'technical' => 'Technical Skills',
            'soft' => 'Soft Skills',
            'language' => 'Programming Languages',
            default => 'Other Skills'
        };
    }

    public function download()
    {
        $filename = \Illuminate\Support\Str::slug($this->cv->personalInfo->full_name) . '-resumes.docx';

        $objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($this->phpWord, 'Word2007');

        header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $objWriter->save('php://output');
    }
}

<?php

namespace App\Exports;

use App\Models\JobVacancy;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ApplicationsExport implements FromCollection, WithHeadings
{
    protected $job;

    public function __construct(JobVacancy $job)
    {
        $this->job = $job;
    }

    public function collection()
    {
        return $this->job
            ->applications()
            ->with('user')
            ->get()
            ->map(function ($app) {
                return [
                    'Nama Pelamar' => $app->user->name,
                    'Status'       => $app->status,
                    'File CV'      => asset('storage/'.$app->cv),
                    'Tanggal'      => $app->created_at->format('Y-m-d'),
                ];
            });
    }

    public function headings(): array
    {
        return ['Nama Pelamar', 'Status', 'File CV', 'Tanggal'];
    }
}
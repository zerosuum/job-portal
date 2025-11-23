<?php

namespace App\Imports;

use App\Models\JobVacancy as Job;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class JobsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Job([
            'title'       => $row['title'],
            'description' => $row['description'],
            'location'    => $row['location'],
            'company'     => $row['company'],
            'salary'      => (int) $row['salary'],
        ]);
    }
}
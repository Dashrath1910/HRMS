<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;


class EmployeesExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $filters;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = User::where('role', 'employee');

        if (!empty($this->filters['department'])) {
            $query->where('department', $this->filters['department']);
        }

        if ($this->filters['status'] !== null && $this->filters['status'] !== '') {
            $query->where('status', $this->filters['status']);
        }

        if (!empty($this->filters['ids'])) {
            $query->whereIn('id', $this->filters['ids']);
        }

        return $query->get()->map(function ($e) {
            return [
                $e->id,
                $e->firstname . ' ' . $e->lastname,
                $e->email,
                $e->mobile_number,
                $e->department,
                $e->joining_date?->format('d M Y'),
                $e->status ? 'Active' : 'Inactive',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Emp ID',
            'Name',
            'Email',
            'Phone',
            'Department',
            'Joining Date',
            'Status'
        ];
    }
}

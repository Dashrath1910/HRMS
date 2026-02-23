<?php

namespace App\Imports;

use App\Models\Attendance;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AttendanceImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $userId  = $row['userid'] ?? null;          // CSV UserID → DB user_id
        $dateRaw = $row['attendancedate'] ?? null;  // CSV Date
        $firstIn = $row['firstin'] ?? null;         // CSV FirstIn → clock_in
        $lastOut = $row['lastout'] ?? null;         // CSV LastOut → clock_out
        $holiday = trim($row['holiday'] ?? '');

        if (!$userId || !$dateRaw) {
            return null;
        }

        $date = Carbon::parse($dateRaw);

        // Skip Sunday
        if ($date->isSunday()) {
            return null;
        }

        // Holiday → Absent
        if ($holiday === 'H') {
            return new Attendance([
                'user_id'     => $userId,
                'date'        => $date->format('Y-m-d'),
                'shift'       => '9:30-7:00',
                'clock_in'    => null,
                'clock_out'   => null,
                'status'      => 'Absent',
                'total_hours' => 0,
            ]);
        }

        // If FirstIn or LastOut missing → Absent
        if (!$firstIn || !$lastOut) {
            return new Attendance([
                'user_id'     => $userId,
                'date'        => $date->format('Y-m-d'),
                'shift'       => '9:30-7:00',
                'clock_in'    => null,
                'clock_out'   => null,
                'status'      => 'Absent',
                'total_hours' => 0,
            ]);
        }

        $clockIn  = Carbon::parse($firstIn);
        $clockOut = Carbon::parse($lastOut);

        $totalMinutes = $clockIn->diffInMinutes($clockOut);

        // Status Logic
        if ($totalMinutes >= 540) {
            $status = 'Present';
        } elseif ($totalMinutes >= 240) {
            $status = 'Second Half Leave';
        } else {
            $status = 'Absent';
        }

        return new Attendance([
            'user_id'     => $userId,                        // ← direct mapping
            'date'        => $date->format('Y-m-d'),
            'shift'       => '9:30-7:00',
            'clock_in'    => $clockIn->format('H:i:s'),      // ← FirstIn
            'clock_out'   => $clockOut->format('H:i:s'),     // ← LastOut
            'status'      => $status,
            'total_hours' => $totalMinutes,
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\AttendanceImport;

class AttendanceController extends Controller
{
    /* ================= PAGE ================= */
    public function index()
    {
        $employees = User::where('role', 'employee')->get();
        return view('admin.attendance', compact('employees'));
    }

    /* ================= DATATABLE ================= */
    public function datatable(Request $request)
    {
        $query = Attendance::with('user');

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        if ($request->department) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('department', $request->department);
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $data = $query->orderBy('date', 'desc')->get();

        $formatted = $data->map(function ($a) {

            $clockIn  = Carbon::parse($a->clock_in);
            $clockOut = Carbon::parse($a->clock_out);

            $totalMinutes = $clockIn->diffInMinutes($clockOut);
            $hours = floor($totalMinutes / 60);
            $minutes = $totalMinutes % 60;

            $production = $hours . ' Hr ' . $minutes . ' Min';

            $badgeColor = $totalMinutes >= 540 ? 'success' :
                         ($totalMinutes >= 240 ? 'warning' : 'danger');

            $statusColor = match ($a->status) {
                'Present' => 'success',
                'Absent' => 'danger',
                'First Half Leave' => 'info',
                'Second Half Leave' => 'primary',
                default => 'secondary',
            };

            return [
                'date' => $a->date,
                'employee' => $a->user->firstname . ' ' . $a->user->lastname,
                'status' => '<span class="badge bg-' . $statusColor . '">' . $a->status . '</span>',
                'clock_in' => $clockIn->format('h:i A'),
                'clock_out' => $clockOut->format('h:i A'),
                'production_hours' =>
                    '<span class="badge bg-' . $badgeColor . '">
                        <i class="fa fa-clock me-1"></i> ' . $production . '
                     </span>',
                'action' =>
                    '<button class="btn btn-sm btn-outline-warning editBtn"
                        data-id="' . $a->id . '"
                        data-clock_in="' . $a->clock_in . '"
                        data-clock_out="' . $a->clock_out . '">
                        <i class="fa fa-pen"></i>
                     </button>

                     <button class="btn btn-sm btn-outline-danger deleteBtn"
                        data-id="' . $a->id . '">
                        <i class="fa fa-trash"></i>
                     </button>'
            ];
        });

        return response()->json(['data' => $formatted]);
    }

    /* ================= ADD ATTENDANCE ================= */
    public function store(Request $request)
    {
        $request->validate([
            'user_id'   => 'required',
            'date'      => 'required|date',
            'clock_in'  => 'required',
            'clock_out' => 'required|after:clock_in',
        ]);

        $clockIn  = Carbon::parse($request->clock_in);
        $clockOut = Carbon::parse($request->clock_out);

        $totalMinutes = $clockIn->diffInMinutes($clockOut);

        $date = Carbon::parse($request->date);
        $isSaturday = $date->isSaturday();

        $graceLimit = Carbon::parse('10:00');

        /* ================= SATURDAY ================= */
        if ($isSaturday) {

            if ($totalMinutes >= 240) {
                $status = 'Present';
            } else {
                $status = 'Absent';
            }

        } else {

            /* ================= WEEKDAY ================= */

            if ($totalMinutes < 240) {
                $status = 'Absent';
            }
            elseif ($clockIn->gt($graceLimit)) {
                $status = 'First Half Leave';
            }
            elseif ($totalMinutes >= 540) {
                $status = 'Present';
            }
            else {
                if ($clockIn->lte(Carbon::parse('12:00'))) {
                    $status = 'Second Half Leave';
                } else {
                    $status = 'First Half Leave';
                }
            }
        }

        $exists = Attendance::where('user_id', $request->user_id)
            ->where('date', $request->date)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Attendance already exists for this employee on this date.');
        }

        Attendance::create([
            'user_id'     => $request->user_id,
            'date'        => $request->date,
            'shift'       => '9:30-7:00',
            'clock_in'    => $clockIn->format('H:i:s'),
            'clock_out'   => $clockOut->format('H:i:s'),
            'status'      => $status,
            'total_hours' => $totalMinutes,
        ]);

        return back()->with('success', 'Attendance added successfully');
    }

    /* ================= UPDATE ================= */
    public function update(Request $request, $id)
    {
        $attendance = Attendance::findOrFail($id);

        $request->validate([
            'clock_in'  => 'required',
            'clock_out' => 'required|after:clock_in',
        ]);

        $clockIn  = Carbon::parse($request->clock_in);
        $clockOut = Carbon::parse($request->clock_out);

        $totalMinutes = $clockIn->diffInMinutes($clockOut);

        $date = Carbon::parse($attendance->date);
        $isSaturday = $date->isSaturday();

        $graceLimit = Carbon::parse('10:00');

        /* ================= SATURDAY ================= */
        if ($isSaturday) {

            if ($totalMinutes >= 240) {
                $status = 'Present';
            } else {
                $status = 'Absent';
            }

        } else {

            /* ================= WEEKDAY ================= */

            if ($totalMinutes < 240) {
                $status = 'Absent';
            }
            elseif ($clockIn->gt($graceLimit)) {
                $status = 'First Half Leave';
            }
            elseif ($totalMinutes >= 540) {
                $status = 'Present';
            }
            else {
                if ($clockIn->lte(Carbon::parse('12:00'))) {
                    $status = 'Second Half Leave';
                } else {
                    $status = 'First Half Leave';
                }
            }
        }

        $attendance->update([
            'clock_in'    => $clockIn->format('H:i:s'),
            'clock_out'   => $clockOut->format('H:i:s'),
            'status'      => $status,
            'total_hours' => $totalMinutes,
        ]);

        return response()->json(['success' => true]);
    }



    /* ================= DELETE ================= */
    public function destroy($id)
    {
        $attendance = Attendance::findOrFail($id);
        $attendance->delete();

        return response()->json(['success' => true]);
    }



    /* ================= MONTH  ================= */
    public function monthlySummary(Request $request)
{
    $month = $request->month ?? date('m');
    $year  = $request->year ?? date('Y');

    $summary = Attendance::selectRaw('
            user_id,
            SUM(CASE WHEN status = "Present" THEN 1 ELSE 0 END) as present_days,
            SUM(CASE WHEN status = "Absent" THEN 1 ELSE 0 END) as absent_days,
            SUM(CASE WHEN status = "First Half Leave" THEN 1 ELSE 0 END) as first_half,
            SUM(CASE WHEN status = "Second Half Leave" THEN 1 ELSE 0 END) as second_half,
            SUM(total_hours) as total_minutes
        ')
        ->whereMonth('date', $month)
        ->whereYear('date', $year)
        ->groupBy('user_id')
        ->with('user')
        ->get();

    $data = $summary->map(function ($row) {

        $workingDays = $row->present_days + 
                       $row->absent_days + 
                       $row->first_half + 
                       $row->second_half;

        $attendancePercent = $workingDays > 0
            ? round(($row->present_days / $workingDays) * 100, 2)
            : 0;

        return [
            'employee' => $row->user->firstname . ' ' . $row->user->lastname,
            'present'  => $row->present_days,
            'absent'   => $row->absent_days,
            'first_half' => $row->first_half,
            'second_half' => $row->second_half,
            'total_hours' => round($row->total_minutes / 60, 2),
            'attendance_percent' => $attendancePercent . '%'
        ];
    });

    return response()->json($data);
}
public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:csv,xlsx,xls'
    ]);

    Excel::import(new AttendanceImport, $request->file('file'));

    return back()->with('success', 'Attendance imported successfully!');
}
}

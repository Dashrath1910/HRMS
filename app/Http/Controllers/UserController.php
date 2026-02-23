<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Exports\EmployeesExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;


class UserController extends Controller
{


    /* ================= LIST PAGE ================= */
    public function emp_list()
    {
        $employees = User::where('role', 'employee')->get();

        return view('user.emply_list', compact('employees'));
    }

    public function getEmployee(Request $request)
    {
        $employees = User::query()->where('role', 'employee');


        if ($request->department) {
            $employees->where('department', $request->department);
        }

        if ($request->status !== null && $request->status !== '') {
            $employees->where('status', $request->status);
        }

        if ($request->sort_by == 'asc') {
            $employees->orderBy('joining_date', 'asc');
        } else {
            $employees->orderBy('joining_date', 'desc');
        }

        return DataTables::of($employees)

            ->addColumn('photo', function ($e) {
                if ($e->profile_photo) {
                    return '<img src="' . asset('storage/' . $e->profile_photo) . '" 
                width="40" height="40" 
                style="border-radius:50%;">';
                } else {
                    return '<img src="' . asset('images/default-avatar.png') . '" 
                width="40" height="40" 
                style="border-radius:50%;">';
                }
            })

            ->addColumn('name', function ($e) {
                return $e->firstname . ' ' . $e->lastname;
            })

            ->editColumn('joining_date', function ($e) {
                return $e->joining_date
                    ? $e->joining_date->format('d M Y')
                    : '-';
            })

            // ✅ FIXED STATUS DISPLAY
            ->editColumn('status', function ($e) {
                return $e->status == 1
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>';
            })

            ->addColumn('action', function ($e) {
                return '
            <button class="btn btn-sm btn-outline-primary editEmployeeBtn"
                data-id="' . $e->id . '"
                data-firstname="' . $e->firstname . '"
                data-lastname="' . $e->lastname . '"
                data-email="' . $e->email . '"
                data-phone="' . $e->mobile_number . '"
                data-department="' . $e->department . '"
                data-designation="' . $e->designation . '"
                data-status="' . $e->status . '"
                data-joining_raw="' . ($e->joining_date ? $e->joining_date->format('Y-m-d') : '') . '"
            >
                <i class="fa-sharp fa-solid fa-user-pen"></i>
            </button>

            <button class="btn btn-sm btn-outline-danger deletebtn"
                data-id="' . $e->id . '"
            >
               <i class="fa-solid fa-trash"></i>
            </button>
        ';
            })

            ->rawColumns(['status', 'action', 'production_hours'])
            ->filter(function ($query) use ($request) {

                // Department filter
                if ($request->department) {
                    $query->where('department', $request->department);
                }

                // Status filter
                if ($request->status !== null && $request->status !== '') {
                    $query->where('status', $request->status);
                }

                // Global search fix
                if ($request->has('search') && $request->search['value'] != '') {

                    $search = $request->search['value'];

                    $query->where(function ($q) use ($search) {
                        $q->where('firstname', 'like', "%{$search}%")
                            ->orWhere('lastname', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('mobile_number', 'like', "%{$search}%")
                            ->orWhere('designation', 'like', "%{$search}%");
                    });
                }
            })

            ->make(true);
    }

    /* =============EXPORT EXCEL ================ */
    public function exportExcel(Request $request)
    {
        $filters = [
            'department' => $request->department,
            'status'     => $request->status,
            'ids'        => $request->ids ? explode(',', $request->ids) : null,
        ];

        return Excel::download(
            new EmployeesExport($filters),
            'Employees_Report.xlsx'
        );
    }

    /* =============EXPORT PDF ============ */
    public function exportPDF(Request $request)
    {
        $query = User::where('role', 'employee');

        if ($request->department) {
            $query->where('department', $request->department);
        }

        if ($request->status !== null && $request->status !== '') {
            $query->where('status', $request->status);
        }

        if ($request->ids) {
            $ids = explode(',', $request->ids);
            $query->whereIn('id', $ids);
        }

        $employees = $query->get();

        $pdf = Pdf::loadView('user.employee_pdf', compact('employees'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Employees_Report.pdf');
    }







    /* ================= CREATE ================= */
    public function emp_save(Request $request)
    {
        $request->validate([
            'first_name'      => 'required|string|max:255',
            'last_name'       => 'required|string|max:255',
            'username'        => 'required|unique:users',
            'email'           => 'required|email|unique:users',
            'password'        => 'required|min:8',
            'phone_number'    => 'required|digits:10',
            'adhar_card'      => 'required|digits:12',
            'monthly_salary'  => 'required',
            'joining_date'    => 'required|date',
            'profile_picture'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $joining = Carbon::parse($request->joining_date);

        $photoPath = null;

        if ($request->hasFile('profile_picture')) {
            $photoPath = $request->file('profile_picture')
                ->store('employees', 'public');
        }



        User::create([
            'firstname'          => $request->first_name,
            'lastname'           => $request->last_name,
            'username'           => $request->username,
            'email'              => $request->email,
            'password'           => bcrypt($request->password),
            'mobile_number'      => $request->phone_number,
            'adhar_card'         => $request->adhar_card,
            'monthly_salary'     => $request->monthly_salary,
            'department'         => $request->department,
            'designation'        => $request->designation,
            'state'              => $request->state,
            'city'               => $request->city,
            'address'            => $request->address,
            'joining_date'       => $joining,
            'probation_end_date' => $joining->copy()->addMonths(3),
            'role'               => 'employee',
            'status'             => 1,
            'profile_photo'      => $photoPath
        ]);

        return redirect()->route('employees.list')
            ->with('success', 'Employee Added Successfully');
    }




    /* ================= UPDATE ================= */
    public function update(Request $request, $id)
    {
        $request->validate([
            'first_name'    => 'required|string|max:255',
            'last_name'     => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email,' . $id,
            'mobile_number' => 'required|digits:10',
            'joining_date'  => 'required|date',
            'status'        => 'required|in:0,1',
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $employee = User::findOrFail($id);

        $joining = Carbon::parse($request->joining_date);

        // 🔥 If new image uploaded
        if ($request->hasFile('profile_picture')) {

            if (
                $employee->profile_photo &&
                Storage::disk('public')->exists($employee->profile_photo)
            ) {

                Storage::disk('public')->delete($employee->profile_photo);
            }

            $photoPath = $request->file('profile_picture')
                ->store('employees', 'public');

            $employee->profile_photo = $photoPath;
        }

        $joining = Carbon::parse($request->joining_date);

        User::where('id', $id)->update([
            'firstname'          => $request->first_name,
            'lastname'           => $request->last_name,
            'email'              => $request->email,
            'mobile_number'      => $request->mobile_number,
            'department'         => $request->department,
            'designation'        => $request->designation,
            'joining_date'       => $joining,
            'status'             => $request->status,
            'probation_end_date' => $joining->copy()->addMonths(3),
        ]);

        return response()->json(['success' => true]);




        $employee = User::findOrFail($id);

        $employee->firstname     = $request->first_name;
        $employee->lastname      = $request->last_name;
        $employee->email         = $request->email;
        $employee->mobile_number = $request->mobile_number;
        $employee->department    = $request->department;
        $employee->designation   = $request->designation;
        $joining = Carbon::parse($request->joining_date);
        $employee->status        = $request->status;

        // 🔥 IMPORTANT:
        // Only update probation if joining date actually changed
        if ($employee->isDirty('joining_date')) {
            $employee->probation_end_date =
                Carbon::parse($request->joining_date)->copy()->addMonths(3);
        }

        $employee->save();

        return response()->json(['success' => true]);
    }



    /* ================= DELETE ================= */
    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return response()->json(['success' => true]);

        if (
            $employee->profile_photo &&
            Storage::disk('public')->exists($employee->profile_photo)
        ) {

            Storage::disk('public')->delete($employee->profile_photo);
        }

        $employee->delete();

        return response()->json(['success' => true]);
    }
}

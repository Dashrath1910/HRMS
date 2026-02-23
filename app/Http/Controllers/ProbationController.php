<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ProbationController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'employee');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('firstname', 'like', '%' . $request->search . '%')
                    ->orWhere('lastname', 'like', '%' . $request->search . '%');
            });
        }

        $employees = $query->orderBy('id', 'desc')->get();

        return view('probation.index', compact('employees'));
    }


    public function extend(Request $request, $id)
{
    $request->validate([
        'months' => 'required|integer|min:1|max:3'
    ]);

    $employee = User::findOrFail($id);

    // 🔥 FORCE INTEGER
    $months = (int) $request->months;

    $currentEnd = $employee->probation_end_date
        ? Carbon::parse($employee->probation_end_date)
        : Carbon::parse($employee->joining_date)->addMonths(3);

    $employee->probation_end_date = $currentEnd->addMonths($months);

    $employee->save();

    return response()->json([
        'success' => true,
        'new_end_date' => $employee->probation_end_date
    ]);
}

public function clear($id)
{
    $employee = User::findOrFail($id);

    $employee->probation_end_date = now(); // mark as completed
    $employee->save();

    return response()->json(['success' => true]);
}











    // ✅ AJAX modal data
    public function show($id)
    {
        $employee = User::select(
            'id',
            'firstname',
            'lastname',
            'email',
            'mobile_number',
            'designation',
            'department',
            'joining_date',
            'probation_end_date',
            'status',
            'profile_photo'
        )->findOrFail($id);

         $employee->profile_photo_url = $employee->profile_photo
        ? asset('storage/' . $employee->profile_photo)
        : asset('assets/img/default-avatar.png');


        return response()->json($employee);
    }
}

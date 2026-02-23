<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProbationController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AttendanceController;


/*
|--------------------------------------------------------------------------
| LOGIN / LOGOUT
|--------------------------------------------------------------------------
Chnage password routes are defined in the admin group since only admins can change passwords
*/


Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login')
    ->middleware('guest');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.submit');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');


/*
|--------------------------------------------------------------------------
| ROOT REDIRECT (SECURE)
|--------------------------------------------------------------------------
*/


Route::get('/', function () {

    if (!Auth::check()) {
        return redirect()->route('login');
    }

    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.index');
    }

    return redirect()->route('holidays.index');
});





/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (ADMIN ONLY)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/dashboard', [AdminController::class, 'index'])
        ->name('admin.index');

     Route::get('/change-password', function () {
        return view('auth.change-password');
    })->name('password.form');

    Route::post('/change-password', [App\Http\Controllers\Auth\LoginController::class, 'changePassword'])
        ->name('password.update');

    

  

    


});




Route::get('/employees/export/excel', [UserController::class, 'exportExcel'])
    ->name('employees.export.excel');

Route::get('/employees/export/pdf', [UserController::class, 'exportPDF'])
    ->name('employees.export.pdf');


/*
|--------------------------------------------------------------------------
| EMPLOYEE + GENERAL AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | EMPLOYEES
    |--------------------------------------------------------------------------
    */

    Route::get('/employees', [UserController::class, 'emp_list'])
        ->name('employees.list');

    Route::get('/employees/datatable', [UserController::class, 'getEmployee']);

    Route::post('/employee/store', [UserController::class, 'emp_save'])
        ->name('employee.store');

    Route::put('/employee/{id}', [UserController::class, 'update'])
        ->name('employee.update');

    Route::delete('/employee/{id}', [UserController::class, 'destroy'])
        ->name('employee.delete');


    /*
    |--------------------------------------------------------------------------
    | PROBATION
    |--------------------------------------------------------------------------
    */

    Route::get('/probation-management', [ProbationController::class, 'index'])
        ->name('probation.index');

    Route::get('/employee/{id}/view', [ProbationController::class, 'show'])
        ->name('probation.view');

    Route::post('/probation/extend/{id}', [ProbationController::class, 'extend'])
        ->name('probation.extend');

    Route::post('/probation/clear/{id}', [ProbationController::class, 'clear']);

    Route::get('/api/probation', [ProbationController::class, 'api']);


    /*
    |--------------------------------------------------------------------------
    | HOLIDAYS
    |--------------------------------------------------------------------------
    */

    Route::get('/holidays', [HolidayController::class, 'index'])
        ->name('holidays.index');

    Route::post('/holidays/store', [HolidayController::class, 'store'])
        ->name('holidays.store');

    Route::put('/holidays/{id}', [HolidayController::class, 'update'])
        ->name('holidays.update');

    Route::get('/holidays/{id}/edit', [HolidayController::class, 'edit'])
        ->name('holidays.edit');

    Route::delete('/holidays/{id}', [HolidayController::class, 'destroy'])
        ->name('holidays.delete');

});


Route::prefix('attendance')->group(function(){

    Route::get('/', [AttendanceController::class,'index'])
        ->name('admin.attendance');

    Route::get('/datatable', [AttendanceController::class,'datatable'])
        ->name('attendance.datatable');

    Route::post('/store', [AttendanceController::class,'store']);
    Route::put('/update/{id}', [AttendanceController::class,'update']);
   Route::post('/attendance/delete/{id}', [AttendanceController::class, 'destroy'])
    ->name('attendance.delete');
    Route::get('/export/excel', [AttendanceController::class,'exportExcel']);
    Route::get('/export/pdf', [AttendanceController::class,'exportPDF']);
});
    Route::get('/attendance/monthly-summary', [AttendanceController::class, 'monthlySummary'])
    ->name('attendance.monthly.summary'); 
    Route::post('/attendance/import', 
    [AttendanceController::class, 'import']
)->name('attendance.import');
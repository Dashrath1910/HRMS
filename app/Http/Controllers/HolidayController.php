<?php
namespace App\Http\Controllers;

use App\Models\Holiday;
use Illuminate\Http\Request;

class HolidayController extends Controller
{
public function index()
{
    $holidays = Holiday::all();
    return view('holidays.index', compact('holidays'));
}

public function store(Request $request)
{
    Holiday::create($request->all());
    return redirect()->back();
}

public function edit($id)
{
    return Holiday::findOrFail($id);
}

public function update(Request $request, $id)
{
    Holiday::findOrFail($id)->update($request->all());
    return response()->json(['success' => true]);
}

public function destroy($id)
{
    Holiday::findOrFail($id)->delete();
    return redirect()->back();
}
}


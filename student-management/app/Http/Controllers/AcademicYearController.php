<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    public function index()
    {
        $academicYears = AcademicYear::latest()->paginate(10);
        
        return view('academic-years.index', compact('academicYears'));
    }

    public function create()
    {
        return view('academic-years.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        AcademicYear::create($request->all());

        return redirect()->route('academic-years.index')->with('success', 'Academic year created successfully');
    }

    public function edit(AcademicYear $academicYear)
    {
        return view('academic-years.edit', compact('academicYear'));
    }

    public function update(Request $request, AcademicYear $academicYear)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $academicYear->update($request->all());

        return redirect()->route('academic-years.index')->with('success', 'Academic year updated successfully');
    }

    public function destroy(AcademicYear $academicYear)
    {
        $academicYear->delete();
        
        return redirect()->route('academic-years.index')->with('success', 'Academic year deleted successfully');
    }

    public function setActive(AcademicYear $academicYear)
    {
        AcademicYear::where('is_active', true)->update(['is_active' => false]);
        $academicYear->is_active = true;
        $academicYear->save();
        
        return redirect()->route('academic-years.index')->with('success', 'Academic year set as active');
    }
}
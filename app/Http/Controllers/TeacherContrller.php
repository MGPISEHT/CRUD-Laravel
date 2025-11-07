<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherContrller extends Controller
{
    //
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $teacher = Teacher::orderBy('id', 'desc')->paginate(20);

        return view('teacher.index', compact('teacher'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('teacher.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $dataTeacherSave = $request->only('name', 'gender', 'subject', 'phone');
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $originalName = $file->getClientOriginalName();
            $filename = time().'_'.$originalName;
            $file->move(public_path('images/teacher'), $filename);
            $dataTeacherSave['image'] = $filename;
        }
        Teacher::create($dataTeacherSave);

        return redirect()->route('teacher.index')
            ->with('success', 'Teacher created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Teacher $teacher)
    {
        //
        return view('teacher.show', compact('teacher'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        //
        return view('teacher.edit', compact('teacher'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Teacher $teacher)
    {
        //
        $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $dataTeacherUpdate = $request->only('name', 'gender', 'subject', 'phone');

        if ($request->hasFile('image')) {
            // 1. Delete old image if it exists
            if ($teacher->image && file_exists(public_path('images/teacher/' . $teacher->image))) {
                unlink(public_path('images/teacher/' . $teacher->image));
            }

            // 2. Upload new image
            $file = $request->file('image');
            $originalName = $file->getClientOriginalName();
            $filename = time().'_'.$originalName;
            $file->move(public_path('images/teacher'), $filename);
            $dataTeacherUpdate['image'] = $filename;
        }

        $teacher->update($dataTeacherUpdate);

        return redirect()->route('teacher.index')->with('success', 'Teacher updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        // Delete the image file if it exists
        if ($teacher->image && file_exists(public_path('images/teacher/' . $teacher->image))) {
            unlink(public_path('images/teacher/' . $teacher->image));
        }

        $teacher->delete();

        return redirect()->route('teacher.index')->with('success', 'Teacher deleted successfully.');
    }
}

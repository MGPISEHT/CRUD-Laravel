<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    //
    /**
     * READ (All): បង្ហាញសិស្សទាំងអស់
     */
    public function index()
    {
        // 1. ទាញយកសិស្សទាំងអស់ពី Model 'Student'
        $student = Student::orderBy('id', 'desc')->paginate(10); // paginate(10) = បង្ហាញ 10 នាក់ក្នុងមួយទំព័រ

        // 2. បញ្ជូនទិន្នន័យ $student ទៅកាន់ view 'student.index'
        return view('student.index', compact('student'));
    }

    /**
     * CREATE (Form): បង្ហាញ Form សម្រាប់បង្កើតសិស្សថ្មី
     */
    public function create()
    {
        // គ្រាន់តែបើកទំព័រ (view) ដែលមាន Form បញ្ចូលទិន្នន័យ
        return view('student.create');
    }

    /**
     * CREATE (Action): រក្សាទុកសិស្សថ្មីទៅក្នុង Database
     */
    public function store(Request $request)
    {
        // 1. ធ្វើការពិនិត្យទិន្នន័យ (Validation)
        $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

            

        $dataStudentSave = $request->only('name', 'gender', 'phone');
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $originalName = $file->getClientOriginalName();
            $filename = time().'_'.$originalName;
            $file->move(public_path('images/student'), $filename);
            $dataStudentSave['image'] = $filename; 
        }
        Student::create($dataStudentSave);

        return redirect()->route('student.index')->with('success', 'Student created successfully.');

    }

    /**
     * READ (One): បង្ហាញព័ត៌មានលម្អិតរបស់សិស្សម្នាក់
     */
    public function show(Student $student)
    {
        // Laravel ប្រើ "Route Model Binding"
        // វាស្វែងរក Student ដោយស្វ័យប្រវត្តិ តាមរយៈ ID នៅក្នុង URL
        // យើងមិនចាំបាច់សរសេរ Student::find($id) ទេ

        // បញ្ជូន $student ដែលរកឃើញ ទៅកាន់ view 'student.show'
        return view('student.show', compact('student'));
    }

    /**
     * UPDATE (Form): បង្ហាញ Form សម្រាប់កែសម្រួល (Edit)
     */
    public function edit(Student $student)
    {
        // ដូចគ្នានឹង 'show' ដែរ Laravel រក $student ឲ្យយើង

        // បញ្ជូន $student នោះទៅកាន់ view 'student.edit'
        // (View នេះនឹងប្រើ $student ដើម្បីបង្ហាញទិន្នន័យចាស់នៅក្នុង Form)
        return view('student.edit', compact('student'));
    }

    /**
     * UPDATE (Action): ធ្វើបច្ចុប្បន្នភាពទិន្នន័យក្នុង Database
     */
    public function update(Request $request, Student $student)
    {
        // 1. ធ្វើការពិនិត្យទិន្នន័យ (Validation)
        $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $dataStudentUpdate = $request->only('name', 'gender', 'phone');

        if ($request->hasFile('image')) {
            // 1. Delete old image if it exists
            if ($student->image && file_exists(public_path('images/student/'.$student->image))) {
                unlink(public_path('images/student/'.$student->image));
            }

            // 2. Upload new image
            $file = $request->file('image');
            $originalName = $file->getClientOriginalName();
            $filename = time().'_'.$originalName;
            $file->move(public_path('images/student'), $filename);
            $dataStudentUpdate['image'] = $filename;
        }

        $student->update($dataStudentUpdate);

        // 3. បញ្ជូន User ត្រឡប់ទៅទំព័រ index វិញ ជាមួយសារ 'success'
        return redirect()->route('student.index')
            ->with('success', 'Student updated successfully.');
    }

    /**
     * DELETE (Action): លុបទិន្នន័យចេញពី Database
     */
    public function destroy(Student $student)
    {
        // 1. Delete the image file if it exists
        if ($student->image && file_exists(public_path('images/student/'.$student->image))) {
            unlink(public_path('images/student/'.$student->image));
        }

        // 2. ហៅ function delete() ដើម្បីលុប
        $student->delete();

        // 3. បញ្ជូន User ត្រឡប់ទៅទំព័រ index វិញ ជាមួយសារ 'success'
        return redirect()->route('student.index')
            ->with('success', 'Student deleted successfully.');
    }
}

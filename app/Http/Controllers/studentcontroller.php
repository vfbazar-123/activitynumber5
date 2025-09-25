<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Show a blank student view
    public function studentList()
    {
        return view('student');
    }

    // Show one student info
    public function studentInfo()
    {
        return view('student', [
            'id' => '001',
            'name' => 'Richard Nonato',
            'courseyear' => 'BSIT3B'
        ]);
    }

    // Pass an array using associative array
    public function studentArray()
    {
        $data = [
            'studentlist' => [
                ['id' => '001', 'name' => 'Richard Nonato', 'courseyear' => 'BSIT3B'],
                ['id' => '002', 'name' => 'Kristine Aborde', 'courseyear' => 'BSIT3B'],
                ['id' => '003', 'name' => 'Albert Bendol', 'courseyear' => 'BSIT3B'],
                ['id' => '004', 'name' => 'Aljon Malgalijo', 'courseyear' => 'BSIT3B'],
                ['id' => '005', 'name' => 'Angelica Mae Lizardo', 'courseyear' => 'BSIT3B'],
            ]
        ];
        return view('student', $data);
    }

    // Pass an array using with()
    public function studWith()
    {
        $student = [
            ['id' => '001', 'name' => 'Richard Nonato', 'courseyear' => 'BSIT3B'],
            ['id' => '002', 'name' => 'Kristine Aborde', 'courseyear' => 'BSIT3B'],
            ['id' => '003', 'name' => 'Albert Bendol', 'courseyear' => 'BSIT3B'],
            ['id' => '004', 'name' => 'Aljon Malgalijo', 'courseyear' => 'BSIT3B'],
            ['id' => '005', 'name' => 'Angelica Mae Lizardo', 'courseyear' => 'BSIT3B'],
            ['id' => '006', 'name' => 'Selina Magayon', 'courseyear' => 'BSIT3B'],
        ];
        return view('student')->with('studentlist', $student);
    }

    // Pass an array using compact()
    public function studCompact()
    {
        $studentlist = [
            ['id' => '001', 'name' => 'Richard Nonato', 'courseyear' => 'BSIT3B'],
            ['id' => '002', 'name' => 'Kristine Aborde', 'courseyear' => 'BSIT3B'],
            ['id' => '003', 'name' => 'Albert Bendol', 'courseyear' => 'BSIT3B'],
            ['id' => '004', 'name' => 'Aljon Malgalijo', 'courseyear' => 'BSIT3B'],
            ['id' => '005', 'name' => 'Angelica Mae Lizardo', 'courseyear' => 'BSIT3B'],
            ['id' => '006', 'name' => 'Selina Magayon', 'courseyear' => 'BSIT3B'],
            ['id' => '007', 'name' => 'Nerissa Hipe', 'courseyear' => 'BSIT3B'],
        ];
        return view('student', compact('studentlist'));
    }

    // Get all students from session
   public function studmasterlist(Request $request){
$studentlist = $request->session()->get('students',[]);
$search = $request->input('search');
if (!empty($search)) {
$filtered = [];
foreach ($studentlist as $student) {
if (strpos(strtolower($student['name']), strtolower($search)) !== false) {
$filtered[] = $student;
}
}
$studentlist = $filtered;
}

return view('student', compact('studentlist'));

}
    // Add new student to session
    public function addStudent(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'name' => 'required',
            'courseyear' => 'required'
        ]);

        $studentlist = $request->session()->get('students', []);

        $studentlist[] = [
            'id' => $request->id,
            'name' => $request->name,
            'courseyear' => $request->courseyear,
        ];

        $request->session()->put('students', $studentlist);

        return redirect()->route('student.list')->with('success', 'Student added successfully.');
    }

    // Show edit form for a student
    public function editStudent(Request $request, $index)
    {
        $studentlist = $request->session()->get('students', []);
        if (!isset($studentlist[$index])) {
            return redirect()->route('student.list')->with('error', 'Student not found.');
        }

        $student = $studentlist[$index];
        return view('student_edit', compact('student', 'index'));
    }

    // Update student info
    public function updateStudent(Request $request, $index)
    {
        $request->validate([
            'id' => 'required',
            'name' => 'required',
            'courseyear' => 'required',
        ]);

        $studentlist = $request->session()->get('students', []);

        if (isset($studentlist[$index])) {
            $studentlist[$index] = [
                'id' => $request->id,
                'name' => $request->name,
                'courseyear' => $request->courseyear,
            ];
            $request->session()->put('students', $studentlist);
        }

        return redirect()->route('student.list')->with('success', 'Student updated successfully.');
    }

    // Delete student
    public function deleteStudent(Request $request, $index)
    {
        $studentlist = $request->session()->get('students', []);
        if (isset($studentlist[$index])) {
            unset($studentlist[$index]);
            // Reindex array to prevent holes
            $studentlist = array_values($studentlist);
            $request->session()->put('students', $studentlist);
        }

        return redirect()->route('student.list')->with('success', 'Student deleted successfully.');
    }
}


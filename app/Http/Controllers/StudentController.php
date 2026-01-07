<?php

namespace App\Http\Controllers;

use App\Models\student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    function home()
    {
        return view('home');
    }

    function add()
    {
        $msg = "";

        if (request()->isMethod("POST")) {
            try {
                $student = new Student();

                $student->name = request('name');
                $student->dob = request('dob');
                $student->gender = request('gender');
                $student->class = request('class');
                $student->pname = request('pname');
                $student->mobile = request('mobile');
                $student->email = request('email');
                $student->address = request('address');
                $student->pschool = request('pschool');
                $student->admission_date = request('admission_date');

                $student->save();

                $msg = "Student Added Successfully";
            } catch (\Exception $e) {
                $msg = $e->getMessage();
            }
        }

        return view('student_add', compact('msg'));
    }

    function display()
    {
        $students = Student::all();
        return view('student_display', compact('students'));
    }

    public function edit($id)
    {
        $stud = Student::find($id);
        $msg = "";

        if (!$stud) {
            $msg = "Invalid Student ID";
            return view('student_update', compact('msg'));
        }

        if (request()->isMethod('POST')) {
            try {
                $stud->name = request('name');
                $stud->dob = request('dob');
                $stud->gender = request('gender');
                $stud->class = request('class');
                $stud->pname = request('pname');
                $stud->mobile = request('mobile');
                $stud->email = request('email');
                $stud->address = request('address');
                $stud->pschool = request('pschool');
                $stud->admission_date = request('admission_date');

                $stud->save();
                $msg = "Student Updated Successfully";
            } catch (\Exception $e) {
                $msg = $e->getMessage();
            }
        }

        return view('student_update', compact('stud', 'msg'));
    }

    function delete($id)
    {
        $stud= student::find($id);
        $stud->delete();
        return redirect('/display');
    }
}

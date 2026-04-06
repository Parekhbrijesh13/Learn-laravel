<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Student_details, student};

class StudentController extends Controller
{
    public function create(){
        $student_det = Student_details::all();
        // dd($student_det);
        return view('student.create')->with('student_det',$student_det);
    }

    public function store(Request $request){
        $student = student::create($request->all());
        return redirect()->route('student.index')->with('success','Student Added Successfully');
    }

    public function index(){
        $student = student::all();
        return view('student.index')->with('student',$student);
    }

    public function delete(Request $request,$id){
        $student = student::findOrFail($id);
        $student->delete();

        return redirect()->back()->with('success','Student Deleted Successfully');
    }

}

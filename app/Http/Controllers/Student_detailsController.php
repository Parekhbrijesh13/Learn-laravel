<?php

namespace App\Http\Controllers;

use App\Models\Student_details;
use Illuminate\Http\Request;

class Student_detailsController extends Controller
{
    public function index(){
        $student_details = Student_details::all();
        return view('student_details.index')->with('student_details',$student_details);

    }

    public function create(){
        return view('student_details.create');
    }

    public function store(Request $request){
        $request->validate([
            'rollno' => 'required|integer|unique:student_details,rollno',
            'grno'   => 'required|string|unique:student_details,grno',
            'enno'   => 'required|string|unique:student_details,enno',
        ]);

        Student_details::create($request->all());
        return redirect()->route('student_det.index')->with('success','Student Details Added Successfully');
    }
}

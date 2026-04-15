<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Http\Requests\StoreStudentRequest;

class StudentController extends Controller
{
    public function create()
    {
        return view('register');
    }

    public function store(StoreStudentRequest $request)
    {
        Student::create($request->validated());

        return redirect('/register')->with('success', 'Student Added Successfully');
    }
}
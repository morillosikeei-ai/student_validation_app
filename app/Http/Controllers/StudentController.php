<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('index', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'age' => 'required|numeric',
        ]);

        Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'age' => $request->age,
        ]);

        return redirect('/students');
    }
}
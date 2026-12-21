<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        $studentName = 'Student';
        $course = '05BC0612 - Web Application Development Using Laravel';

        return view('welcome_custom', [
            'name' => $studentName,
            'course' => $course,
        ]);
    }
}
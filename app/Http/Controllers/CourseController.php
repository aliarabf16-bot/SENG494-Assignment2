<?php
namespace App\Http\Controllers;
use App\Models\Course;
class CourseController extends Controller
{
    public function index() { return view('courses.index', ['courses' => Course::with('instructor')->orderBy('code')->get()]); }
    public function show(int $id) { return view('courses.show', ['course' => Course::with('instructor')->findOrFail($id)]); }
}

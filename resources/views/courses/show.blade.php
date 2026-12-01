@extends('layouts.app')
@section('title', $course->title)
@section('content')
<a href="{{ route('courses.index') }}">← Back to all courses</a><article class="card detail"><span class="code">{{ $course->code }}</span><h1>{{ $course->title }}</h1><h2>Course description</h2><p>{{ $course->description }}</p><h2>Instructor</h2><p>{{ $course->instructor->name }}</p></article>
@endsection

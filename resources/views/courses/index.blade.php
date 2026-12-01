@extends('layouts.app')
@section('title', 'All Courses')
@section('content')
<h1>Explore our courses</h1><p class="muted">Browse {{ $courses->count() }} university courses and meet their instructors.</p>
@if($courses->isEmpty())
<p>No courses are available yet.</p>
@else
<div class="grid">@foreach($courses as $course)<x-course-card :course="$course" />@endforeach</div>
@endif
@endsection

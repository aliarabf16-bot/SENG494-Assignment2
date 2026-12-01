@props(['course'])
<article class="card"><span class="code">{{ $course->code }}</span><h2>{{ $course->title }}</h2><p>{{ $course->description }}</p><p><strong>Instructor:</strong> {{ $course->instructor->name }}</p><a class="button" href="{{ route('courses.show', $course->id) }}">View details →</a></article>

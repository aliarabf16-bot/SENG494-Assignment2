<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>@yield('title', 'Course Catalog')</title><link rel="stylesheet" href="{{ asset('catalog.css') }}"></head>
<body><header><nav><a class="brand" href="{{ route('courses.index') }}">Course Catalog</a><a href="{{ route('courses.index') }}">All Courses</a></nav></header><main>@yield('content')</main><footer>SENG 494 · Laravel Course Catalog</footer></body></html>

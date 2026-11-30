@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">{{ $student->name }}</h1>
        <a href="{{ route('students.index') }}" class="text-indigo-600 hover:underline">Back to Students</a>
    </div>

    <div class="bg-white rounded shadow p-6">
        <p class="mb-2"><strong>Email:</strong> {{ $student->email }}</p>
        <p class="mb-2"><strong>Phone:</strong> {{ $student->phone ?? '—' }}</p>
        <p class="mb-2"><strong>Course:</strong> {{ $student->course?->title ?? '—' }}</p>
        <p><strong>Registered:</strong> {{ $student->created_at }}</p>
    </div>
@endsection

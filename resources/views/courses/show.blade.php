@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">{{ $course->title }}</h1>
        <a href="{{ route('courses.index') }}" class="text-indigo-600 hover:underline">Back to Courses</a>
    </div>

    <div class="bg-white rounded shadow p-6 mb-8">
        <p class="mb-2"><strong>Description:</strong> {{ $course->description ?? '—' }}</p>
        <p class="mb-2"><strong>Price:</strong> {{ $course->price }}</p>
        <p><strong>Duration:</strong> {{ $course->duration_hours }} hours</p>
    </div>

    <h2 class="text-xl font-semibold mb-3">Registered Students ({{ $course->students->count() }})</h2>
    <div class="bg-white rounded shadow overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left">Name</th>
                    <th class="px-4 py-2 text-left">Email</th>
                    <th class="px-4 py-2 text-left">Phone</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($course->students as $student)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $student->name }}</td>
                        <td class="px-4 py-2">{{ $student->email }}</td>
                        <td class="px-4 py-2">{{ $student->phone ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td class="px-4 py-2" colspan="3">No students registered in this course yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

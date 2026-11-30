@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Edit Course</h1>

    <div class="bg-white rounded shadow p-6">
        <form action="{{ route('courses.update', $course) }}" method="POST">
            @csrf
            @method('PUT')
            @include('courses._form')
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Update Course</button>
            <a href="{{ route('courses.index') }}" class="ml-3 text-gray-600 hover:underline">Cancel</a>
        </form>
    </div>
@endsection

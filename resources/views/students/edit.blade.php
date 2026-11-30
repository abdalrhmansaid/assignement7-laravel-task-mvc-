@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Edit Student</h1>

    <div class="bg-white rounded shadow p-6">
        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')
            @include('students._form')
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Update Student</button>
            <a href="{{ route('students.index') }}" class="ml-3 text-gray-600 hover:underline">Cancel</a>
        </form>
    </div>
@endsection

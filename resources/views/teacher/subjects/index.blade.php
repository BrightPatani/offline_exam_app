{{-- resources/views/subjects/index.blade.php --}}
@extends('layouts.app')

@section('title', 'My Subjects')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">My Subjects</h1>
        <a href="{{ route('teacher.subjects.create') }}" 
           class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
            Create Subject
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($subjects as $subject)
        <div class="bg-white shadow-md rounded-lg p-6">
            <h3 class="text-xl font-bold mb-2">{{ $subject->name }}</h3>
            <p class="text-gray-600 mb-4">Code: {{ $subject->code }}</p>

            @if($subject->description)
            <p class="text-sm text-gray-700 mb-4">{{ Str::limit($subject->description, 100) }}</p>
            @endif

            <div class="mb-4 text-sm text-gray-700">
                <div class="flex justify-between">
                    <span>Total Exams:</span>
                    <span class="font-semibold">{{ $subject->exams_count }}</span>
                </div>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('teacher.subjects.show', $subject) }}" 
                   class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-center text-sm">
                    View
                </a>
                <a href="{{ route('teacher.subjects.edit', $subject) }}" 
                   class="flex-1 bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 text-center text-sm">
                    Edit
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-3 bg-white shadow-md rounded-lg p-8 text-center">
            <p class="text-gray-500 mb-4">No subjects created yet.</p>
            <a href="{{ route('teacher.subjects.create') }}" 
               class="inline-block bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                Create Your First Subject
            </a>
        </div>
        @endforelse
    </div>
</div>
@endsection
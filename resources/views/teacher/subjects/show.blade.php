{{-- resources/views/subjects/show.blade.php --}}
@extends('layouts.app')

@section('title', $subject->name)

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold">{{ $subject->name }}</h1>
                <p class="text-gray-600">Code: {{ $subject->code }}</p>
                @if($subject->description)
                <p class="text-gray-700 mt-2">{{ $subject->description }}</p>
                @endif
            </div>
            <div class="flex gap-2">
                <a href="{{ route('teacher.subjects.edit', $subject) }}" 
                   class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                    Edit Subject
                </a>
                <form method="POST" action="{{ route('teacher.subjects.destroy', $subject) }}" 
                      onsubmit="return confirm('Are you sure? This will delete all exams and questions in this subject.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
                        Delete Subject
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Exams</h2>
            <a href="{{ route('teacher.exams.create') }}" 
               class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                Create Exam for This Subject
            </a>
        </div>

        @if($subject->exams->count() > 0)
        <div class="space-y-4">
            @foreach($subject->exams as $exam)
            <div class="border border-gray-300 rounded-lg p-4">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-lg font-semibold">{{ $exam->title }}</h3>
                        <div class="text-sm text-gray-600 mt-2">
                            <p>Duration: {{ $exam->duration_minutes }} minutes</p>
                            <p>Questions: {{ $exam->questions->count() }}</p>
                            <p>Submissions: {{ $exam->results->count() }}</p>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('teacher.exams.show', $exam) }}" 
                           class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-sm">
                            View
                        </a>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $exam->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $exam->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-gray-500 text-center py-8">No exams created for this subject yet.</p>
        @endif
    </div>

    <a href="{{ route('teacher.subjects.index') }}" 
       class="inline-block bg-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-400">
        Back to Subjects
    </a>
</div>
@endsection
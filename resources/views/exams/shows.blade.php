{{-- resources/views/exams/show.blade.php --}}
@extends('layouts.app')

@section('title', $exam->title)

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold">{{ $exam->title }}</h1>
                <p class="text-gray-600">{{ $exam->subject->name }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('teacher.exams.edit', $exam) }}" 
                   class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                    Edit Exam
                </a>
                <form method="POST" action="{{ route('teacher.exams.destroy', $exam) }}" 
                      onsubmit="return confirm('Are you sure you want to delete this exam? All questions and results will be deleted.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
                        Delete Exam
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white shadow-md rounded-lg p-6">
            <p class="text-gray-600 text-sm">Duration</p>
            <p class="text-3xl font-bold">{{ $exam->duration_minutes }} min</p>
        </div>
        <div class="bg-white shadow-md rounded-lg p-6">
            <p class="text-gray-600 text-sm">Total Questions</p>
            <p class="text-3xl font-bold">{{ $exam->questions->count() }}</p>
        </div>
        <div class="bg-white shadow-md rounded-lg p-6">
            <p class="text-gray-600 text-sm">Submissions</p>
            <p class="text-3xl font-bold">{{ $exam->results->count() }}</p>
        </div>
    </div>

    @if($exam->instructions)
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <p class="font-semibold mb-2">Instructions:</p>
        <p class="text-gray-700">{{ $exam->instructions }}</p>
    </div>
    @endif

    <div class="bg-white shadow-md rounded-lg p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Questions ({{ $exam->questions->count() }})</h2>
            <a href="{{ route('teacher.questions.create', $exam) }}" 
               class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                Add Questions
            </a>
        </div>

        @if($exam->questions->count() > 0)
        <div class="space-y-6">
            @foreach($exam->questions as $index => $question)
            <div class="border border-gray-300 rounded-lg p-4">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-lg font-semibold">Question {{ $index + 1 }}</h3>
                    <form method="POST" action="{{ route('teacher.questions.destroy', $question) }}" 
                          onsubmit="return confirm('Are you sure you want to delete this question?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm">
                            Delete
                        </button>
                    </form>
                </div>

                <p class="text-gray-800 mb-4">{{ $question->text }}</p>

                @if($question->diagram)
                <div class="mb-4">
                    <img src="{{ asset($question->diagram) }}" 
                         alt="Question Diagram" 
                         class="max-w-md border border-gray-300 rounded">
                </div>
                @endif

                <div class="grid grid-cols-2 gap-3">
                    @foreach($question->options as $optIndex => $option)
                    <div class="flex items-start p-3 rounded {{ $optIndex === $question->correct_option ? 'bg-green-50 border-2 border-green-500' : 'bg-gray-50 border border-gray-300' }}">
                        <span class="font-semibold mr-2">{{ chr(65 + $optIndex) }}.</span>
                        <span class="flex-1">{{ $option }}</span>
                        @if($optIndex === $question->correct_option)
                        <span class="text-green-600 font-semibold ml-2">✓</span>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-gray-500 text-center py-8">No questions added yet. Click "Add Questions" to get started.</p>
        @endif
    </div>

    <a href="{{ route('teacher.exams.index') }}" 
       class="inline-block bg-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-400">
        Back to Exams
    </a>
</div>
@endsection
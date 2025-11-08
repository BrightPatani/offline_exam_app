{{-- resources/views/student/results/show.blade.php (Student View) --}}
@extends('layouts.app')

@section('title', 'Exam Result')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Exam Result</h1>

    <div class="bg-white shadow-lg rounded-lg p-8 mb-6">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold mb-2">{{ $result->exam->title }}</h2>
            <p class="text-gray-600">{{ $result->exam->subject->name }}</p>
        </div>

        <div class="grid grid-cols-2 gap-6 mb-8">
            <div class="bg-blue-50 p-6 rounded-lg text-center">
                <p class="text-sm text-gray-600 mb-2">Your Score</p>
                <p class="text-4xl font-bold text-blue-600">{{ $result->score }} / {{ $result->total_questions }}</p>
            </div>
            <div class="bg-green-50 p-6 rounded-lg text-center">
                <p class="text-sm text-gray-600 mb-2">Percentage</p>
                <p class="text-4xl font-bold text-green-600">{{ $result->getPercentage() }}%</p>
            </div>
        </div>

        <div class="border-t pt-6">
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="text-gray-600">Started:</span>
                    <span class="font-semibold">{{ $result->started_at->format('M d, Y H:i') }}</span>
                </div>
                <div>
                    <span class="text-gray-600">Completed:</span>
                    <span class="font-semibold">{{ $result->submitted_at->format('M d, Y H:i') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="flex gap-4">
        <a href="{{ route('student.results.index') }}" 
           class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
            View All Results
        </a>
        <a href="{{ route('student.exams.index') }}" 
           class="bg-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-400">
            Back to Exams
        </a>
    </div>
</div>
@endsection
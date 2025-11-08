
{{-- resources/views/student/exams/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Available Exams')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Available Exams</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($exams as $exam)
        <div class="bg-white shadow-md rounded-lg p-6">
            <h3 class="text-xl font-bold mb-2">{{ $exam->title }}</h3>
            <p class="text-gray-600 mb-4">{{ $exam->subject->name }}</p>

            <div class="space-y-2 mb-4 text-sm text-gray-700">
                <div class="flex justify-between">
                    <span>Duration:</span>
                    <span class="font-semibold">{{ $exam->duration_minutes }} minutes</span>
                </div>
                <div class="flex justify-between">
                    <span>Questions:</span>
                    <span class="font-semibold">{{ $exam->questions_count }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Total Marks:</span>
                    <span class="font-semibold">{{ $exam->total_marks }}</span>
                </div>
            </div>

            @if(in_array($exam->id, $completedExamIds))
                <div class="bg-green-100 text-green-800 px-4 py-2 rounded-md text-center font-semibold">
                    ✓ Completed
                </div>
            @else
                <form method="POST" action="{{ route('student.exams.start', $exam) }}">
                    @csrf
                    <button 
                        type="submit" 
                        class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 font-semibold">
                        Start Exam
                    </button>
                </form>
            @endif
        </div>
        @empty
        <div class="col-span-3 bg-white shadow-md rounded-lg p-8 text-center">
            <p class="text-gray-500">No exams available at the moment.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
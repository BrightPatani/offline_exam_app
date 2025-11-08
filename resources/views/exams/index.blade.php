{{-- resources/views/exams/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Manage Exams')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Manage Exams</h1>
        <a href="{{ route('teacher.exams.create') }}" 
           class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
            Create Exam
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($exams as $exam)
        <div class="bg-white shadow-md rounded-lg p-6">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xl font-bold">{{ $exam->title }}</h3>
                <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $exam->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $exam->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>

            <p class="text-gray-600 mb-4">{{ $exam->subject->name }}</p>

            <div class="space-y-2 mb-4 text-sm text-gray-700">
                <div class="flex justify-between">
                    <span>Questions:</span>
                    <span class="font-semibold">{{ $exam->questions->count() }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Submissions:</span>
                    <span class="font-semibold">{{ $exam->results->count() }}</span>
                </div>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('teacher.exams.show', $exam) }}" 
                   class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-center text-sm">
                    View
                </a>
                <a href="{{ route('teacher.exams.edit', $exam) }}" 
                   class="flex-1 bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 text-center text-sm">
                    Edit
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-3 bg-white shadow-md rounded-lg p-8 text-center">
            <p class="text-gray-500 mb-4">No exams created yet.</p>
            <a href="{{ route('teacher.exams.create') }}" 
               class="inline-block bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                Create Your First Exam
            </a>
        </div>
        @endforelse
    </div>
</div>
@endsection
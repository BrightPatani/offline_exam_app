
{{-- resources/views/student/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Welcome, {{ auth()->user()->name }}</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white shadow-md rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Available Exams</p>
                    <p class="text-3xl font-bold">{{ \App\Models\Exam::where('is_active', true)->count() }}</p>
                </div>
                <div class="bg-blue-100 p-4 rounded-full">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white shadow-md rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Completed Exams</p>
                    <p class="text-3xl font-bold">{{ auth()->user()->results()->count() }}</p>
                </div>
                <div class="bg-green-100 p-4 rounded-full">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white shadow-md rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Average Score</p>
                    <p class="text-3xl font-bold">
                        @php
                            $avg = auth()->user()->results()->avg('score');
                            $totalAvg = auth()->user()->results()->avg('total_questions');
                            echo $totalAvg > 0 ? round(($avg / $totalAvg) * 100) . '%' : 'N/A';
                        @endphp
                    </p>
                </div>
                <div class="bg-purple-100 p-4 rounded-full">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white shadow-md rounded-lg p-6">
            <h2 class="text-xl font-bold mb-4">Quick Actions</h2>
            <div class="space-y-3">
                <a href="{{ route('student.exams.index') }}" 
                   class="block p-4 border border-gray-300 rounded-lg hover:bg-gray-50">
                    <p class="font-semibold">Take an Exam</p>
                    <p class="text-sm text-gray-600">View and start available exams</p>
                </a>
                <a href="{{ route('student.results.index') }}" 
                   class="block p-4 border border-gray-300 rounded-lg hover:bg-gray-50">
                    <p class="font-semibold">View Results</p>
                    <p class="text-sm text-gray-600">Check your exam scores</p>
                </a>
                <a href="{{ route('profile.edit') }}" 
                   class="block p-4 border border-gray-300 rounded-lg hover:bg-gray-50">
                    <p class="font-semibold">Update Profile</p>
                    <p class="text-sm text-gray-600">Change your password and details</p>
                </a>
            </div>
        </div>

        <div class="bg-white shadow-md rounded-lg p-6">
            <h2 class="text-xl font-bold mb-4">Recent Results</h2>
            <div class="space-y-3">
                @forelse(auth()->user()->results()->latest()->take(5)->get() as $result)
                <div class="p-4 border border-gray-300 rounded-lg">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-semibold">{{ $result->exam->title }}</p>
                            <p class="text-sm text-gray-600">{{ $result->exam->subject->name }}</p>
                        </div>
                        <span class="px-2 py-1 rounded-full text-sm font-semibold
                            {{ $result->getPercentage() >= 70 ? 'bg-green-100 text-green-800' : 
                               ($result->getPercentage() >= 50 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                            {{ $result->getPercentage() }}%
                        </span>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">No results yet. Take an exam to see your scores here.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
{{-- resources/views/student/results/index.blade.php --}}
@extends('layouts.app')

@section('title', 'My Results')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">My Exam Results</h1>
        <p class="mt-2 text-sm text-gray-600">Track your performance across all completed exams</p>
    </div>

    @if($results->count() > 0)
    <!-- Results Table -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden mb-8">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Exam</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Subject</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Score</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Percentage</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Date Taken</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($results as $result)
                <tr class="hover:bg-gray-50 transition-colors duration-150">
                    <td class="px-6 py-4">
                        <p class="font-medium text-gray-900">{{ $result->exam->title }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-gray-700">{{ $result->exam->subject->name }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <p class="font-semibold text-gray-900">{{ $result->score }} <span class="text-gray-500">/ {{ $result->total_questions }}</span></p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold inline-flex items-center
                            {{ $result->getPercentage() >= 70 ? 'bg-green-100 text-green-800' : 
                               ($result->getPercentage() >= 50 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                            {{ $result->getPercentage() }}%
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($result->submitted_at)
                            <p class="text-sm text-gray-600">{{ $result->submitted_at->format('M d, Y') }}</p>
                            <p class="text-xs text-gray-500">{{ $result->submitted_at->format('H:i') }}</p>
                        @else
                            <p class="text-sm text-gray-600">In Progress</p>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('student.results.show', $result) }}" 
                           class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium text-sm transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-md px-2 py-1">
                            <span>View Details</span>
                            <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Performance Summary -->
    <div class="bg-white shadow-md rounded-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Performance Summary</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Total Exams Card -->
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 rounded-lg p-6 transition-all duration-200 hover:shadow-lg">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-blue-100 p-4 rounded-full">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                </div>
                <p class="text-3xl font-bold text-blue-600 mb-2">{{ $results->count() }}</p>
                <p class="text-sm font-medium text-gray-600">Total Exams Taken</p>
            </div>

            <!-- Average Score Card -->
            <div class="bg-gradient-to-br from-green-50 to-green-100 border border-green-200 rounded-lg p-6 transition-all duration-200 hover:shadow-lg">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-green-100 p-4 rounded-full">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                </div>
                <p class="text-3xl font-bold text-green-600 mb-2">
                    @php
                        $totalScore = $results->sum('score');
                        $totalQuestions = $results->sum('total_questions');
                        $average = $totalQuestions > 0 ? round(($totalScore / $totalQuestions) * 100) : 0;
                    @endphp
                    {{ $average }}%
                </p>
                <p class="text-sm font-medium text-gray-600">Average Score</p>
            </div>

            <!-- Best Score Card -->
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 border border-purple-200 rounded-lg p-6 transition-all duration-200 hover:shadow-lg">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-purple-100 p-4 rounded-full">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                        </svg>
                    </div>
                </div>
                <p class="text-3xl font-bold text-purple-600 mb-2">
                    @php
                        $bestResult = $results->sortByDesc(function($r) {
                            return $r->getPercentage();
                        })->first();
                    @endphp
                    {{ $bestResult ? $bestResult->getPercentage() : 0 }}%
                </p>
                <p class="text-sm font-medium text-gray-600">Best Score</p>
            </div>
        </div>
    </div>
    @else
    <!-- Empty State -->
    <div class="bg-white shadow-md rounded-lg p-12 text-center">
        <div class="mb-6">
            <div class="mx-auto bg-gray-100 rounded-full p-6 w-24 h-24 flex items-center justify-center">
                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 mb-3">No Results Yet</h2>
        <p class="text-gray-600 mb-8 max-w-md mx-auto">You haven't taken any exams yet. Start taking exams to see your results and track your performance here.</p>
        <a href="{{ route('student.exams.index') }}" 
           class="inline-flex items-center bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 font-medium">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
            </svg>
            View Available Exams
        </a>
    </div>
    @endif
</div>
@endsection
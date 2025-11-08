
{{-- resources/views/results/index.blade.php (Teacher View) --}}
@extends('layouts.app')

@section('title', 'Exam Results')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Exam Results</h1>
        <a href="{{ route('teacher.results.print', request()->query()) }}" 
           target="_blank"
           class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 no-print">
            Print Results
        </a>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6 mb-6 no-print">
        <form method="GET" class="flex gap-4">
            <div class="flex-1">
                <label for="exam_id" class="block text-sm font-medium text-gray-700 mb-2">Filter by Exam</label>
                <select name="exam_id" id="exam_id" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="">All Exams</option>
                    @foreach($exams as $exam)
                    <option value="{{ $exam->id }}" {{ request('exam_id') == $exam->id ? 'selected' : '' }}>
                        {{ $exam->title }} - {{ $exam->subject->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Exam</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subject</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Score</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Percentage</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase no-print">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($results as $result)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $result->student->name }}</td>
                    <td class="px-6 py-4">{{ $result->exam->title }}</td>
                    <td class="px-6 py-4">{{ $result->exam->subject->name }}</td>
                    <td class="px-6 py-4 font-semibold">{{ $result->score }} / {{ $result->total_questions }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-sm font-semibold
                            {{ $result->getPercentage() >= 70 ? 'bg-green-100 text-green-800' : 
                               ($result->getPercentage() >= 50 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                            {{ $result->getPercentage() }}%
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($result->submitted_at)
                            {{ $result->submitted_at->format('M d, Y H:i') }}
                        @else
                            <span class="text-sm text-gray-600">In Progress</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 no-print">
                        <a href="{{ route('teacher.results.show', $result) }}" 
                           class="text-blue-600 hover:text-blue-800">
                            View Details
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                        No results found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
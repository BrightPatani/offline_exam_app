{{-- resources/views/users/bulk-create.blade.php --}}
@extends('layouts.app')

@section('title', 'Bulk Import Students')

@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Bulk Import Students</h1>

    <div class="bg-white shadow-md rounded-lg p-6 mb-6">
        <h2 class="text-xl font-semibold mb-4">CSV Format Instructions</h2>
        <p class="text-gray-700 mb-4">Upload a CSV file with the following format:</p>
        
        <div class="bg-gray-100 p-4 rounded mb-4 font-mono text-sm">
            <p>Name,Email</p>
            <p>John Doe,john.doe@school.com</p>
            <p>Jane Smith,jane.smith@school.com</p>
        </div>

        <ul class="list-disc list-inside text-gray-700 space-y-2 mb-4">
            <li>First row should contain headers: Name,Email</li>
            <li>Each subsequent row represents one student</li>
            <li>Passwords will be automatically generated</li>
            <li>Email addresses must be unique</li>
        </ul>

        <a 
            href="data:text/csv;charset=utf-8,Name,Email%0AStudent%20One,student1@school.com%0AStudent%20Two,student2@school.com" 
            download="student_template.csv"
            class="inline-block bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 mb-6">
            Download Sample CSV
        </a>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6">
        <form method="POST" action="{{ route('teacher.users.bulk-store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-6">
                <label for="csv_file" class="block text-sm font-medium text-gray-700 mb-2">Upload CSV File</label>
                <input 
                    type="file" 
                    id="csv_file" 
                    name="csv_file" 
                    accept=".csv,.txt"
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <p class="mt-1 text-sm text-gray-500">Maximum file size: 2MB</p>
            </div>

            <div class="flex gap-4">
                <button 
                    type="submit" 
                    class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                    Import Students
                </button>
                <a 
                    href="{{ route('teacher.users.index') }}" 
                    class="bg-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-400">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
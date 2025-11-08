{{-- resources/views/results/print.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Results - Print</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        @media print {
            body { font-size: 12pt; }
            table { page-break-inside: auto; }
            tr { page-break-inside: avoid; page-break-after: auto; }
        }
    </style>
</head>
<body class="bg-white p-8">
    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold">School Examination Results</h1>
        @if($exam)
        <p class="text-lg">{{ $exam->title }} - {{ $exam->subject->name }}</p>
        @endif
        <p class="text-sm text-gray-600">Printed on: {{ now()->format('F d, Y H:i') }}</p>
    </div>

    <table class="w-full border-collapse border border-gray-300">
        <thead>
            <tr class="bg-gray-100">
                <th class="border border-gray-300 px-4 py-2 text-left">S/N</th>
                <th class="border border-gray-300 px-4 py-2 text-left">Student Name</th>
                @if(!$exam)
                <th class="border border-gray-300 px-4 py-2 text-left">Exam</th>
                <th class="border border-gray-300 px-4 py-2 text-left">Subject</th>
                @endif
                <th class="border border-gray-300 px-4 py-2 text-center">Score</th>
                <th class="border border-gray-300 px-4 py-2 text-center">Total</th>
                <th class="border border-gray-300 px-4 py-2 text-center">Percentage</th>
                <th class="border border-gray-300 px-4 py-2 text-center">Grade</th>
            </tr>
        </thead>
        <tbody>
            @foreach($results as $index => $result)
            <tr>
                <td class="border border-gray-300 px-4 py-2">{{ $index + 1 }}</td>
                <td class="border border-gray-300 px-4 py-2">{{ $result->student->name }}</td>
                @if(!$exam)
                <td class="border border-gray-300 px-4 py-2">{{ $result->exam->title }}</td>
                <td class="border border-gray-300 px-4 py-2">{{ $result->exam->subject->name }}</td>
                @endif
                <td class="border border-gray-300 px-4 py-2 text-center font-semibold">{{ $result->score }}</td>
                <td class="border border-gray-300 px-4 py-2 text-center">{{ $result->total_questions }}</td>
                <td class="border border-gray-300 px-4 py-2 text-center">{{ $result->getPercentage() }}%</td>
                <td class="border border-gray-300 px-4 py-2 text-center font-semibold">
                    @php
                        $pct = $result->getPercentage();
                        if($pct >= 70) echo 'A';
                        elseif($pct >= 60) echo 'B';
                        elseif($pct >= 50) echo 'C';
                        elseif($pct >= 40) echo 'D';
                        else echo 'F';
                    @endphp
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
<?php
// app/Http/Controllers/ResultController.php
namespace App\Http\Controllers;

use App\Models\Result;
use App\Models\Exam;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index(Request $request)
    {
        $query = Result::with(['student', 'exam.subject']);

        if ($request->filled('exam_id')) {
            $query->where('exam_id', $request->exam_id);
        }

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        $results = $query->latest()->get();
        $exams = Exam::all();

        return view('results.index', compact('results', 'exams'));
    }

    public function show(Result $result)
    {
        $result->load(['student', 'exam.questions']);
        return view('results.show', compact('result'));
    }

    public function print(Request $request)
    {
        $query = Result::with(['student', 'exam.subject']);

        if ($request->filled('exam_id')) {
            $query->where('exam_id', $request->exam_id);
        }

        $results = $query->get();
        $exam = $request->filled('exam_id') ? Exam::find($request->exam_id) : null;

        return view('results.print', compact('results', 'exam'));
    }
}
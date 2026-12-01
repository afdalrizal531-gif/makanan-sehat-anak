<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;

class QuizController extends Controller
{
    // Menampilkan soal kuis
    public function index()
    {
        $quizzes = Quiz::all();

        return view('kuis.index', compact('quizzes'));
    }

    // Memeriksa jawaban dan menghitung nilai
    public function submit(Request $request)
    {
        $quizzes = Quiz::all();

        $request->validate([
            'answers' => 'required|array',
        ]);

        $score = 0;
        $total = $quizzes->count();

        foreach ($quizzes as $quiz) {
            $answer = $request->input('answers.' . $quiz->id);

            if ($answer === $quiz->correct_answer) {
                $score++;
            }
        }

        $nilai = $total > 0
            ? round(($score / $total) * 100)
            : 0;

        return view('kuis.hasil', compact(
            'score',
            'total',
            'nilai'
        ));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $programs = StudyProgram::query()->orderBy('name')->paginate(6);

        return view('study-programs.index', compact('programs'));
    }

    public function show(StudyProgram $studyProgram): View
    {
        $others = StudyProgram::query()
            ->whereKeyNot($studyProgram->getKey())
            ->orderBy('name')
            ->limit(3)
            ->get();

        return view('study-programs.show', compact('studyProgram', 'others'));
    }
}

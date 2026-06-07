<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $stats = [
            'students' => DB::table('students')->count(),
            'classes' => DB::table('kelas')->count(),
            'teachers' => DB::table('teachers')->count(),
            'subjects' => DB::table('mapel')->count(),
            'attendance_today' => DB::table('attendances')->whereDate('date', now())->count(),
            'violations' => DB::table('violations')->count(),
            'achievements' => DB::table('achievements')->count(),
        ];

        return view('dashboard.index', compact('stats'));
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardApiController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'students' => DB::table('students')->count(),
            'classes' => DB::table('kelas')->count(),
            'teachers' => DB::table('teachers')->count(),
            'subjects' => DB::table('mapel')->count(),
        ]);
    }
}

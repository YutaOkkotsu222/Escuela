<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $rows = DB::table('students as s')
            ->join('careers as c', 'c.id', '=', 's.career_id')
            ->select([
                's.id',
                DB::raw("CONCAT(s.first_name,' ',s.last_name_p,' ',s.last_name_m) as alumno"),
                's.group_code',
                's.status',
                'c.name as career_name',
            ])
            ->orderBy('c.name')
            ->orderByDesc('s.id')
            ->get();

        $byCareer = [];
        foreach ($rows as $r) {
            $byCareer[$r->career_name][] = $r;
        }

        return view('dashboard.index', compact('byCareer'));
    }

    public function activate($id)
    {
        DB::table('students')->where('id', (int)$id)->update(['status'=>'ACTIVO']);
        return redirect()->route('dashboard')->with('flash', ['type'=>'success','msg'=>'Alumno activado.']);
    }

    public function archive($id)
    {
        DB::table('students')->where('id', (int)$id)->update(['status'=>'ARCHIVADO']);
        return redirect()->route('dashboard')->with('flash', ['type'=>'success','msg'=>'Alumno archivado.']);
    }
}

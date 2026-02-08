<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GroupService;

class ApiController extends Controller
{
    public function previewGroup(Request $request, GroupService $groups)
    {
        $careerId = (int)$request->query('career_id', 0);
        $shiftId  = (int)$request->query('shift_id', 0);
        $gradeId  = (int)$request->query('grade_id', 0);

        if ($careerId<=0 || $shiftId<=0 || $gradeId<=0) {
            return response()->json(['ok'=>false,'error'=>'Parámetros incompletos.']);
        }

        try {
            $p = $groups->preview($careerId,$shiftId,$gradeId);
            return response()->json(['ok'=>true, ...$p]);
        } catch (\Throwable $t) {
            return response()->json(['ok'=>false,'error'=>$t->getMessage()]);
        }
    }
}

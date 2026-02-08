<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Career;
use App\Models\Shift;
use App\Models\Grade;
use App\Services\GroupService;

class StudentController extends Controller
{
    public function create()
    {
        $careers = Career::where('active',1)->orderBy('name')->get();
        $shifts  = Shift::where('active',1)->orderBy('id')->get();
        $grades  = Grade::where('active',1)->orderBy('grade')->get();

        return view('students.form', [
            'editing'=>false,
            'student'=>null,
            'careers'=>$careers,
            'shifts'=>$shifts,
            'grades'=>$grades,
        ]);
    }

    public function edit($id)
    {
        $student = Student::findOrFail((int)$id);

        $careers = Career::where('active',1)->orderBy('name')->get();
        $shifts  = Shift::where('active',1)->orderBy('id')->get();
        $grades  = Grade::where('active',1)->orderBy('grade')->get();

        return view('students.form', [
            'editing'=>true,
            'student'=>$student,
            'careers'=>$careers,
            'shifts'=>$shifts,
            'grades'=>$grades,
        ]);
    }

    public function store(Request $request, GroupService $groups)
    {
        $data = $request->validate([
            'first_name'  => 'required|string|max:80',
            'last_name_p' => 'required|string|max:80',
            'last_name_m' => 'required|string|max:80',
            'career_id'   => 'required|integer|min:1',
            'shift_id'    => 'required|integer|min:1',
            'grade_id'    => 'required|integer|min:1',
        ]);

        $groupCode = $groups->assign((int)$data['career_id'], (int)$data['shift_id'], (int)$data['grade_id']);

        Student::create([
            ...$data,
            'group_code' => $groupCode,
            'status' => 'ACTIVO',
        ]);

        return redirect()->route('dashboard')->with('flash', ['type'=>'success','msg'=>"Alumno registrado. Grupo: $groupCode"]);
    }

    public function update($id, Request $request, GroupService $groups)
    {
        $student = Student::findOrFail((int)$id);

        $data = $request->validate([
            'first_name'  => 'required|string|max:80',
            'last_name_p' => 'required|string|max:80',
            'last_name_m' => 'required|string|max:80',
            'career_id'   => 'required|integer|min:1',
            'shift_id'    => 'required|integer|min:1',
            'grade_id'    => 'required|integer|min:1',
        ]);

        $sameCombo = ((int)$student->career_id === (int)$data['career_id'])
                 && ((int)$student->shift_id  === (int)$data['shift_id'])
                 && ((int)$student->grade_id  === (int)$data['grade_id']);

        $groupCode = $student->group_code;
        if (!$sameCombo) {
            $groupCode = $groups->assign((int)$data['career_id'], (int)$data['shift_id'], (int)$data['grade_id']);
        }

        $student->update([
            ...$data,
            'group_code' => $groupCode,
        ]);

        return redirect()->route('dashboard')->with('flash', ['type'=>'success','msg'=>"Alumno actualizado. Grupo: $groupCode"]);
    }
}

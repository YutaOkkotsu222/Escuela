<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Career;
use App\Models\Shift;
use App\Models\Grade;
use App\Models\GroupCounter;
use App\Services\GroupService;

class GroupController extends Controller
{
    public function index(GroupService $groups)
    {
        $careers = Career::where('active',1)->orderBy('name')->get();
        $shifts  = Shift::where('active',1)->orderBy('id')->get();
        $grades  = Grade::where('active',1)->orderBy('grade')->get();

        $counters = GroupCounter::query()
            ->join('careers as c','c.id','=','group_counters.career_id')
            ->join('shifts as s','s.id','=','group_counters.shift_id')
            ->join('grades as g','g.id','=','group_counters.grade_id')
            ->select([
                'group_counters.*',
                'c.name as career_name','c.abbr',
                's.name as shift_name','s.code as shift_code',
                'g.grade as grade_value'
            ])
            ->orderBy('c.name')->orderBy('s.id')->orderBy('g.grade')
            ->get();

        foreach ($counters as $row) {
            $p = $groups->preview((int)$row->career_id, (int)$row->shift_id, (int)$row->grade_id);
            $row->current_code = $p['current_code'];
        }

        return view('groups.index', compact('careers','shifts','grades','counters'));
    }

    public function create(Request $request)
    {
        $data = $request->validate([
            'career_id' => 'required|integer|min:1',
            'shift_id'  => 'required|integer|min:1',
            'grade_id'  => 'required|integer|min:1',
        ]);

        GroupCounter::updateOrCreate(
            ['career_id'=>$data['career_id'],'shift_id'=>$data['shift_id'],'grade_id'=>$data['grade_id']],
            ['active'=>1, 'next_slot'=>1]
        );

        return redirect()->route('groups.index')->with('flash', ['type'=>'success','msg'=>'Grupo configurado/activado.']);
    }

    public function resetCounter($id)
    {
        GroupCounter::where('id',(int)$id)->update(['next_slot'=>1,'active'=>1]);
        return redirect()->route('groups.index')->with('flash', ['type'=>'success','msg'=>'Contador reiniciado a 01.']);
    }

    public function toggle($id)
    {
        $row = GroupCounter::findOrFail((int)$id);
        $row->active = ((int)$row->active===1) ? 0 : 1;
        $row->save();

        return redirect()->route('groups.index')->with('flash', ['type'=>'success','msg'=>'Estado actualizado.']);
    }
}

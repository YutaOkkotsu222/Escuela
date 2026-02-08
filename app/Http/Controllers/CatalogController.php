<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Career;
use App\Models\Shift;
use App\Models\Grade;

class CatalogController extends Controller
{
    public function index()
    {
        $careers = Career::orderBy('name')->get();
        $shifts  = Shift::orderBy('id')->get();
        $grades  = Grade::orderBy('grade')->get();

        return view('catalogs.index', compact('careers','shifts','grades'));
    }

    public function addCareer(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'abbr' => 'required|string|max:10',
        ]);

        Career::create([
            'name'=>$data['name'],
            'abbr'=>strtoupper($data['abbr']),
            'active'=>1
        ]);

        return redirect()->route('catalogs.index')->with('flash',['type'=>'success','msg'=>'Carrera agregada.']);
    }

    public function toggleCareer($id)
    {
        $c = Career::findOrFail((int)$id);
        $c->active = ((int)$c->active===1) ? 0 : 1;
        $c->save();

        return redirect()->route('catalogs.index')->with('flash',['type'=>'success','msg'=>'Carrera actualizada.']);
    }

    public function addShift(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:80',
            'code' => 'required|string|size:1',
        ]);

        Shift::create([
            'name'=>$data['name'],
            'code'=>strtoupper($data['code']),
            'active'=>1
        ]);

        return redirect()->route('catalogs.index')->with('flash',['type'=>'success','msg'=>'Turno agregado.']);
    }

    public function toggleShift($id)
    {
        $s = Shift::findOrFail((int)$id);
        $s->active = ((int)$s->active===1) ? 0 : 1;
        $s->save();

        return redirect()->route('catalogs.index')->with('flash',['type'=>'success','msg'=>'Turno actualizado.']);
    }

    public function addGrade(Request $request)
    {
        $data = $request->validate([
            'grade' => 'required|integer|min:1|max:99',
        ]);

        Grade::create(['grade'=>$data['grade'],'active'=>1]);

        return redirect()->route('catalogs.index')->with('flash',['type'=>'success','msg'=>'Grado agregado.']);
    }

    public function toggleGrade($id)
    {
        $g = Grade::findOrFail((int)$id);
        $g->active = ((int)$g->active===1) ? 0 : 1;
        $g->save();

        return redirect()->route('catalogs.index')->with('flash',['type'=>'success','msg'=>'Grado actualizado.']);
    }
}

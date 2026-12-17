<?php

namespace App\Http\Controllers;

use App\Models\ChuDe;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChuDeController extends Controller
{
    public function getDanhSach()
    {
        $chude = ChuDe::all();
        return view('admin.chude.danhsach', compact('chude'));
    }

    public function getThem()
    {
        return view('admin.chude.them');
    }

    public function postThem(Request $request)
    {
        $request->validate([
            'tenchude' => ['required', 'string', 'max:255', 'unique:chude'],
        ]);

        $orm = new ChuDe();
        $orm->tenchude = $request->tenchude;
        $orm->tenchude_slug = Str::slug($request->tenchude, '-');
        $orm->save();

        return redirect()->route('admin.chude');
    }

    public function getSua($id)
    {
        $chude = ChuDe::findOrFail($id);
        return view('admin.chude.sua', compact('chude'));
    }

    public function postSua(Request $request, $id)
    {
        $request->validate([
            'tenchude' => ['required', 'string', 'max:255', 'unique:chude,tenchude,' . $id],
        ]);

        $orm = ChuDe::findOrFail($id);
        $orm->tenchude = $request->tenchude;
        $orm->tenchude_slug = Str::slug($request->tenchude, '-');
        $orm->save();

        return redirect()->route('admin.chude');
    }

    public function getXoa($id)
    {
        $orm = ChuDe::findOrFail($id);
        $orm->delete();

        return redirect()->route('admin.chude');
    }
}
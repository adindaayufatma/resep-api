<?php

namespace App\Http\Controllers;

use App\Models\Resep;
use Illuminate\Http\Request;

class ResepController extends Controller
{
    public function index()
    {
        return Resep::all();
    }

    public function store(Request $request)
    {
        return Resep::create($request->all());
    }

    public function show($id)
    {
        return Resep::find($id);
    }

    public function update(Request $request, $id)
    {
        $resep = Resep::findOrFail($id);
        $resep->update($request->all());
        return $resep;
    }

    public function destroy($id)
    {
        return Resep::destroy($id);
    }
}

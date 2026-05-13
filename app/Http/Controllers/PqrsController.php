<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pqrs;

class PqrsController extends Controller
{
    public function index() {
        $mensajes = Pqrs::all();
        return view('mensajes.index', compact('mensajes'));
    }

    public function store(Request $request) {
        Pqrs::create($request->all());
        return redirect()->route('inicio')->with('success', 'Mensaje enviado correctamente');
    }

    public function edit($id) {
        $mensaje = Pqrs::findOrFail($id);
        return view('mensajes.edit', compact('mensaje'));
    }

    public function update(Request $request, $id) {
        $mensaje = Pqrs::findOrFail($id);
        $mensaje->update($request->all());
        return redirect()->route('mensajes')->with('success', 'Mensaje actualizado');
    }

    public function destroy($id) {
        Pqrs::findOrFail($id)->delete();
        return redirect()->route('mensajes')->with('success', 'Mensaje eliminado');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoriaController extends Controller
{
    public function index() {
        $categorias = Categoria::where('user_id', Auth::id())->get();
        return view("categoria-index", ["categorias"=>$categorias]);
    }

    public function create() {
        return view("categoria-create");
    }

    public function store(Request $request) {
        $categoria = new Categoria();
        $categoria->user_id = Auth::id();
        $categoria->nome = $request->input("nome");
        $categoria->save();
        $categorias = Categoria::where('user_id', Auth::id())->get();
        return view("categoria-index", ["categorias"=>$categorias]);
    }

    public function edit(string $id) {
        $categoria = Categoria::where('user_id', Auth::id())->find($id);
        if(!$categoria) {
            return redirect()->route("categoria.index");
        }
        return view("categoria-edit", ["categoria"=>$categoria]);
    }

    public function update(Request $request, string $id) {
        $categoria = Categoria::where('user_id', Auth::id())->find($id);
        if(!$categoria) {
            return redirect()->route("categoria.index");
        }
        $categoria->nome = $request->input("nome");
        $categoria->save();
        return redirect()->route("categoria.index");
    }
    
    public function destroy(string $id) {
        if(!Categoria::where('user_id', Auth::id())->find($id)->exists()) {
            return redirect()->route("categoria.index");
        }
        Categoria::destroy($id);
        return redirect()->route("categoria.index");
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductosController extends Controller
{
    public function store(Request $request){
        if($request->id !=0){
        $producto = Producto::find($request->id);
            
        }else{
            $producto = new Producto();
        }
        $producto = new Producto();
        $producto->codigo = $request->codigo;
        $producto->descripcion = $request->descripcion;
        $producto->precio = $request->precio;
        $producto->impuesto = $request->impuesto;
        $producto->save();

        return redirect()->route('productos');

    }
    public function create(){
        $producto = new Producto();
        return view('productos.create', compact('producto'));
    }

    public function edit($id){
        $producto = Producto::find($id);
        return view('productos.create', compact('producto'));
    }

    public function index(){
        $productos = Producto::all();
        return view('productos.index',compact('productos'));
    }

    public function destroy($id){
        $productos = Producto::find($id);
        $productos->delete();
        return redirect()->route('productos');
        }
}
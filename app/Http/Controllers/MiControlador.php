<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarea;

class MiControlador extends Controller
{
    public function index()
    {
        return view('saludo', ['mensaje' => '¡Hola mundo!']);
    }

    public function listar()
{
    $tareas = Tarea::all();
    return view('tareas', ['tareas' => $tareas]);
}
}
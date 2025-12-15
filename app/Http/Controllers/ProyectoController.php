<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;

class ProyectoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    public function index(Request $request)
    {
        $proyectos = Proyecto::all();
        $user = ['name' => $request->user, 'id' => $request->id];
        
        // $jwt = $request->attributes->get('jwt');

        // $user = null;
        // if ($jwt) {
        //     $user = [
        //         'id' => $jwt->sub,
        //         'name' => $jwt->name,
        //         'email' => $jwt->email,
        //     ];
        // }
        
        return request()->expectsJson()
            ? response()->json(['success' => true, 'data' => $proyectos], 200)
            : view('proyectos.index', compact('proyectos', 'user'));
    }

    /**
     * Show the form for creating a new resource. 
     * It's only used for web views.
     */
    public function create()
    {
        return view('proyectos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = ['name' => $request->user, 'id' => $request->id];

        $data = $request->validate([
            'nombre' => 'required|string|max:120',
            'fecha_inicio' => 'required|nullable|date',
            'estado' => 'required|integer|in:0,1,2',
            'responsable' => 'nullable|string|max:120',
            'monto' => 'required|integer',
        ]);

        // Laravel ya controla errores si es que no se
        // entregan todos los datos requeridos, pero se controla
        // excepción con fines académicos en el Handler
        /**
         * @see \App\Exceptions\Handler
        */

        // Añadir el usuario actual para insertar un proyecto
        $data['created_by'] = $user['id'];

        $proyecto = Proyecto::create($data);

        return request()->expectsJson()
            ? response()->json(['success' => true, 'data' => $proyecto], 201)
            : redirect('/proyectos')->with('success', 'Proyecto creado correctamente');
    }

    /**
     * Display the specified resource.
     * Se usa la variable de ruta "proyecto" para inyección de modelo automática.
     * https://laravel.com/docs/10.x/routing#route-model-binding
     */
    public function show(Proyecto $proyecto)
    {
        // Método para no romper el Model Binding.
        // Es necesario llamar al id para que se realice el mapeo
        $proyecto->load('creator:id,name');

        // Como se está usando el método Model Binding, no es 
        // necesario retornar un error 404, pero aquí se incluye
        // con fines académicos en el Handler
        /**
         * @see \App\Exceptions\Handler
        */
        
        return request()->expectsJson()
            ? response()->json(['success' => true, 'data' => $proyecto], 200)
            : view('proyectos.show', compact('proyecto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Proyecto $proyecto)
    {
        return view('proyectos.edit', ['proyecto' => $proyecto]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Proyecto $proyecto)
    {
        $data = $request->validate([
            'nombre' => 'sometimes|required|string|max:120',
            'fecha_inicio' => 'nullable|date',
            'estado' => 'sometimes|required|integer|in:0,1,2',
            'responsable' => 'nullable|string|max:120',
            'monto' => 'sometimes|required|integer',
        ]);

        // Como se está usando el método Model Binding, no es 
        // necesario retornar un error 404, pero aquí se incluye
        // con fines académicos en el Handler
        /**
         * @see \App\Exceptions\Handler
        */

        $proyecto->update($data);

        $changes = $proyecto->getChanges();

        return request()->expectsJson()
            ? response()->json([
                'success' => true,
                'message' => "Proyecto con id $proyecto->id actualizado correctamente",
                // 'data' => $proyecto,
                'updated_fields' => $changes,
            ], 200)
            : redirect('/proyectos')->with('success', 'Proyecto actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Proyecto $proyecto)
    {
        $proyecto->delete();

        return request()->expectsJson()
            ? response()->noContent() // 204 No Content, sin cuerpo
            : redirect('/proyectos')->with('success', 'Proyecto eliminado correctamente');
    }
}

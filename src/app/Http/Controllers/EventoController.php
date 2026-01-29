<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator;

class EventoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $eventos = Evento::all();
        $respuesta = [
            'eventos' => $eventos,
            'status' => 200,
        ];
        return response()->json($respuesta);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'ubicacion' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Datos faltantes o incorrectos',
                'errors' => $validator->errors(),
                'status' => 400,
            ], 400);
        }

        $evento = Evento::create($request->only([
            'titulo',
            'descripcion',
            'fecha_inicio',
            'fecha_fin',
            'ubicacion'
        ]));

        return response()->json([
            'message' => 'Evento creado exitosamente',
            'evento' => $evento,
            'status' => 201,
        ], 201);
        
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Recuperar el recurso especificado por su ID
        $evento = Evento::find($id);

        // Si el recurso no existe, devolver un error 404
        if (!$evento) {
            return response()->json([
                'message' => 'Evento no encontrado',
                'status' => 404,
            ], 404);    
        }

        // Devolver el recurso encontrado
        $respuesta = [
            'evento' => $evento,
            'status' => 200,
        ];
        return response()->json($respuesta);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Reuperar el recurso especificado por su ID
        $evento = Evento::find($id);

        // Si el recurso no existe, devolver un error 404
        if (!$evento) {
            return response()->json([
                'message' => 'Evento no encontrado',
                'status' => 404,
            ], 404);
        }
        // Validar los datos entrantes
        $validator = Validator::make($request->all(), [
            'titulo' => 'sometimes|required|string|max:255',
            'descripcion' => 'sometimes|required|string',
            'fecha_inicio' => 'sometimes|required|date',
            'fecha_fin' => 'sometimes|required|date|after_or_equal:fecha_inicio',
            'ubicacion' => 'sometimes|required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Datos faltantes o incorrectos',
                'errors' => $validator->errors(),
                'status' => 400,
            ], 400);
        }

        // Actualizar el recurso con los datos validados
        $evento->update($request->only([
            'titulo',
            'descripcion',
            'fecha_inicio',
            'fecha_fin',
            'ubicacion'
        ]));

        return response()->json([
            'message' => 'Evento actualizado exitosamente',
            'evento' => $evento,
            'status' => 200,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Recuperar el recurso especificado por su ID
        $evento = Evento::find($id);

        // Si el recurso no existe, devolver un error 404
        if (!$evento) {
            return response()->json([
                'message' => 'Evento no encontrado',
                'status' => 404,
            ], 404);
        }

        // Eliminar el recurso
        $evento->delete();

        return response()->json([
            'message' => 'Evento eliminado exitosamente',
            'status' => 200,
        ], 200);
        
    }
}

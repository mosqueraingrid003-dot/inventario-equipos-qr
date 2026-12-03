<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Mantenimiento;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MantenimientoController extends Controller
{
    public function index(Request $request)
    {
        $consulta = Mantenimiento::with(['equipo', 'tecnico']);

        if ($request->filled('equipo_id')) {
            $consulta->where('equipo_id', $request->equipo_id);
        }

        if ($request->filled('tipo')) {
            $consulta->where('tipo', $request->tipo);
        }

        return view('mantenimientos.index', [
            'mantenimientos' => $consulta
                ->orderByDesc('fecha')
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString(),

            'equipos' => Equipo::orderBy('codigo_inventario')->get(),

            'tipos' => Mantenimiento::TIPOS,
        ]);
    }

    public function create(Request $request)
    {
        $mantenimiento = new Mantenimiento([
            'equipo_id' => $request->query('equipo_id'),
            'fecha' => now()->toDateString(),
            'tipo' => 'Preventivo',
        ]);

        return view(
            'mantenimientos.form',
            $this->datosFormulario($mantenimiento)
        );
    }

    public function store(Request $request)
    {
        $datos = $this->validar($request);

        // Cuenta que registra el mantenimiento.
        $datos['user_id'] = $request->user()->id;

        Mantenimiento::create($datos);

        return redirect()
            ->route('equipos.show', $datos['equipo_id'])
            ->with('exito', 'Mantenimiento registrado correctamente.');
    }

    public function edit(Mantenimiento $mantenimiento)
    {
        $mantenimiento->load(['equipo', 'tecnico']);

        $comentarios = $mantenimiento->comentarios()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('mantenimientos.comentarios', [
            'mantenimiento' => $mantenimiento,
            'comentarios' => $comentarios,
        ]);
    }

    public function update(Request $request, Mantenimiento $mantenimiento)
    {
        abort(
            403,
            'El mantenimiento es de solo lectura. Puedes agregar comentarios.'
        );
    }

    public function comentar(Request $request, Mantenimiento $mantenimiento)
    {
        abort_unless(
            $request->user()?->puedeEscribir(),
            403,
            'No tienes permiso para comentar.'
        );

        $datos = $request->validate([
            'autor_nombre' => ['required', 'string', 'max:255'],
            'comentario' => ['required', 'string', 'max:3000'],
        ], [
            'autor_nombre.required' =>
                'Escribe el nombre de quien realiza el comentario.',

            'autor_nombre.string' =>
                'El nombre debe ser un texto.',

            'autor_nombre.max' =>
                'El nombre no puede superar los 255 caracteres.',

            'comentario.required' =>
                'Escribe un comentario antes de publicarlo.',

            'comentario.string' =>
                'El comentario debe ser un texto.',

            'comentario.max' =>
                'El comentario no puede superar los 3000 caracteres.',
        ]);

        $mantenimiento->comentarios()->create([
            'user_id' => $request->user()->id,
            'autor_nombre' => $datos['autor_nombre'],
            'comentario' => $datos['comentario'],
        ]);

        return redirect()
            ->route('mantenimientos.edit', $mantenimiento)
            ->with('exito', 'Comentario publicado correctamente.');
    }

    public function destroy(Mantenimiento $mantenimiento)
    {
        if ($mantenimiento->comentarios()->exists()) {
            return redirect()
                ->route('mantenimientos.edit', $mantenimiento)
                ->with(
                    'error',
                    'No se puede eliminar un mantenimiento que tiene comentarios.'
                );
        }

        $equipoId = $mantenimiento->equipo_id;

        $mantenimiento->delete();

        return redirect()
            ->route('equipos.show', $equipoId)
            ->with('exito', 'Mantenimiento eliminado.');
    }

    private function datosFormulario(Mantenimiento $mantenimiento): array
    {
        return [
            'mantenimiento' => $mantenimiento,

            'equipos' => Equipo::orderBy('codigo_inventario')->get(),

            'tipos' => Mantenimiento::TIPOS,

            'tecnicos' => User::where('activo', true)
                ->whereHas('role', function ($consulta) {
                    $consulta->where('nombre', 'Técnico');
                })
                ->orderBy('name')
                ->get(),
        ];
    }

    private function validar(Request $request): array
    {
        $idsTecnicos = User::where('activo', true)
            ->whereHas('role', function ($consulta) {
                $consulta->where('nombre', 'Técnico');
            })
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->all();

        $opcionesPermitidas = array_merge($idsTecnicos, ['externo']);

        $seleccion = $request->input('tecnico_seleccion');

        $esInterno = is_string($seleccion)
            && in_array($seleccion, $idsTecnicos, true);

        $datos = $request->validate([
            'equipo_id' => ['required', 'exists:equipos,id'],

            'fecha' => ['required', 'date', 'before_or_equal:today'],

            'tipo' => [
                'required',
                Rule::in(Mantenimiento::TIPOS),
            ],

            'tecnico_seleccion' => [
                'required',
                'string',
                Rule::in($opcionesPermitidas),
            ],

            'tecnico_interno' => [
                Rule::excludeIf(! $esInterno),
                Rule::requiredIf($esInterno),
                'nullable',
                'string',
                'max:120',
            ],

            'tecnico_externo' => [
                'exclude_unless:tecnico_seleccion,externo',
                'required_if:tecnico_seleccion,externo',
                'string',
                'max:120',
            ],

            'descripcion' => ['required', 'string'],

            'costo' => ['nullable', 'numeric', 'min:0'],
        ], [
            'tecnico_seleccion.required' =>
                'Selecciona quién realizó el mantenimiento.',

            'tecnico_seleccion.in' =>
                'Selecciona un técnico activo o la opción Técnico externo.',

            'tecnico_interno.required' =>
                'Escribe el nombre completo del técnico interno.',

            'tecnico_interno.max' =>
                'El nombre del técnico interno no puede superar los 120 caracteres.',

            'tecnico_externo.required_if' =>
                'Escribe el nombre completo del técnico externo.',

            'tecnico_externo.max' =>
                'El nombre del técnico externo no puede superar los 120 caracteres.',
        ]);

        $nombreResponsable = trim(
            $datos['tecnico_seleccion'] === 'externo'
                ? $datos['tecnico_externo']
                : $datos['tecnico_interno']
        );

        validator([
            'responsable_mantenimiento' => $nombreResponsable,
        ], [
            'responsable_mantenimiento' => [
                'required',
                'string',
                'max:120',
            ],
        ], [
            'responsable_mantenimiento.required' =>
                'Debes indicar quién realizó el mantenimiento.',

            'responsable_mantenimiento.max' =>
                'El nombre del técnico no puede superar los 120 caracteres.',
        ])->validate();

        unset(
            $datos['tecnico_seleccion'],
            $datos['tecnico_interno'],
            $datos['tecnico_externo']
        );

        $datos['responsable_mantenimiento'] = $nombreResponsable;
        $datos['es_falla'] = $request->boolean('es_falla');
        $datos['costo'] = $datos['costo'] ?? 0;

        return $datos;
    }
}
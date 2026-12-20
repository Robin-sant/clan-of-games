<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Machine;
use Illuminate\Support\Facades\DB;

class MachineController extends Controller
{
    public function index()
    {
        $machines = Machine::query()->orderByRaw('CAST(SUBSTRING_INDEX(name, "-", -1) AS UNSIGNED) ASC')
            ->orderBy('name', 'asc')
            ->get();
        $total = Machine::count();
        $available = Machine::where('status', 'available')->count();
        $occupied = Machine::where('status', 'occupied')->count();
        $maintenance = Machine::where('status', 'maintenance')->count();

        return view('machines.index', compact(
            'machines',
            'total',
            'available',
            'occupied',
            'maintenance'
        ));
    }
    public function create()
    {
        return view('machines.create');
    }
    public function store(Request $request)
    {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:80', 'unique:machines,name'],
        'machine_type' => ['required', 'in:PS5,PlayStation,Xbox,Nintendo,Otro'],
        'hourly_rate' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
        'status' => ['required', 'in:available,maintenance'],
        'notes' => ['nullable', 'string', 'max:255'],
    ]);

    Machine::create($validated);

    return redirect()
        ->route('machines.index')->with('success', 'Máquina registrada correctamente.');
    } 


public function edit(Machine $machine)
{
    if ($machine->status === 'occupied') {
        return redirect()
            ->route('machines.index')
            ->with('error', 'No puedes editar una máquina que tiene una sesión activa.');
    }

    return view('machines.edit', compact('machine'));
}

public function update(Request $request, Machine $machine)
{
    if ($machine->status === 'occupied') {
        return redirect()
            ->route('machines.index')
            ->with('error', 'No puedes modificar una máquina que tiene una sesión activa.');
    }

    $validated = $request->validate([
        'name' => [
            'required',
            'string',
            'max:80',
            'unique:machines,name,' . $machine->id,
        ],
        'machine_type' => ['required', 'in:PS5,PlayStation,Xbox,Nintendo,Otro'],
        'hourly_rate' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
        'status' => ['required', 'in:available,maintenance'],
        'notes' => ['nullable', 'string', 'max:255'],
    ]);

    $machine->update($validated);

    return redirect()
        ->route('machines.index')
        ->with('success', 'Máquina actualizada correctamente.');
    }

public function maintenance(Machine $machine)
{
    // Comprobar si tiene una sesión activa
    $hasActiveSession = DB::table('sessions')
        ->where('machine_id', $machine->id)
        ->where('status', 'active')
        ->exists();

    if ($hasActiveSession) {
        return redirect()
            ->route('machines.index')
            ->with('error', 'No puedes enviar a mantenimiento una máquina con una sesión activa.');
    }

    if ($machine->status === 'maintenance') {
        return redirect()
            ->route('machines.index')
            ->with('error', 'Esta máquina ya está en mantenimiento.');
    }

    $machine->update([
        'status' => 'maintenance'
    ]);

    return redirect()
        ->route('machines.index')
        ->with('success', 'Máquina enviada a mantenimiento correctamente.');
}


public function available(Machine $machine)
{
    if ($machine->status !== 'maintenance') {
        return redirect()
            ->route('machines.index')
            ->with('error', 'La máquina no se encuentra en mantenimiento.');
    }

    $machine->update([
        'status' => 'available'
    ]);

    return redirect()
        ->route('machines.index')
        ->with('success', 'La máquina está disponible nuevamente.');
    }
      
}

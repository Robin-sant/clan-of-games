<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TariffSettingController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(
            Auth::check() && in_array(Auth::user()->role, [
                'admin',
                'administrador',
                'administrator',
            ]),
            403,
            'Solo el administrador puede modificar las tarifas.'
        );
    }

    public function index()
    {
        $this->authorizeAdmin();

        $types = ['PS5', 'PlayStation', 'Xbox', 'Nintendo', 'Otro'];

        $tariffs = Machine::query()
            ->select('machine_type', DB::raw('COUNT(*) as total'))
            ->selectRaw('MIN(hourly_rate) as min_rate')
            ->selectRaw('MAX(hourly_rate) as max_rate')
            ->groupBy('machine_type')
            ->orderBy('machine_type')
            ->get();

        $machines = Machine::orderBy('name')->get();

        return view('settings.tariffs.index', compact(
            'types',
            'tariffs',
            'machines'
        ));
    }

    public function update(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'machine_id' => ['nullable', 'integer', 'exists:machines,id'],
            'machine_type' => ['nullable', 'in:PS5,PlayStation,Xbox,Nintendo,Otro'],
            'hourly_rate' => [
                'required',
                'numeric',
                'min:0',
                'max:99999999.99',
            ],
        ]);

        // Actualización individual
        if (!empty($validated['machine_id'])) {

            DB::transaction(function () use ($validated) {

                $machine = Machine::whereKey($validated['machine_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($machine->status === 'occupied') {
                    throw ValidationException::withMessages([
                        'machine_id' => 'No puedes cambiar la tarifa de una máquina con sesión activa.',
                    ]);
                }

                $machine->update([
                    'hourly_rate' => $validated['hourly_rate'],
                ]);
            });

            return redirect()
                ->route('tariff-settings.index')
                ->with('success', 'Tarifa individual actualizada correctamente.');
        }

        // Actualización general por tipo
        if (empty($validated['machine_type'])) {
            throw ValidationException::withMessages([
                'machine_type' => 'Selecciona un tipo de máquina.',
            ]);
        }

        $updated = DB::transaction(function () use ($validated) {

            $machines = Machine::where('machine_type', $validated['machine_type'])
                ->where('status', '<>', 'occupied')
                ->lockForUpdate()
                ->get();

            foreach ($machines as $machine) {
                $machine->update([
                    'hourly_rate' => $validated['hourly_rate'],
                ]);
            }

            return $machines->count();
        });

        return redirect()
            ->route('tariff-settings.index')
            ->with(
                'success',
                "Tarifa general actualizada. Se modificaron {$updated} máquinas. Las ocupadas no fueron modificadas."
            );
    }
}

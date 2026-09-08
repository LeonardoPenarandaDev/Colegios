<?php

namespace App\Http\Controllers\Financiero;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Nomina;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NominaController extends Controller
{
    public function index(): View
    {
        return view('financiero.egresos.nomina', [
            'nominas' => Nomina::with('user')->orderByDesc('anio')->orderByDesc('mes')->get(),
            'usuarios' => User::whereIn('role', [UserRole::Directivo, UserRole::Administrativo, UserRole::Docente])->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'mes' => ['required', 'integer', 'min:1', 'max:12'],
            'anio' => ['required', 'integer'],
            'salario_base' => ['required', 'numeric', 'min:0'],
            'deducciones' => ['nullable', 'numeric', 'min:0'],
        ]);

        $validated['deducciones'] = $validated['deducciones'] ?? 0;

        Nomina::updateOrCreate(
            ['user_id' => $validated['user_id'], 'mes' => $validated['mes'], 'anio' => $validated['anio']],
            ['salario_base' => $validated['salario_base'], 'deducciones' => $validated['deducciones']]
        );

        return back()->with('status', 'Nómina registrada correctamente.');
    }

    public function marcarPagada(Request $request, Nomina $nomina): RedirectResponse
    {
        $nomina->update(['estado' => 'Pagada', 'fecha_pago' => now()->format('Y-m-d')]);

        return back()->with('status', 'Nómina marcada como pagada.');
    }

    public function destroy(Nomina $nomina): RedirectResponse
    {
        $nomina->delete();

        return back()->with('status', 'Registro de nómina eliminado.');
    }
}

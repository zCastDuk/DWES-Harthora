<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVisitRequest;
use App\Models\Visit;
use Illuminate\Auth\Access\Gate;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VisitController extends Controller
{
    /*
     *  Ver las visitas activas del cliente
     */
    public function index(Request $request) : view
    {
        $user = $request->user();

        if($user->type === 'client'){
            $visits = $user->client->visits()
                    ->with('property.zone')
                    ->orderBy('date')->orderBy('time_slot')
                    ->get();

            return view('client.visits',  ['visits' => $visits]);
        }else if ($user->roles() === 'commercial'){
            $visits = $user->agent->visits()
                ->with('property.zone')
                ->orderBy('date')->orderBy('time_slot')
                ->get();
            return view('commercial.visits',  ['visits' => $visits]);
        }
        abort(403);
    }

    /*
     * Crea la visita como 'pending'
     */
    public function store(Request $request, Property $property): RedirectResponse
    {
        Gate::authorize('create', [Visit::class, $property]);

        $data = $request->validate();

        Visit::create([
            'date' => $data['date'],
            'time_slot' => $data['time_slot'],
            'property_id' => $property->id,
            'agent_id' => $property->agent_id,
            'client_id' => request()->user()->client->id,
            'status' => 'pending',
        ]);

        return back()->with('status', 'Visita concertada correctamente.');
    }

    /*
     * Aplaza la visita
     */
    public function update(StoreVisitRequest $request, Visit $visit): RedirectResponse
    {
        Gate::authorize('update', $visit);

        $visit = $request->validated();

        $visit->update([
            'date' => $visit['date'],
            'time_slot' => $visit['time_slot'],
            'status' => $request->user()->type === 'client' ? 'pending' : 'confirmed',
        ]);
        return back()->with('status', 'Visita actualizada correctamente.');
    }

    /*
     * Elimina la visita
     */
    public function destroy(Visit $visit) : RedirectResponse
    {
        Gate::authorize('cancel', $visit);

        Gate::authorize('cancel', $visit);

        $visit->delete();

        return back()->with('status', 'Visita cancelada correctamente.');
    }

    /*
     * METODO PARA AGENTE: Agente acepta la visita
     */
    public function accept(Visit $visit): RedirectResponse
    {
        Gate::authorize('confirm', $visit);

        $visit->update(['status' => 'confirmed']);

        return back()->with('status', 'Visita confirmada.');
    }


    /*
     * METODO PARA AGENTE: Agente rechaza la visita
     */
    public function reject(Visit $visit): RedirectResponse
    {
        Gate::authorize('reject', $visit);

        $visit->delete();

        return back()->with('status', 'Visita rechazada.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FavoritesController extends Controller
{
    public function index(Request $request): view
    {
        $favorites = $request->user()->client->favorites()->with('zone')->get()->paginate(12);

        return view('client.favorites',  ['favorites' => $favorites]);
    }
    public function store(Request $request, Property $property): RedirectResponse
    {
        Gate::authorize('mark-favorite', $property);
        $request->user()->client->favorites()->syncWithoutDetaching($property);
        return back();
    }
    public function destroy(Request $request, Property $property): RedirectResponse
    {
        $request->user()->client->favorites()->detach($property->id);
        return back();
    }
}

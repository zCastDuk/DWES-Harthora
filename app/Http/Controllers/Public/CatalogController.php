<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $properties = Property::visibleFor(auth()->user())
            ->with('zone')
            ->latest('published_at')
            ->paginate(10);

        $favorites = $request->user()?->client?->favorites()->pluck('properties.id')->all() ?? [];

        return view('properties.index', [
            'properties' => $properties,
            'favorites' => $favorites,
        ]);
    }

    public function show(Property $property): View
    {
        Gate::authorize('view', $property);
        $property->load(['zone', 'features']);
        return view('properties.show', ['property' => $property]);
    }

    //Falta metodo descarga pdf
}

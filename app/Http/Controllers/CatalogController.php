<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(): View
    {
        $properties = Property::with('zone')
            ->latest('published_at')
            ->paginate(12);

        return view('catalogo.index', ['properties' => $properties]);
    }

    public function show(Property $property): View
    {
        $property->load(['zone', 'features']);
        Gate::authorize('view', $property);
        return view('catalogo.show', ['property' => $property]);
    }
}

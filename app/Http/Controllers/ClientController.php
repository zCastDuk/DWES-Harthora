<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Sale;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(): View
    {


        return view('client.index');
    }

    public function favorites(): View
    {
        $favorites = request()->user()->favorites;
        return view('client.favorites', ['favorites' => $favorites]);
    }

    public function storeFavorite(Property $property): View
    {

        return redirect()->route('client.index');
    }

    public function destroyFavorite(Property $property): View
    {

        return redirect()->route('client.index');
    }
}

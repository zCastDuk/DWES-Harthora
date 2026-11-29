<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function show(Request $request): view
    {
        $user = $request->user();

        if ($user->type === 'client') {
            $user->load('client');
        } else {
            $user->load('agent');
        }

        return view('profile.show', ['user' => $user]);
    }

    public function edit(Request $request): View
    {
        $user = $request->user()->load($request->user()->type === 'client' ? 'client' : 'agent');

        return view('profile.edit', ['user' => $user]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        DB::transaction(function () use ($user, $data) {
            $user->update([
                'name' => $data['name'],
                'last_name' => $data['last_name'],
                'phone' => $data['phone'] ?? null,
            ]);
            if ($user->type === 'client') {
                $user->client()->update([
                    'nif' => strtoupper(trim($data['nif'])),
                    'tax_address' => $data['tax_address'],
                ]);
            }
        });

        return redirect()->route('profile');
    }

}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    /*
     * Muestra todos los usuarios ordenados por apellido
     */
    public function index()
    {
        Gate::authorize('viewAny', User::class);
        $users = User::orderBy('last_name')
            ->get();
        //En el futuro puede cambiarse por with(), para recoger
        // solo los usuarios clientes o agent y no devolver los perfiles management

        return view('user.index', ['users' => $users]);
    }

    /*
     * Muestra el perfil del usuario
     */
    public function show(User $user)
    {
        Gate::authorize('view', $user);
        return view('user.show', ['user' => $user]);
    }

    public function create(User $user)
    {
        //Solo management creará usuarios
    }

    /*
     * Elimina los usuarios y procesa las solicitudes de borrado por parte de los usuarios
     */
    public function destroy(User $user)
    {
        Gate::authorize('delete', $user);

        try {
            $user->delete();
        }catch (QueryException){
            return back()->withErrors(['user' => 'No se puede borrar este usuario']);
        }
        return redirect()->route('users.index')
            ->with('status', 'Usuario eliminado correctamente');
    }

}

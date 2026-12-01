<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        // Lista todos os usuários, exceto o administrador logado
        $users = User::where('id', '!=', auth()->id())->get();

        return view('admin.users', compact('users'));
    }

    public function toggleStatus(User $user)
    {
        // Inverte o status do usuário
        $user->active = !$user->active;
        $user->save();

        return back()->with(
            'update',
            'Status do usuário atualizado!'
        );
    }
}

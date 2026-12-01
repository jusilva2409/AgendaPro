<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Estatísticas do administrador
        if ($user->role === 'admin') {
            $stats = [
                'total_users' => User::count(),
                'active_users' => User::where('active', true)->count(),
                'pending_users' => User::where('active', false)->count(),
            ];
        }

        // Estatísticas da agenda do usuário logado
        $stats['total_contacts'] = $user->contacts()->count();

        $stats['pessoal'] = $user->contacts()
            ->where('type', 'Pessoal')->count();

        $stats['trabalho'] = $user->contacts()
            ->where('type', 'Trabalho')->count();

        $stats['outros'] = $user->contacts()
            ->where('type', 'Outros')->count();

        return view('dashboard', compact('stats'));
    }
}

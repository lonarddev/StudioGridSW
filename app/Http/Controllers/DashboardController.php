<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Total de clientes registados.
        $totalClients = Client::count();

        // Total de projetos ainda não concluídos.
        $activeProjects = Project::whereIn('status', [
            'pending',
            'in_progress',
            'in_review'
        ])->count();

        // Total de projetos concluídos.
        $completedProjects = Project::where('status', 'completed')->count();

        // Obter os cinco projetos mais recentes.
        $recentProjects = Project::with('client')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalClients',
            'activeProjects',
            'completedProjects',
            'recentProjects'
        ));
    }
}

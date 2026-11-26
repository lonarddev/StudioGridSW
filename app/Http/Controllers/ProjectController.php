<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProjectController extends Controller
{
    // Apresentar todos os projetos
    public function index(): View
    {
        $projects = Project::with('client')
            ->latest()
            ->paginate(10);

        return view('projects.index_p', compact('projects'));
    }

    // Apresentar o formulário de criação
    public function create(): View
    {
        $clients = Client::orderBy('name')->get();

        $project = new Project;

        return view('projects.create_p', compact('project', 'clients'));
    }

    // Guardar um novo projeto
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,in_progress,in_review,completed',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('projects', 'public');
        }

        $request->user()->projects()->create($data);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Projeto criado com sucesso!');

    }

    // Apresentar os detalhes de um projeto
    public function show(Project $project): View
    {
        $project->load('client');

        return view('projects.show_p', compact('project'));
    }

    // Apresentar o formulário de edição
    public function edit(Project $project): View
    {
        $this->authorizeProjectManagement($project);

        $clients = Client::orderBy('name')->get();

        return view('projects.edit_p', compact('project', 'clients'));
    }

    // Atualizar os dados de um projeto
    public function update(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeProjectManagement($project);

        $data = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,in_progress,in_review,completed',
        ]);

        if ($request->hasFile('image')) {

            if ($project->image) {
                Storage::disk('public')->delete($project->image);

            }

            $data['image'] = $request->file('image')
                ->store('projects', 'public');

        }

        $project->update($data);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Projeto atualizado com sucesso!');

    }

    // Eliminar um projeto
    public function destroy(Project $project): RedirectResponse
    {
        $this->authorizeProjectManagement($project);

        if ($project->image) {
            Storage::disk('public')->delete($project->image);
        }

        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Projeto eliminado com sucesso!');
    }

    // Verificar se o utilizador pode gerir o projeto
    private function authorizeProjectManagement(Project $project): void
    {
        $user = auth()->user();

        if (
            $user->role !== 'admin' &&
            (int) $project->user_id !== (int) $user->id
        ) {
            abort(403, 'Não tem permissão para gerir este projeto.');
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ClientController extends Controller
{
    // Apresentar todos os clientes
    public function index(): View
    {
        $clients = Client::withCount('projects')
            ->latest()
            ->paginate(10);

        return view('clients.index_c', compact('clients'));
    }

    // Apresentar o formulário de criação
    public function create(): View
    {
        $client = new Client;

        return view('clients.create_c', compact('client'));
    }

    // Guardar um novo cliente
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'industry' => 'nullable|string|max:120',
            'logo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')
                ->store('clients', 'public');
        }

        $request->user()->clients()->create($data);

        return redirect()
            ->route('clients.index')
            ->with('success', 'Cliente criado com sucesso!');
    }

    // Apresentar os detalhes de um cliente
    public function show(Client $client): View
    {
        $client->load('projects');

        return view('clients.show_c', compact('client'));
    }

    // Apresentar o formulário de edição
    public function edit(Client $client): View
    {
        $this->authorizeClientManagement($client);

        return view('clients.edit_c', compact('client'));
    }

    // Atualizar os dados de um cliente
    public function update(Request $request, Client $client): RedirectResponse
    {
        $this->authorizeClientManagement($client);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'industry' => 'nullable|string|max:120',
            'logo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {

            if ($client->logo) {
                Storage::disk('public')->delete($client->logo);
            }

            $data['logo'] = $request->file('logo')
                ->store('clients', 'public');
        }

        $client->update($data);

        return redirect()
            ->route('clients.index')
            ->with('success', 'Cliente atualizado com sucesso!');
    }

    // Eliminar um cliente
    public function destroy(Client $client): RedirectResponse
    {
        if ($client->logo) {
            Storage::disk('public')->delete($client->logo);
        }

        $client->delete();

        return redirect()
            ->route('clients.index')
            ->with('success', 'Cliente eliminado com sucesso!');
    }

    // Verificar se o utilizador pode gerir o cliente
    private function authorizeClientManagement(Client $client): void
    {
        $user = auth()->user();

        if (
            $user->role !== 'admin' &&
            (int) $client->user_id !== (int) $user->id
        ) {
            abort(403, 'Não tem permissão para gerir este cliente.');
        }
    }
}

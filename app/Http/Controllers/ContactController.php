<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Models\Contact;
use App\Services\ContactService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Auth\Access\AuthorizationException;

class ContactController extends Controller
{
    protected ContactService $service;

    public function __construct(ContactService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request): View
    {
        $contacts = $this->service->listAll();

        return view('dashboard-public', compact('contacts'));
    }

    public function show(Contact $contact): View
    {
        $this->requireAuth();
        $this->authorizeUser($contact);

        return view('contacts.show', compact('contact'));
    }

    public function create(): View
    {
        $this->requireAuth();
        return view('contacts.create');
    }

    public function edit(Contact $contact): View
    {
        $this->requireAuth();
        $this->authorizeUser($contact);

        return view('contacts.edit', compact('contact'));
    }

    public function update(UpdateContactRequest $request, Contact $contact): RedirectResponse
    {
        $this->requireAuth();
        $this->authorizeUser($contact);

        $this->service->update($contact, $request->validated());

        return redirect()->route('contacts.index')
            ->with('success', 'Contato atualizado com sucesso.');
    }

    public function store(StoreContactRequest $request): RedirectResponse
    {
        $this->requireAuth();

        $data = $request->validated();
        $data['user_id'] = auth()->id();

        $this->service->create($data);

        return redirect()->route('contacts.index')
            ->with('success', 'Contato criado com sucesso.');
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        $this->requireAuth();
        $this->authorizeUser($contact);

        $this->service->delete($contact);

        return redirect()->route('contacts.index')
            ->with('success', 'Contato removido com sucesso.');
    }

    // helpers

    private function requireAuth(): void
    {
        if (!auth()->check()) {
            throw new AuthorizationException('Você precisa estar logado para realizar esta ação.');
        }
    }

    private function authorizeUser(Contact $contact): void
    {
        if (!is_null($contact->user_id) && $contact->user_id !== auth()->id()) {
            throw new AuthorizationException('Você não tem permissão para acessar este contato.');
        }
    }
}

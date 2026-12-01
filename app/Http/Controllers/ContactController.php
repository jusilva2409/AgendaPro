<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\Models\Contact;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = auth()->user()->contacts();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $contacts = $query->latest()->paginate(10)->withQueryString();

        return view('contacts.index', compact('contacts', 'search'));
    }

    public function create()
    {
        return view('contacts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:20',
            'type' => 'required|in:Pessoal,Trabalho,Outros',
            'notes' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
        ]);

        // Salvar a foto do contato
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('contacts', 'public');
        }

        auth()->user()->contacts()->create($validated);

        return redirect()
            ->route('contacts.index')
            ->with('success', 'Contato cadastrado com sucesso!');
    }

    public function show(Contact $contact)
    {
        abort_unless($contact->user_id === auth()->id(), 403);

        return view('contacts.show', compact('contact'));
    }

    public function edit(Contact $contact)
    {
        abort_unless($contact->user_id === auth()->id(), 403);

        return view('contacts.edit', compact('contact'));
    }

    public function update(Request $request, Contact $contact)
    {
        abort_unless($contact->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:20',
            'type' => 'required|in:Pessoal,Trabalho,Outros',
            'notes' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
        ]);

        // Verificar se uma nova foto foi enviada
        if ($request->hasFile('photo')) {

            // Apagar a foto antiga
            if ($contact->photo) {
                Storage::disk('public')->delete($contact->photo);
            }

            // Salvar a nova foto
            $validated['photo'] = $request->file('photo')
                ->store('contacts', 'public');
        }

        $contact->update($validated);

        return redirect()
            ->route('contacts.index')
            ->with('update', 'Contato atualizado com sucesso!');
    }

    public function destroy(Contact $contact)
    {
        abort_unless($contact->user_id === auth()->id(), 403);

        // Apagar a foto do contato antes de excluí-lo
        if ($contact->photo) {
            Storage::disk('public')->delete($contact->photo);
        }

        $contact->delete();

        return redirect()
            ->route('contacts.index')
            ->with('delete', 'Contato removido com sucesso!');
    }

    // Exportar a agenda em PDF
    public function exportPdf()
    {
        $contacts = auth()->user()->contacts()->latest()->get();

        $pdf = Pdf::loadView('contacts.pdf', compact('contacts'));

        return $pdf->download('minha_agenda.pdf');
    }
}

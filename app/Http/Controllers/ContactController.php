<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Kontak fakultas hanya satu data: menu Kontak langsung membuka form edit.
     */
    public function index(): RedirectResponse
    {
        return redirect()->route('contact.edit', $this->single());
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('contact.edit', $this->single());
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        $contact = $this->single();
        $contact->update($this->payload($request));

        return redirect()
            ->route('contact.edit', $contact)
            ->with('success', 'Kontak berhasil disimpan.');
    }

    public function edit(Contact $contact): View
    {
        return view('pages.contact.edit', compact('contact'));
    }

    public function update(ContactRequest $request, Contact $contact): RedirectResponse
    {
        $contact->update($this->payload($request));

        return redirect()
            ->route('contact.edit', $contact)
            ->with('success', 'Kontak berhasil diperbarui.');
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        return redirect()->route('contact.edit', $contact);
    }

    /** Data kontak tunggal (dibuat kosong bila belum ada). */
    private function single(): Contact
    {
        return Contact::orderBy('id')->first() ?? Contact::create([]);
    }

    /**
     * Kode iframe peta dikirim dalam bentuk base64 (field map_b64) agar tidak
     * diblokir firewall hosting (ModSecurity menolak request berisi tag <iframe>).
     */
    private function payload(ContactRequest $request): array
    {
        $map = $request->map;
        if ($request->filled('map_b64')) {
            $decoded = base64_decode($request->input('map_b64'), true);
            if ($decoded !== false) {
                $map = $decoded;
            }
        } elseif ($request->has('map_b64')) {
            $map = null;
        }

        return [
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'map' => $map,
            'no_wa' => $request->no_wa,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'jam_operasional' => $request->jam_operasional,
        ];
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    /**
     * Simpan pesan dari form kontak (bisa dikirim tamu maupun user login).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:30',
            'subject' => ['required', Rule::in(array_keys(ContactMessage::SUBJECTS))],
            'message' => 'required|string|min:10|max:3000',
            'agree' => 'accepted',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'subject.required' => 'Silakan pilih subjek.',
            'subject.in' => 'Subjek tidak valid.',
            'message.required' => 'Pesan wajib diisi.',
            'message.min' => 'Pesan minimal 10 karakter.',
            'message.max' => 'Pesan maksimal 3000 karakter.',
            'agree.accepted' => 'Anda harus menyetujui kebijakan privasi.',
        ]);

        ContactMessage::create([
            'user_id' => $request->user()?->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
        ]);

        return redirect()->to(route('contact').'#kirim-pesan')
            ->with('success', 'Pesan Anda berhasil dikirim. Kami akan membalas dalam 24 jam.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;

class ContactController extends Controller
{
    // Halaman form publik (Inertia)
    public function form()
    {
        return Inertia::render('frontend/ContactPage');
    }

    // Terima kiriman form publik
    public function store(Request $r)
    {
        $data = $r->validate([
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:150'],
            'phone'   => ['nullable', 'string', 'max:30'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $contact = Contact::create($data);

        // Kirim notifikasi sederhana ke admin (opsional)
        try {
            $admin = env('ADMIN_EMAIL') ?? env('Admin_Email');
            if ($admin) {
                Mail::raw(
                    "Pesan baru dari {$contact->name}\nEmail: {$contact->email}\nHP: {$contact->phone}\n\n{$contact->message}",
                    fn($m) => $m->to($admin)->subject('[Kontak] Pesan baru dari website')
                );
            }
        } catch (\Throwable $e) { /* diamkan di dev */
        }

        return redirect()
            ->route('homepage')
            ->with('success', 'Pesan kamu sudah terkirim ke admin. Terima kasih!');
    }

    // List untuk admin (Blade)
    public function adminIndex()
    {
        $list = Contact::latest()->paginate(20);
        return view('backend.contact.index', compact('list'));
    }

    public function destroy($id)
    {
        Contact::whereKey($id)->delete();
        return back()->with('success', 'Pesan dihapus');
    }
}

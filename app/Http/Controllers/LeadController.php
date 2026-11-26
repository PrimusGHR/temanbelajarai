<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'whatsapp' => ['nullable', 'string', 'max:30', 'required_without:email'],
            'email' => ['nullable', 'email', 'max:150', 'required_without:whatsapp'],
            'age_range' => ['nullable', 'in:<40,40-49,50-59,60+'],
            'website' => ['prohibited'], // jebakan bot (kolom tersembunyi)
        ], [
            'whatsapp.required_without' => 'Isi nomor WhatsApp atau email.',
            'email.required_without' => 'Isi nomor WhatsApp atau email.',
        ]);

        $data['source'] = $request->query('src') ?: 'website';
        unset($data['website']);
        Lead::create($data);

        // Sapa dengan nama depan saja, huruf awal kapital ("PRIMUS GUILLIAME" -> "Primus")
        $firstName = \Illuminate\Support\Str::title(\Illuminate\Support\Str::lower(strtok(trim($data['name']), ' ')));

        return redirect()->to(route('home').'#daftar')
            ->with('lead_ok', 'Terima kasih, '.$firstName.'! Kami akan mengabari Anda saat ebook siap.');
    }
}

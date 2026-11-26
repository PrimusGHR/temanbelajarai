<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\EbookPurchased;
use App\Models\Lead;
use App\Models\Order;
use App\Support\Ebook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $paid = Order::where('status', 'paid');

        return view('admin.dashboard', [
            'leadCount' => Lead::count(),
            'leadsToday' => Lead::whereDate('created_at', today())->count(),
            'paidCount' => (clone $paid)->count(),
            'revenue' => (clone $paid)->sum('amount'),
            'pendingCount' => Order::where('status', 'pending')->count(),
            'checks' => [
                'File PDF ebook sudah diunggah' => Ebook::fileExists(),
                'Kunci Midtrans sudah diisi di .env' => Ebook::paymentConfigured(),
                'Mode penjualan aktif (EBOOK_ON_SALE=true)' => (bool) config('ebook.on_sale'),
                'Midtrans mode produksi (uang sungguhan)' => (bool) config('ebook.midtrans.is_production'),
            ],
            'latestOrders' => Order::latest()->limit(5)->get(),
            'latestLeads' => Lead::latest()->limit(5)->get(),
        ]);
    }

    public function leads()
    {
        return view('admin.leads', ['leads' => Lead::latest()->paginate(50)]);
    }

    public function leadsCsv()
    {
        $filename = 'daftar-minat-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Tanggal', 'Nama', 'WhatsApp', 'Email', 'Usia', 'Sumber']);
            Lead::orderBy('id')->chunk(500, function ($leads) use ($out) {
                foreach ($leads as $l) {
                    fputcsv($out, [$l->created_at->format('Y-m-d H:i'), $l->name, $l->whatsapp, $l->email, $l->age_range, $l->source]);
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function orders(Request $request)
    {
        $query = Order::latest();
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return view('admin.orders', ['orders' => $query->paginate(50)->withQueryString(), 'status' => $status]);
    }

    public function resendEmail(Order $order)
    {
        abort_unless($order->isPaid(), 400);
        Mail::to($order->email)->send(new EbookPurchased($order));
        $order->forceFill(['mail_sent_at' => now()])->save();

        return back()->with('ok', 'Email unduhan dikirim ulang ke '.$order->email.'.');
    }

    public function ebook()
    {
        $path = config('ebook.file');

        return view('admin.ebook', [
            'exists' => Ebook::fileExists(),
            'size' => Ebook::fileExists() ? Storage::disk('local')->size($path) : 0,
            'updated' => Ebook::fileExists() ? Storage::disk('local')->lastModified($path) : null,
        ]);
    }

    public function uploadEbook(Request $request)
    {
        $request->validate([
            'pdf' => ['required', 'file', 'mimes:pdf', 'max:51200'], // maks 50 MB
        ], [
            'pdf.mimes' => 'File harus berformat PDF.',
            'pdf.max' => 'Ukuran file maksimal 50 MB.',
        ]);

        $request->file('pdf')->storeAs(dirname(config('ebook.file')), basename(config('ebook.file')), 'local');

        return back()->with('ok', 'File ebook berhasil diunggah.');
    }
}

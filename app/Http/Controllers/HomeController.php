<?php

namespace App\Http\Controllers;

use App\Support\Ebook;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'canSell' => Ebook::canSell(),
            'price' => Ebook::rupiah(config('ebook.price')),
        ]);
    }

    public function terms()
    {
        return view('legal.terms');
    }

    public function privacy()
    {
        return view('legal.privacy');
    }
}

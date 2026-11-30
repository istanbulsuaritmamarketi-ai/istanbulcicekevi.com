<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class LegalController extends Controller
{
    public function distanceSales(): View
    {
        return view('legal.distance-sales');
    }

    public function preInformation(): View
    {
        return view('legal.pre-information');
    }

    public function kvkk(): View
    {
        return view('legal.kvkk');
    }

    public function deliveryReturns(): View
    {
        return view('legal.delivery-returns');
    }
}

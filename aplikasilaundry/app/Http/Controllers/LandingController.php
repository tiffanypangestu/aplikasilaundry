<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $services = Service::active()->orderBy('price')->get();
        return view('customer.landing', compact('services'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\InstagramReel;
use App\Services\ServiceCatalog;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(ServiceCatalog $serviceCatalog): View
    {
        return view('pages.home', [
            'instagramReels' => InstagramReel::active()->ordered()->get(),
            'servicesPayload' => $serviceCatalog->frontendPayload(),
        ]);
    }
}

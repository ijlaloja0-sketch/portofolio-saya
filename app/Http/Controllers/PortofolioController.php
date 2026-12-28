<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PortofolioController extends Controller
{
    /**
     * Tampilkan halaman utama portofolio Roja Ijlal.
     */
    public function index(): View
    {
        return view('portofolio', [
            'meta' => config('portofolio.meta'),
            'profile' => config('portofolio.profile'),
            'nav' => config('portofolio.nav'),
            'ticker' => config('portofolio.ticker'),
            'marquee' => config('portofolio.marquee'),
            'education' => config('portofolio.education'),
            'hiking' => config('portofolio.hiking'),
            'activities' => config('portofolio.activities'),
            'socials' => config('portofolio.socials'),
        ]);
    }
}

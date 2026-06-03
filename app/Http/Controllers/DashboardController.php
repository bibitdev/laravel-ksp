<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService
    ) {}

    /**
     * Tampilkan halaman dashboard utama.
     */
    public function index(): View
    {
        $data = $this->dashboardService->getDashboardData();

        return view('dashboard.index', $data);
    }
}

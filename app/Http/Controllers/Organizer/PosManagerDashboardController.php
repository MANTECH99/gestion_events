<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * Tableau de bord du gérant point de vente : statistiques agrégées
 * des points de vente rattachés à son organisateur.
 */
class PosManagerDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $pointsOfSale = User::query()
            ->where('role', User::ROLE_USER)
            ->where('organizer_id', $user->organizerScopeId())
            ->withSum('posSales as tickets_sold_sum', 'quantity')
            ->withSum('posSales as revenue_sum', 'total_amount')
            ->withCount('posSales as operations_count')
            ->get()
            ->sortByDesc('revenue_sum')
            ->values();

        $summary = [
            'points_of_sale' => $pointsOfSale->count(),
            'tickets' => (int) $pointsOfSale->sum('tickets_sold_sum'),
            'revenue' => (int) $pointsOfSale->sum('revenue_sum'),
            'operations' => (int) $pointsOfSale->sum('operations_count'),
        ];

        return view('organizer.posmanager.dashboard', [
            'summary' => $summary,
            'pointsOfSale' => $pointsOfSale,
        ]);
    }
}

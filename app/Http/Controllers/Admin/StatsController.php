<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\Car;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    public function index()
    {
        return view('admin.stats.index');
    }

    public function data()
    {
        // Revenus par mois (12 derniers mois)
        $revenueByMonth = Rental::whereIn('status', ['confirmed','completed'])
            ->where('payment_status', 'paid')
            ->select(DB::raw((DB::getDriverName() === 'sqlite' ? "strftime('%Y-%m', created_at)" : "DATE_FORMAT(created_at, '%Y-%m')") . ' as month'))
            ->groupBy('month')
            ->orderBy('month')
            ->limit(12)
            ->get();

        // Top 5 voitures les plus rentables
        $topCars = Car::withSum(['rentals as total_revenue' => function($q) {
                $q->whereIn('status', ['confirmed','completed']);
            }], 'total_price')
            ->withCount('rentals')
            ->orderByDesc('total_revenue')
            ->take(5)->get();

        // Top 5 clients
        $topClients = User::where('role', 'client')
            ->withCount('rentals')
            ->withSum(['rentals as total_spent' => function($q) {
                $q->whereIn('status', ['confirmed','completed']);
            }], 'total_price')
            ->orderByDesc('total_spent')
            ->take(5)->get();

        // Taux occupation flotte
        $totalCars    = Car::count();
        $rentedNow    = Rental::where('status', 'active')->distinct('car_id')->count('car_id');
        $occupancyRate = $totalCars > 0 ? round(($rentedNow / $totalCars) * 100) : 0;

        // Réservations par statut
        $rentalsByStatus = Rental::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')->get();

        return response()->json([
            'revenue_by_month'  => $revenueByMonth,
            'top_cars'          => $topCars,
            'top_clients'       => $topClients,
            'occupancy_rate'    => $occupancyRate,
            'rentals_by_status' => $rentalsByStatus,
            'total_revenue'     => Rental::whereIn('status',['confirmed','completed'])->sum('total_price'),
            'total_rentals'     => Rental::count(),
            'total_clients'     => User::where('role','client')->count(),
        ]);
    }
}
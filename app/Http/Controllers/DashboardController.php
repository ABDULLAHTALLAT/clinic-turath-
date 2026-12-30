<?php

namespace App\Http\Controllers;

use App\Models\{Appointment, ClinicNotification, InventoryItem, Invoice, MedicalRecord, Patient, Prescription, SupplyRequest};
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\{Cache, DB};

class DashboardController extends Controller
{
    public function index()
    {
        $today = today()->toDateString();

        $stats = [
            'patients_today' => Appointment::where('date', $today)->count(),
            'upcoming'       => Appointment::where('date', '>', $today)->whereIn('status', ['pending', 'confirmed'])->count(),
            'reports'        => MedicalRecord::where('visit_date', $today)->count(),
            'supply'         => SupplyRequest::where('status', 'pending')->count(),
            'patients'       => Patient::count(),
            'revenue'        => Invoice::where('date', '>=', today()->startOfMonth()->toDateString())->sum('paid'),
            'low_stock'      => InventoryItem::whereColumn('quantity', '<=', 'min_quantity')->count(),
            'unpaid'         => Invoice::where('status', '!=', 'paid')->count(),
        ];

        $todayAppointments = Appointment::with(['patient:id,name,code', 'doctor:id,name'])
            ->where('date', $today)->orderBy('time')->get();

        $charts = Cache::remember('dash.charts.'.clinic_id().'.'.app()->getLocale(), 120, function () {
            $months = collect(range(5, 0))->map(fn ($i) => today()->startOfMonth()->subMonths($i));
            $paid = Invoice::where('date', '>=', $months->first()->toDateString())->get(['date', 'paid'])
                ->groupBy(fn ($i) => substr($i->date, 0, 7))->map->sum('paid');

            $days = collect(range(6, 0))->map(fn ($i) => today()->subDays($i));
            $perDay = DB::table('appointments')->where('clinic_id', clinic_id())->where('date', '>=', $days->first()->toDateString())
                ->selectRaw('date, count(*) c')->groupBy('date')->pluck('c', 'date');

            $status = DB::table('appointments')->where('clinic_id', clinic_id())
                ->whereBetween('date', [today()->startOfMonth()->toDateString(), today()->endOfMonth()->toDateString()])
                ->selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status');

            return [
                'revenue' => ['labels' => $months->map(fn ($m) => $m->locale(app()->getLocale())->translatedFormat('F'))->all(),
                              'data' => $months->map(fn ($m) => (float) ($paid[$m->format('Y-m')] ?? 0))->all()],
                'days'    => ['labels' => $days->map(fn ($d) => $d->locale(app()->getLocale())->translatedFormat('D'))->all(),
                              'data' => $days->map(fn ($d) => (int) ($perDay[$d->toDateString()] ?? 0))->all()],
                'status'  => ['labels' => collect($status)->keys()->map(fn ($k) => t(config("clinic.status.$k.0", $k)))->all(),
                              'data' => collect($status)->values()->all()],
            ];
        });

        $calendarDays = DB::table('appointments')->where('clinic_id', clinic_id())
            ->whereBetween('date', [today()->subMonths(2)->startOfMonth()->toDateString(), today()->addMonths(4)->endOfMonth()->toDateString()])
            ->selectRaw('date, count(*) c')->groupBy('date')->pluck('c', 'date');

        $lowStock = InventoryItem::whereColumn('quantity', '<=', 'min_quantity')->orderBy('quantity')->limit(5)->get();
        $notifications = ClinicNotification::latest('id')->limit(5)->get();

        return view('dashboard', compact('stats', 'todayAppointments', 'charts', 'calendarDays', 'lowStock', 'notifications'));
    }
}

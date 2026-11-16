<?php

namespace App\Http\Controllers;

use App\Models\{Appointment, Doctor, InventoryItem, Patient};
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $r)
    {
        $q = trim((string) $r->q);
        $res = ['patients' => collect(), 'doctors' => collect(), 'appointments' => collect(), 'items' => collect()];

        if (mb_strlen($q) >= 2) {
            $res['patients'] = Patient::where('name', 'like', "%$q%")->orWhere('phone', 'like', "%$q%")->orWhere('code', 'like', "%$q%")->limit(10)->get();
            $res['doctors'] = Doctor::where('name', 'like', "%$q%")->orWhere('specialty', 'like', "%$q%")->limit(10)->get();
            $res['items'] = InventoryItem::where('name', 'like', "%$q%")->limit(10)->get();
            $res['appointments'] = Appointment::with(['patient:id,name', 'doctor:id,name'])->whereHas('patient', fn ($p) => $p->where('name', 'like', "%$q%"))->latest('date')->limit(10)->get();
        }

        return view('search.index', compact('q', 'res'));
    }
}

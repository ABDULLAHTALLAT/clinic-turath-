<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditController extends Controller
{
    public function __invoke(Request $r)
    {
        $logs = AuditLog::query()
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('user_name', 'like', "%$s%")->orWhere('label', 'like', "%$s%")))
            ->latest('id')->paginate(30)->withQueryString();

        return view('audit.index', compact('logs'));
    }
}

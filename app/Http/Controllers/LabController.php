<?php

namespace App\Http\Controllers;

use App\Models\Lab;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** إدارة معامل التحاليل: كل معمل له رابط سري يرفع منه النتائج. */
class LabController extends Controller
{
    public function index()
    {
        return view('labs.index', ['labs' => Lab::latest('id')->get()]);
    }

    public function store(Request $r)
    {
        Lab::create($r->validate(['name' => 'required|string|max:100']) + ['token' => Str::random(48), 'active' => true]);

        return back()->with('success', t('تمت إضافة المعمل'));
    }

    public function toggle(Lab $lab)
    {
        $lab->update(['active' => ! $lab->active]);

        return back()->with('success', t('تم الحفظ'));
    }

    public function renew(Lab $lab)
    {
        $lab->update(['token' => Str::random(48)]);

        return back()->with('success', t('تم تغيير الرابط'));
    }
}

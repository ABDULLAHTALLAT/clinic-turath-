<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::withCount(['appointments', 'appointments as today_count' => fn ($q) => $q->where('date', today()->toDateString())])->orderBy('name')->get();

        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        return view('doctors.form', ['doctor' => new Doctor(['work_days' => ['6', '0', '1', '2', '3'], 'active' => true])]);
    }

    public function store(Request $r)
    {
        Doctor::create($this->data($r));

        return redirect()->route('doctors.index')->with('success', t('تمت إضافة الطبيب'));
    }

    public function edit(Doctor $doctor)
    {
        return view('doctors.form', compact('doctor'));
    }

    public function update(Request $r, Doctor $doctor)
    {
        $doctor->update($this->data($r));

        return redirect()->route('doctors.index')->with('success', t('تم تحديث بيانات الطبيب'));
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();

        return redirect()->route('doctors.index')->with('success', t('تم حذف الطبيب'));
    }

    private function data(Request $r): array
    {
        $d = $r->validate([
            'name' => 'required|string|max:150',
            'specialty' => 'nullable|string|max:150',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
            'fee' => 'required|numeric|min:0',
            'start_time' => 'required',
            'end_time' => 'required',
            'work_days' => 'nullable|array',
            'bio' => 'nullable|string',
        ]);
        $d['work_days'] = array_values($r->input('work_days', []));
        $d['active'] = $r->boolean('active');

        return $d;
    }
}

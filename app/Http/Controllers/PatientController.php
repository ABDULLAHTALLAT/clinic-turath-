<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $r)
    {
        $q = trim((string) $r->q);
        $patients = Patient::query()
            ->when($q, fn ($x) => $x->where(fn ($w) => $w->where('name', 'like', "%$q%")->orWhere('phone', 'like', "%$q%")->orWhere('code', 'like', "%$q%")))
            ->when($r->gender, fn ($x, $g) => $x->where('gender', $g))
            ->withMax(['appointments as last_visit' => fn ($x) => $x->where('date', '<=', today()->toDateString())->where('status', '!=', 'cancelled')], 'date')
            ->with(['appointments' => fn ($x) => $x->where('date', '>=', today()->toDateString())->where('status', '!=', 'cancelled')->orderBy('date')->orderBy('time')])
            ->latest('id')->paginate(12)->withQueryString();

        return view('patients.index', compact('patients'));
    }

    public function calendar(Request $r, Patient $patient)
    {
        $m = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) $r->m) ? $r->m : now()->format('Y-m');
        $month = \Carbon\Carbon::createFromFormat('Y-m-d', $m.'-01')->startOfDay();
        $all = $patient->appointments()->with('doctor:id,name')->orderByDesc('date')->orderByDesc('time')->get();
        $byDay = $all->sortBy('time')->groupBy(fn ($a) => substr((string) $a->date, 0, 10));

        return view('patients.calendar', compact('patient', 'month', 'all', 'byDay'));
    }

    public function papers(Patient $patient)
    {
        $patient->load(['prescriptions' => fn ($q) => $q->latest('date'), 'files' => fn ($q) => $q->latest('id')]);

        return view('patients.papers', compact('patient'));
    }

    public function create()
    {
        return view('patients.form', ['patient' => new Patient]);
    }

    public function store(Request $r)
    {
        $data = $r->validate($this->rules()) + ['whatsapp_opt_out' => $r->boolean('whatsapp_opt_out')];
        $data['code'] = Patient::nextCode();
        $p = Patient::create($data);

        return redirect()->route('patients.show', $p)->with('success', t('تمت إضافة المريض بنجاح'));
    }

    public function show(Patient $patient)
    {
        $patient->load([
            'appointments' => fn ($q) => $q->with('doctor:id,name')->latest('date')->limit(15),
            'records' => fn ($q) => $q->with('doctor:id,name')->latest('visit_date')->limit(15),
            'prescriptions' => fn ($q) => $q->withCount('items')->latest('date')->limit(15),
            'invoices' => fn ($q) => $q->latest('date')->limit(15),
        ]);

        // نص الرسالة الجاهزة: أقرب موعد قادم غير ملغي
        $next = $patient->appointments()->where('date', '>=', today()->toDateString())->where('status', '!=', 'cancelled')->orderBy('date')->orderBy('time')->first();
        $waText = $next ? t('أهلاً ').$patient->name.t('، موعدك في ').setting('clinic_name').t(' يوم ').\Carbon\Carbon::parse($next->date)->format('Y-m-d').t(' الساعة ').substr((string) $next->time, 0, 5) : '';

        return view('patients.show', compact('patient', 'waText'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.form', compact('patient'));
    }

    public function update(Request $r, Patient $patient)
    {
        $patient->update($r->validate($this->rules()) + ['whatsapp_opt_out' => $r->boolean('whatsapp_opt_out')]);

        return redirect()->route('patients.show', $patient)->with('success', t('تم تحديث بيانات المريض'));
    }

    public function destroy(Patient $patient)
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);
        $patient->delete();

        return redirect()->route('patients.index')->with('success', t('تم حذف المريض'));
    }

    public function export()
    {
        $rows = Patient::orderBy('id')->get(['code', 'name', 'gender', 'birth_date', 'phone', 'email', 'address', 'blood_type']);

        return response()->streamDownload(function () use ($rows) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF");
            fputcsv($f, [t('الكود'), t('الاسم'), t('النوع'), t('تاريخ الميلاد'), t('الهاتف'), t('البريد'), t('العنوان'), t('فصيلة الدم')]);
            foreach ($rows as $row) {
                fputcsv($f, [$row->code, $row->name, $row->gender === 'male' ? t('ذكر') : t('أنثى'), $row->birth_date, $row->phone, $row->email, $row->address, $row->blood_type]);
            }
            fclose($f);
        }, 'patients-'.date('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'gender' => 'required|in:male,female',
            'birth_date' => 'nullable|date|before_or_equal:today',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
            'address' => 'nullable|string|max:255',
            'blood_type' => 'nullable|string|max:5',
            'emergency_contact' => 'nullable|string|max:100',
            'allergies' => 'nullable|string',
            'chronic_diseases' => 'nullable|string',
            'notes' => 'nullable|string',
        ];
    }
}

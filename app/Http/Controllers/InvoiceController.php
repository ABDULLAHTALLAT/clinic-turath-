<?php

namespace App\Http\Controllers;

use App\Models\{Appointment, ClinicNotification, Invoice, Patient};
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $r)
    {
        $base = Invoice::query()
            ->when($r->status, fn ($q, $s) => $q->where('status', $s))
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('number', 'like', "%$s%")->orWhereHas('patient', fn ($p) => $p->where('name', 'like', "%$s%"))));

        $totals = (clone $base)->selectRaw('coalesce(sum(total),0) t, coalesce(sum(paid),0) p')->first();
        $invoices = $base->with('patient:id,name,code')->latest('date')->latest('id')->paginate(12)->withQueryString();

        return view('invoices.index', compact('invoices', 'totals'));
    }

    public function create(Request $r)
    {
        $inv = new Invoice(['date' => today()->toDateString(), 'method' => 'cash', 'discount' => 0, 'patient_id' => $r->patient_id]);
        $rows = collect([['description' => '', 'qty' => 1, 'price' => '']]);

        if ($r->appointment_id && ($a = Appointment::with('doctor:id,name')->find($r->appointment_id))) {
            $inv->patient_id = $a->patient_id;
            $inv->appointment_id = $a->id;
            $rows = collect([['description' => $a->type.t(' - د. ').($a->doctor?->name), 'qty' => 1, 'price' => $a->fee]]);
        }

        return view('invoices.form', ['invoice' => $inv, 'rows' => $rows] + $this->lists());
    }

    public function store(Request $r)
    {
        [$data, $items] = $this->validated($r);
        $data['number'] = Invoice::nextNumber();
        $inv = Invoice::create($data);
        $inv->items()->createMany($items);
        $inv->refreshStatus();

        return redirect()->route('invoices.show', $inv)->with('success', t('تم إنشاء الفاتورة'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['patient', 'items']);

        // رمز QR للمرحلة الأولى من الفوترة الإلكترونية السعودية (TLV)
        $qr = null;
        if (country('qr') && setting('tax_number')) {
            $tlv = '';
            foreach ([setting('clinic_name'), setting('tax_number'), $invoice->created_at->utc()->format('Y-m-d\TH:i:s\Z'), number_format((float) $invoice->total, 2, '.', ''), number_format((float) $invoice->tax_amount, 2, '.', '')] as $i => $v) {
                $tlv .= chr($i + 1).chr(strlen($v)).$v;
            }
            $qr = base64_encode($tlv);
        }

        return view('invoices.show', compact('invoice', 'qr'));
    }

    public function edit(Invoice $invoice)
    {
        $rows = $invoice->items->map->only(['description', 'qty', 'price']);

        return view('invoices.form', compact('invoice', 'rows') + $this->lists());
    }

    public function update(Request $r, Invoice $invoice)
    {
        [$data, $items] = $this->validated($r);
        $invoice->update($data);
        $invoice->items()->delete();
        $invoice->items()->createMany($items);
        $invoice->refreshStatus();

        return redirect()->route('invoices.show', $invoice)->with('success', t('تم تحديث الفاتورة'));
    }

    public function pay(Request $r, Invoice $invoice)
    {
        $d = $r->validate(['amount' => 'required|numeric|min:0.001', 'method' => 'required|in:cash,card,transfer']);
        $invoice->paid = min($invoice->total, $invoice->paid + $d['amount']);
        $invoice->method = $d['method'];
        $invoice->refreshStatus();
        ClinicNotification::send(t('تم استلام دفعة'), t('فاتورة')." {$invoice->number} - ".money($d['amount']), 'success', route('invoices.show', $invoice));

        return back()->with('success', t('تم تسجيل الدفعة'));
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', t('تم حذف الفاتورة'));
    }

    private function lists(): array
    {
        return ['patients' => Patient::orderBy('name')->get(['id', 'name', 'code'])->mapWithKeys(fn ($p) => [$p->id => "{$p->name} ({$p->code})"])];
    }

    private function validated(Request $r): array
    {
        $d = $r->validate([
            'patient_id' => ['required', \Illuminate\Validation\Rule::exists('patients', 'id')->where('clinic_id', clinic_id())],
            'appointment_id' => ['nullable', \Illuminate\Validation\Rule::exists('appointments', 'id')->where('clinic_id', clinic_id())],
            'date' => 'required|date',
            'discount' => 'nullable|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'paid' => 'nullable|numeric|min:0',
            'method' => 'required|in:cash,card,transfer',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.description' => 'nullable|string|max:255',
            'items.*.qty' => 'nullable|integer|min:1',
            'items.*.price' => 'nullable|numeric|min:0',
        ]);

        $items = collect($d['items'])->filter(fn ($i) => filled($i['description'] ?? null))
            ->map(fn ($i) => ['description' => $i['description'], 'qty' => (int) ($i['qty'] ?? 1) ?: 1, 'price' => (float) ($i['price'] ?? 0)])->values()->all();
        if (! $items) {
            throw \Illuminate\Validation\ValidationException::withMessages(['items' => t('أضف بند واحد على الأقل')]);
        }

        $subtotal = collect($items)->sum(fn ($i) => $i['qty'] * $i['price']);
        $discount = min((float) ($d['discount'] ?? 0), $subtotal);
        unset($d['items']);
        $dec = country('decimals');
        $subtotal = round($subtotal, $dec);
        $rate = (float) ($d['tax_rate'] ?? 0);
        $tax = round(($subtotal - $discount) * $rate / 100, $dec);
        $total = round($subtotal - $discount + $tax, $dec);

        return [array_merge($d, [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax_rate' => $rate,
            'tax_amount' => $tax,
            'total' => $total,
            'paid' => min((float) ($d['paid'] ?? 0), $total),
        ]), $items];
    }
}

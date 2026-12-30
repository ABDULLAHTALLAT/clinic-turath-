<?php

namespace App\Http\Controllers;

use App\Models\{ClinicNotification, InventoryItem, SupplyRequest};
use Illuminate\Http\Request;

class SupplyRequestController extends Controller
{
    public function index(Request $r)
    {
        $requests = SupplyRequest::with(['user:id,name', 'item:id,unit'])
            ->when($r->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('id')->paginate(12)->withQueryString();
        $items = InventoryItem::orderBy('name')->get(['id', 'name', 'quantity', 'unit']);

        return view('supply.index', compact('requests', 'items'));
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'inventory_item_id' => ['nullable', \Illuminate\Validation\Rule::exists('inventory_items', 'id')->where('clinic_id', clinic_id())],
            'item_name' => 'nullable|string|max:150',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);
        $name = $d['item_name'] ?? null;
        if ($d['inventory_item_id'] ?? null) {
            $name = InventoryItem::find($d['inventory_item_id'])->name;
        }
        if (! $name) {
            return back()->withInput()->withErrors(['item_name' => t('اختر صنفاً من المخزون أو اكتب اسم الأداة المطلوبة')]);
        }

        $d['item_name'] = $name;
        $d['user_id'] = $r->user()->id;
        SupplyRequest::create($d);
        ClinicNotification::send(t('طلب توريد جديد'), "{$name} × {$d['quantity']}", 'warning', route('supply.index'));

        return back()->with('success', t('تم إرسال طلب الأدوات'));
    }

    public function update(Request $r, SupplyRequest $supply)
    {
        abort_unless($r->user()->hasRole('admin'), 403);
        $d = $r->validate(['status' => 'required|in:pending,approved,rejected,received']);

        if ($d['status'] === 'received' && $supply->status !== 'received' && $supply->inventory_item_id) {
            InventoryItem::whereKey($supply->inventory_item_id)->increment('quantity', $supply->quantity);
        }
        $supply->update($d);
        ClinicNotification::send(t('تحديث طلب أدوات'), "{$supply->item_name}: ".config("clinic.supply_status.{$d['status']}.0"), $d['status'] === 'rejected' ? 'danger' : 'success', route('supply.index'));

        return back()->with('success', t('تم تحديث حالة الطلب'));
    }

    public function destroy(SupplyRequest $supply)
    {
        $supply->delete();

        return back()->with('success', t('تم حذف الطلب'));
    }
}

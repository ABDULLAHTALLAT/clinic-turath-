<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $r)
    {
        $items = InventoryItem::query()
            ->when($r->q, fn ($q, $s) => $q->where('name', 'like', "%$s%"))
            ->when($r->category, fn ($q, $c) => $q->where('category', $c))
            ->when($r->low, fn ($q) => $q->whereColumn('quantity', '<=', 'min_quantity'))
            ->orderBy('name')->paginate(15)->withQueryString();

        $summary = [
            'count' => InventoryItem::count(),
            'low' => InventoryItem::whereColumn('quantity', '<=', 'min_quantity')->count(),
            'value' => InventoryItem::selectRaw('coalesce(sum(quantity*price),0) v')->value('v'),
        ];

        return view('inventory.index', compact('items', 'summary'));
    }

    public function create()
    {
        return view('inventory.form', ['item' => new InventoryItem(['unit' => t('قطعة'), 'min_quantity' => 5, 'quantity' => 0])]);
    }

    public function store(Request $r)
    {
        InventoryItem::create($this->validated($r));

        return redirect()->route('inventory.index')->with('success', t('تمت إضافة الصنف للمخزون'));
    }

    public function edit(InventoryItem $inventory)
    {
        return view('inventory.form', ['item' => $inventory]);
    }

    public function update(Request $r, InventoryItem $inventory)
    {
        $inventory->update($this->validated($r));

        return redirect()->route('inventory.index')->with('success', t('تم تحديث الصنف'));
    }

    public function adjust(Request $r, InventoryItem $inventory)
    {
        $d = $r->validate(['delta' => 'required|integer']);
        $inventory->update(['quantity' => max(0, $inventory->quantity + $d['delta'])]);

        return back()->with('success', t('تم تعديل الكمية'));
    }

    public function destroy(InventoryItem $inventory)
    {
        $inventory->delete();

        return redirect()->route('inventory.index')->with('success', t('تم حذف الصنف'));
    }

    private function validated(Request $r): array
    {
        $d = $r->validate([
            'name' => 'required|string|max:150',
            'category' => 'nullable|string|max:100',
            'unit' => 'required|string|max:30',
            'quantity' => 'required|integer|min:0',
            'min_quantity' => 'required|integer|min:0',
            'price' => 'nullable|numeric|min:0',
            'supplier' => 'nullable|string|max:150',
        ]);
        $d['price'] = $d['price'] ?? 0;

        return $d;
    }
}

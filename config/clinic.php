<?php

return [
    'status' => [
        'pending'   => ['مجدول', 'info'],
        'confirmed' => ['مؤكد', 'success'],
        'waiting'   => ['في الانتظار', 'warning'],
        'completed' => ['مكتمل', 'primary'],
        'cancelled' => ['تم الإلغاء', 'danger'],
        'no_show'   => ['لم يحضر', 'muted'],
    ],
    'types' => ['كشف', 'استشارة', 'متابعة', 'إجراء', 'طوارئ'],
    'blood' => ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'],
    'roles' => ['admin' => 'مدير النظام', 'doctor' => 'طبيب', 'receptionist' => 'موظف استقبال'],
    'invoice_status' => [
        'unpaid'  => ['غير مدفوعة', 'danger'],
        'partial' => ['مدفوعة جزئياً', 'warning'],
        'paid'    => ['مدفوعة', 'success'],
    ],
    'methods' => ['cash' => 'نقدي', 'card' => 'بطاقة', 'transfer' => 'تحويل'],
    'supply_status' => [
        'pending'  => ['قيد المراجعة', 'warning'],
        'approved' => ['تمت الموافقة', 'success'],
        'rejected' => ['مرفوض', 'danger'],
        'received' => ['تم الاستلام', 'primary'],
    ],
    'categories' => ['أدوية', 'مستلزمات طبية', 'أدوات وأجهزة', 'مستلزمات استقبال', 'أخرى'],
    'days' => ['6' => 'السبت', '0' => 'الأحد', '1' => 'الإثنين', '2' => 'الثلاثاء', '3' => 'الأربعاء', '4' => 'الخميس', '5' => 'الجمعة'],
    'medicines' => ['Paracetamol 500mg', 'Panadol Extra', 'Augmentin 1g', 'Amoxicillin 500mg', 'Brufen 400mg', 'Cataflam 50mg', 'Voltaren 50mg', 'Omeprazole 20mg', 'Nexium 40mg', 'Antinal', 'Flagyl 500mg', 'Zyrtec 10mg', 'Claritin 10mg', 'Ventolin Inhaler', 'Cetal Syrup', 'Vitamin C 1000mg', 'Vitamin D3 50000 IU', 'Neurobion', 'Concor 5mg', 'Glucophage 500mg'],
];

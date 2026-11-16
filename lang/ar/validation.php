<?php

return [
    'accepted' => 'يجب قبول :attribute.',
    'array' => 'حقل :attribute يجب أن يكون مصفوفة.',
    'before_or_equal' => 'حقل :attribute يجب أن يكون تاريخاً قبل أو يساوي :date.',
    'boolean' => 'حقل :attribute يجب أن يكون صحيحاً أو خاطئاً.',
    'confirmed' => 'تأكيد :attribute غير مطابق.',
    'date' => 'حقل :attribute ليس تاريخاً صحيحاً.',
    'email' => 'حقل :attribute يجب أن يكون بريداً إلكترونياً صحيحاً.',
    'exists' => 'القيمة المختارة في :attribute غير صحيحة.',
    'in' => 'القيمة المختارة في :attribute غير صحيحة.',
    'integer' => 'حقل :attribute يجب أن يكون رقماً صحيحاً.',
    'numeric' => 'حقل :attribute يجب أن يكون رقماً.',
    'required' => 'حقل :attribute مطلوب.',
    'required_with' => 'حقل :attribute مطلوب عند تحديد :values.',
    'string' => 'حقل :attribute يجب أن يكون نصاً.',
    'unique' => 'قيمة :attribute مستخدمة من قبل.',
    'max' => [
        'numeric' => 'حقل :attribute يجب ألا يزيد عن :max.',
        'string' => 'حقل :attribute يجب ألا يزيد عن :max حرف.',
        'array' => 'حقل :attribute يجب ألا يحتوي على أكثر من :max عنصر.',
    ],
    'min' => [
        'numeric' => 'حقل :attribute يجب ألا يقل عن :min.',
        'string' => 'حقل :attribute يجب ألا يقل عن :min أحرف.',
        'array' => 'حقل :attribute يجب أن يحتوي على :min عنصر على الأقل.',
    ],
    'custom' => [],
    'attributes' => [
        'name' => 'الاسم', 'email' => 'البريد الإلكتروني', 'password' => 'كلمة المرور', 'current_password' => 'كلمة المرور الحالية',
        'phone' => 'الهاتف', 'gender' => 'النوع', 'birth_date' => 'تاريخ الميلاد', 'address' => 'العنوان', 'blood_type' => 'فصيلة الدم',
        'patient_id' => 'المريض', 'doctor_id' => 'الطبيب', 'date' => 'التاريخ', 'time' => 'الساعة', 'type' => 'نوع الإجراء', 'status' => 'الحالة',
        'fee' => 'سعر الكشف', 'specialty' => 'التخصص', 'start_time' => 'بداية الدوام', 'end_time' => 'نهاية الدوام', 'visit_date' => 'تاريخ الزيارة',
        'items' => 'البنود', 'discount' => 'الخصم', 'paid' => 'المدفوع', 'amount' => 'المبلغ', 'method' => 'طريقة الدفع', 'quantity' => 'الكمية',
        'min_quantity' => 'الحد الأدنى', 'unit' => 'الوحدة', 'price' => 'السعر', 'role' => 'الدور', 'clinic_name' => 'اسم العيادة',
        'clinic_email' => 'البريد الإلكتروني', 'item_name' => 'اسم الأداة', 'next_visit' => 'موعد المتابعة',
    ],
];

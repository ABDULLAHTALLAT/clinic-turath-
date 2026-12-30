<?php

// إعدادات كل دولة. نسبة الضريبة هي الافتراضية للخدمات الطبية، وتتعدل من إعدادات العيادة ولكل فاتورة.
// راجعها مع محاسب العيادة: التجميل والمنتجات وحالات أخرى قد تختلف.
return [
    'EG' => ['ar' => 'مصر', 'en' => 'Egypt', 'dial' => '20', 'currency' => 'ج.م', 'decimals' => 2, 'timezone' => 'Africa/Cairo', 'tax_rate' => 0, 'qr' => false],
    'SA' => ['ar' => 'السعودية', 'en' => 'Saudi Arabia', 'dial' => '966', 'currency' => 'ر.س', 'decimals' => 2, 'timezone' => 'Asia/Riyadh', 'tax_rate' => 15, 'qr' => true],
    'AE' => ['ar' => 'الإمارات', 'en' => 'UAE', 'dial' => '971', 'currency' => 'د.إ', 'decimals' => 2, 'timezone' => 'Asia/Dubai', 'tax_rate' => 0, 'qr' => false],
    'KW' => ['ar' => 'الكويت', 'en' => 'Kuwait', 'dial' => '965', 'currency' => 'د.ك', 'decimals' => 3, 'timezone' => 'Asia/Kuwait', 'tax_rate' => 0, 'qr' => false],
    'BH' => ['ar' => 'البحرين', 'en' => 'Bahrain', 'dial' => '973', 'currency' => 'د.ب', 'decimals' => 3, 'timezone' => 'Asia/Bahrain', 'tax_rate' => 0, 'qr' => false],
    'QA' => ['ar' => 'قطر', 'en' => 'Qatar', 'dial' => '974', 'currency' => 'ر.ق', 'decimals' => 2, 'timezone' => 'Asia/Qatar', 'tax_rate' => 0, 'qr' => false],
];

<?php

namespace Database\Seeders;

use App\Models\{Appointment, ClinicNotification, Doctor, InventoryItem, Invoice, MedicalRecord, Patient, Prescription, Setting, SupplyRequest, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // حسابات تجريبية بكلمة مرور معروفة: ممنوعة على السيرفر الحقيقي
        if (app()->environment('production')) {
            $this->command?->warn('تم تخطي البيانات التجريبية على بيئة production.');

            return;
        }
        // ---- المستخدمون (غيّر كلمات المرور بعد أول دخول) ----
        User::create(['name' => 'أحمد صالح', 'email' => 'admin@clinic.com', 'password' => 'password', 'role' => 'admin', 'phone' => '01000000001']);
        User::create(['name' => 'د. هبة الشريف', 'email' => 'doctor@clinic.com', 'password' => 'password', 'role' => 'doctor', 'phone' => '01000000002']);
        User::create(['name' => 'منى الاستقبال', 'email' => 'reception@clinic.com', 'password' => 'password', 'role' => 'receptionist', 'phone' => '01000000003']);

        // ---- الإعدادات ----
        foreach ([
            'clinic_name' => 'عيادة تراث', 'clinic_phone' => '01012345678', 'clinic_email' => 'info@clinic.com',
            'clinic_address' => 'بنها - القليوبية - مصر', 'currency' => 'ج.م', 'work_start' => '09:00', 'work_end' => '21:00',
            'welcome_text' => 'قيادتك تبدأ من هنا... والعناية تبدأ بك',
            'footer_note' => 'مع تمنياتنا لكم بدوام الصحة والعافية',
        ] as $k => $v) {
            Setting::create(['key' => $k, 'value' => $v]);
        }

        // ---- الأطباء ----
        $doctors = collect([
            ['د. هبة الشريف', 'جلدية وتجميل', 400, '01011110001'],
            ['د. كريم عبد الله', 'باطنة وقلب', 350, '01011110002'],
            ['د. سارة منصور', 'أطفال وحديثي الولادة', 300, '01011110003'],
        ])->map(fn ($d) => Doctor::create([
            'name' => $d[0], 'specialty' => $d[1], 'fee' => $d[2], 'phone' => $d[3],
            'start_time' => '10:00', 'end_time' => '20:00', 'work_days' => ['6', '0', '1', '2', '3', '4'], 'active' => true,
            'bio' => 'خبرة أكثر من 10 سنوات في مجال '.$d[1],
        ]));

        // ---- المرضى ----
        $names = [['كريم محمود', 'male'], ['عمار أحمد', 'male'], ['سمر مصطفى', 'female'], ['محمود أحمد', 'male'], ['فاطمة عمرو', 'female'], ['يوسف علي', 'male'],
            ['منى السيد', 'female'], ['هدى إبراهيم', 'female'], ['أحمد حسن', 'male'], ['نورا خالد', 'female'], ['ياسمين طارق', 'female'], ['عمر سعيد', 'male']];
        $blood = ['A+', 'O+', 'B+', 'AB+', 'O-', 'A-'];
        $patients = collect($names)->map(function ($n, $i) use ($blood) {
            return Patient::create([
                'code' => 'P-'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT), 'name' => $n[0], 'gender' => $n[1],
                'birth_date' => now()->subYears(18 + ($i * 4) % 45)->subDays($i * 17)->toDateString(),
                'phone' => '0100'.str_pad((string) (1234500 + $i * 137), 7, '0'), 'address' => 'بنها - القليوبية',
                'blood_type' => $blood[$i % 6], 'allergies' => $i % 4 === 0 ? 'حساسية من البنسلين' : null,
                'chronic_diseases' => $i % 5 === 0 ? 'ضغط مرتفع' : null,
            ]);
        });

        // ---- مواعيد اليوم ----
        $todayRows = [['10:00', 'كشف', 'confirmed'], ['17:00', 'استشارة', 'waiting'], ['09:00', 'استشارة', 'cancelled'], ['08:00', 'كشف', 'confirmed'], ['11:30', 'كشف', 'no_show'], ['12:15', 'متابعة', 'pending']];
        foreach ($todayRows as $i => $r) {
            $d = $doctors[$i % 3];
            Appointment::create(['patient_id' => $patients[$i]->id, 'doctor_id' => $d->id, 'date' => today()->toDateString(), 'time' => $r[0], 'type' => $r[1], 'status' => $r[2], 'fee' => $d->fee]);
        }
        // ---- مواعيد قادمة ----
        foreach (range(1, 8) as $i) {
            $d = $doctors[$i % 3];
            Appointment::create(['patient_id' => $patients[($i + 5) % 12]->id, 'doctor_id' => $d->id, 'date' => today()->addDays($i % 5 + 1)->toDateString(), 'time' => sprintf('%02d:00', 10 + $i % 8), 'type' => ['كشف', 'متابعة', 'استشارة'][$i % 3], 'status' => $i % 2 ? 'confirmed' : 'pending', 'fee' => $d->fee]);
        }

        // ---- زيارات سابقة + تقارير + وصفات + فواتير ----
        $meds = [['Augmentin 1g', 'قرص', 'مرتين يومياً', '7 أيام'], ['Paracetamol 500mg', 'قرص', 'عند اللزوم', '3 أيام'], ['Omeprazole 20mg', 'كبسولة', 'مرة صباحاً', '14 يوم'], ['Vitamin D3 50000 IU', 'كبسولة', 'مرة أسبوعياً', '8 أسابيع']];
        foreach (range(0, 17) as $i) {
            $d = $doctors[$i % 3];
            $p = $patients[$i % 12];
            $date = today()->subDays(3 + $i * 6)->toDateString();
            $a = Appointment::create(['patient_id' => $p->id, 'doctor_id' => $d->id, 'date' => $date, 'time' => sprintf('%02d:30', 10 + $i % 9), 'type' => 'كشف', 'status' => 'completed', 'fee' => $d->fee]);

            $rec = MedicalRecord::create([
                'patient_id' => $p->id, 'doctor_id' => $d->id, 'visit_date' => $date, 'complaint' => 'ألم وإرهاق عام منذ عدة أيام',
                'diagnosis' => ['التهاب في الحلق', 'نقص فيتامين د', 'التهاب معدة', 'حساسية موسمية'][$i % 4], 'treatment' => 'علاج دوائي مع راحة وسوائل',
                'blood_pressure' => '120/80', 'heart_rate' => (string) (68 + $i % 15), 'temperature' => '37.'.($i % 5), 'weight' => (string) (60 + $i * 2), 'height' => (string) (155 + $i % 25),
                'next_visit' => today()->subDays($i * 6)->addDays(14)->toDateString(),
            ]);

            $rx = Prescription::create(['patient_id' => $p->id, 'doctor_id' => $d->id, 'medical_record_id' => $rec->id, 'date' => $date, 'diagnosis' => $rec->diagnosis, 'notes' => 'الإكثار من السوائل والراحة']);
            foreach (array_slice($meds, $i % 2, 2 + $i % 2) as $m) {
                $rx->items()->create(['medicine' => $m[0], 'dosage' => $m[1], 'frequency' => $m[2], 'duration' => $m[3]]);
            }

            $paid = $i % 6 === 0 ? 0 : ($i % 5 === 0 ? $d->fee / 2 : $d->fee);
            $inv = Invoice::create(['number' => 'INV-'.date('y').'-'.str_pad((string) ($i + 1), 5, '0', STR_PAD_LEFT), 'patient_id' => $p->id, 'appointment_id' => $a->id,
                'date' => $date, 'subtotal' => $d->fee, 'discount' => 0, 'total' => $d->fee, 'paid' => $paid, 'method' => ['cash', 'card', 'transfer'][$i % 3]]);
            $inv->items()->create(['description' => "كشف - {$d->name}", 'qty' => 1, 'price' => $d->fee]);
            $inv->refreshStatus();
        }

        // ---- المخزون ----
        foreach ([
            ['قفازات طبية', 'مستلزمات طبية', 'علبة', 4, 10, 85], ['سرنجات 5 مل', 'مستلزمات طبية', 'علبة', 30, 10, 120], ['كمامات طبية', 'مستلزمات طبية', 'علبة', 12, 8, 60],
            ['كحول طبي', 'مستلزمات طبية', 'لتر', 2, 5, 45], ['شاش معقم', 'مستلزمات طبية', 'علبة', 25, 10, 30], ['ورق طباعة A4', 'مستلزمات استقبال', 'رزمة', 8, 3, 150],
            ['ورق سرير طبي', 'مستلزمات طبية', 'رول', 15, 6, 70], ['سماعة طبية', 'أدوات وأجهزة', 'قطعة', 3, 2, 900],
        ] as $it) {
            InventoryItem::create(['name' => $it[0], 'category' => $it[1], 'unit' => $it[2], 'quantity' => $it[3], 'min_quantity' => $it[4], 'price' => $it[5], 'supplier' => 'شركة النور للمستلزمات الطبية']);
        }
        SupplyRequest::create(['inventory_item_id' => 1, 'item_name' => 'قفازات طبية', 'quantity' => 20, 'status' => 'pending', 'user_id' => 3, 'notes' => 'المخزون على وشك النفاد']);
        SupplyRequest::create(['inventory_item_id' => 4, 'item_name' => 'كحول طبي', 'quantity' => 10, 'status' => 'approved', 'user_id' => 3]);

        // ---- إشعارات ----
        ClinicNotification::send('وصل تقرير جديد', 'تقرير طبي جديد للمريض كريم محمود', 'info', '/records');
        ClinicNotification::send('تمت الموافقة على طلب الأدوات', 'كحول طبي × 10', 'success', '/supply');
        ClinicNotification::send('موعد المريض بعد 30 دقيقة', 'عمار أحمد - استشارة', 'warning', '/appointments');
        ClinicNotification::send('تم إلغاء الحجز', 'تم إلغاء موعد المريض سمر مصطفى', 'danger', '/appointments');
        ClinicNotification::send('مخزون منخفض', 'قفازات طبية وكحول طبي أقل من الحد الأدنى', 'warning', '/inventory?low=1');
    }
}

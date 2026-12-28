<section class="wrap" style="padding:40px 0">
  <h2>{{ tx('ماذا نقدم', 'What we offer') }}</h2>
  <div class="cards">
  @foreach([
    ['records', tx('ملفات المرضى', 'Patient records'), tx('التاريخ المرضي والوصفات والتقارير.', 'History, prescriptions and reports.')],
    ['booking', tx('الحجوزات', 'Bookings'), tx('حجز الموقع يظهر في مواعيد العيادة.', 'Website bookings land in your calendar.')],
    ['website', tx('موقع العيادة', 'Clinic website'), tx('اختر التصميم المناسب لتخصصك.', 'Pick a design for your specialty.')],
    ['secure', tx('صلاحيات آمنة', 'Role access'), tx('لكل موظف ما يخصه فقط.', 'Each team member sees only their part.')],
  ] as [$icon, $title, $text])
    <article class="card">@include('company.svg.'.$icon)<h3>{{ $title }}</h3><p>{{ $text }}</p></article>
  @endforeach
  </div>
</section>

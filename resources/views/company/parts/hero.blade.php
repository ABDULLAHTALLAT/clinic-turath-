<section class="wrap two">
  <div><h1>{{ tx('تراث ميد: عيادتك كلها في نظام واحد', 'Turath Med: your whole clinic in one system') }}</h1>
  <p style="margin:18px 0 26px">{{ tx('مرضى ومواعيد وفواتير وموقع لعيادتك يستقبل الحجوزات.', 'Patients, appointments, invoices and a clinic website that takes bookings.') }}</p>
  <a class="btn" href="{{ route('register') }}">{{ tx('ابدأ الآن', 'Get started') }}</a> <a class="btn alt" href="{{ route('demos') }}">{{ tx('شاهد التصميمات', 'View designs') }}</a></div>
  @include('company.svg.hero')
</section>

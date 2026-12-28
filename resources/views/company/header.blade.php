<header class="wrap"><nav>
  <a href="{{ route('home') }}"><img src="{{ asset('images/turath-med.png') }}" alt="Turath Med"></a>
  <div class="links">
    <a href="{{ route('home') }}">{{ tx('الرئيسية', 'Home') }}</a>
    <a href="{{ route('services') }}">{{ tx('خدماتنا', 'Services') }}</a>
    <a href="{{ route('demos') }}">{{ tx('التصميمات', 'Designs') }}</a>
    <a href="{{ route('about') }}">{{ tx('من نحن', 'About') }}</a>
    <a href="{{ route('contact') }}">{{ tx('تواصل معنا', 'Contact') }}</a>
    <a href="{{ route('lang', tx('en', 'ar')) }}">{{ tx('English', 'العربية') }}</a>
    @auth<a class="btn" href="{{ route('site.my') }}">{{ tx('حسابي', 'My account') }}</a>
    @else<a href="{{ route('login') }}">{{ tx('دخول', 'Sign in') }}</a><a class="btn" href="{{ route('register') }}">{{ tx('إنشاء حساب', 'Sign up') }}</a>@endauth
  </div>
</nav></header>

<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"><meta name="theme-color" content="#123c35"><meta name="description" content="Anchora Resort reservations and resort information"><link rel="manifest" href="/manifest.webmanifest"><link rel="apple-touch-icon" href="/icons/icon-192.png"><title>@yield('title','Anchora Resort')</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet"><style>
:root{--green:#123c35;--green2:#1c5a4d;--mint:#eaf3ef;--ink:#20352f}*{box-sizing:border-box}body{font-family:Poppins,sans-serif;background:#f5f7f6;color:var(--ink);padding-bottom:82px}.navbar{background:var(--green)}.navbar-brand{font-weight:800;letter-spacing:.5px}.nav-link{color:#e9f3ef!important}.hero{background:linear-gradient(120deg,rgba(12,48,41,.95),rgba(22,91,73,.78)),url('/images/resort.jpg') center/cover;color:white;border-radius:28px;padding:clamp(34px,7vw,82px)}.btn-primary{background:var(--green2);border-color:var(--green2)}.btn-primary:hover{background:var(--green);border-color:var(--green)}.card{border:0;border-radius:18px;box-shadow:0 8px 24px #183e3210}.section-title{font-weight:800;color:var(--green)}.bottom-nav{display:none}.form-control,.form-select{padding:.8rem;border-radius:12px}.stat{background:var(--mint);border-radius:16px;padding:16px}.table thead th{color:#547067;font-size:.82rem}.badge-status{background:#e8f1ed;color:#245d4e}.content-wrap{max-width:1120px}.mobile-only{display:none}
@media(max-width:767.98px){body{padding-bottom:calc(76px + env(safe-area-inset-bottom))}.desktop-nav{display:none!important}.bottom-nav{display:flex;position:fixed;z-index:1000;bottom:0;left:0;right:0;background:#fff;border-top:1px solid #e6eeea;padding:9px 8px calc(9px + env(safe-area-inset-bottom));justify-content:space-around;box-shadow:0 -5px 20px #163c3010}.bottom-nav a{font-size:10px;text-decoration:none;color:#587067;display:flex;flex-direction:column;align-items:center;gap:3px;min-width:54px}.bottom-nav a span:first-child{font-size:20px}.bottom-nav a.active{color:var(--green);font-weight:700}.hero{border-radius:20px;padding:32px 24px}.hero h1{font-size:2.1rem}.container{padding-left:16px;padding-right:16px}.mobile-only{display:block}.table-responsive{font-size:.85rem}.admin-top{display:flex;flex-direction:column;gap:10px}.btn{border-radius:11px}.card-body{padding:18px}}
</style>@stack('head')</head><body><nav class="navbar navbar-expand-lg navbar-dark"><div class="container"><a class="navbar-brand" href="{{ route('customer.home') }}">ANCHORA RESORT</a><div class="desktop-nav d-flex gap-3 align-items-center"><a class="nav-link" href="{{ route('customer.home') }}">Home</a><a class="nav-link" href="{{ route('customer.fees') }}">Entrance Fees</a><a class="nav-link" href="{{ route('customer.news') }}">News</a><a class="nav-link" href="{{ route('customer.contact') }}">Contact</a><a class="btn btn-light btn-sm fw-semibold" href="{{ route('customer.booking') }}">Book Now</a><a class="nav-link" href="{{ route('reservations.index') }}">Admin</a></div><button type="button" id="installAppBtn" class="btn btn-warning btn-sm fw-bold ms-auto ms-lg-3 text-nowrap"><span aria-hidden="true">⬇</span> Install App</button></div></nav><main class="container content-wrap py-4">@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif @yield('content')</main><nav class="bottom-nav"><a href="{{ route('customer.home') }}" class="{{ request()->routeIs('customer.home')?'active':'' }}"><span>⌂</span><span>Home</span></a><a href="{{ route('customer.booking') }}" class="{{ request()->routeIs('customer.booking')?'active':'' }}"><span>＋</span><span>Book</span></a><a href="{{ route('customer.news') }}" class="{{ request()->routeIs('customer.news*')?'active':'' }}"><span>▤</span><span>News</span></a><a href="{{ route('customer.contact') }}" class="{{ request()->routeIs('customer.contact')?'active':'' }}"><span>☎</span><span>Contact</span></a><a href="{{ route('reservations.index') }}"><span>☷</span><span>Admin</span></a></nav><script>
let deferredInstallPrompt = null;
const installButton = document.getElementById('installAppBtn');
window.addEventListener('beforeinstallprompt', (event) => {
    event.preventDefault();
    deferredInstallPrompt = event;
    if (installButton) installButton.classList.remove('d-none');
});
if (installButton) {
    installButton.addEventListener('click', async () => {
        if (deferredInstallPrompt) {
            deferredInstallPrompt.prompt();
            await deferredInstallPrompt.userChoice;
            deferredInstallPrompt = null;
        } else {
            const isIOS = /iphone|ipad|ipod/i.test(window.navigator.userAgent);
            if (isIOS) {
                alert('To install Anchora on iPhone: tap the Share button in Safari, then choose “Add to Home Screen”.');
            } else {
                alert('To install Anchora: open this website in Chrome or Edge, open the browser menu, then choose “Install app” or “Add to Home Screen”. Installation requires HTTPS (localhost is okay for testing).');
            }
        }
    });
}
window.addEventListener('appinstalled', () => {
    if (installButton) installButton.classList.add('d-none');
    deferredInstallPrompt = null;
});
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => navigator.serviceWorker.register('/sw.js').catch(console.error));
}
</script></body></html>

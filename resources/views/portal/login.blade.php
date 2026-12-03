@extends('layouts.site')
@section('title', 'Masuk Ruang Peserta')
@section('content')
<section class="login-section modern-login"><div class="container login-grid">
    <div class="login-story"><a class="inner-breadcrumb" href="{{ route('home') }}">← Kembali ke beranda</a><span class="eyebrow intro-eyebrow"><i aria-hidden="true"></i>RUANG PESERTA KPBI</span><h1>Berakar dalam Kristus.<br><em class="gold">Bertumbuh bersama.</em></h1><p>Satu ruang untuk materi pembelajaran, video, dan pertemuan kelasmu.</p><div class="portal-benefits"><span><x-pbi-icon name="book"/>Materi kelas</span><span><x-pbi-icon name="play"/>Video pembelajaran</span><span><x-pbi-icon name="calendar"/>Jadwal & Zoom</span></div><div class="login-brand-note"><span aria-hidden="true">✦</span> INJIL. ROH. KERAJAAN.</div></div>
    <div class="login-card modern-login-card"><div class="login-card-top"><span class="login-symbol"><x-pbi-icon name="user"/></span><span>AKSES PESERTA</span></div><h2>Selamat datang kembali.</h2><p>Masuk untuk melanjutkan perjalananmu.</p>
        <form action="{{ route('login') }}" method="post">@csrf
            @if($errors->any())<div class="notice error" role="alert">{{ $errors->first() }}</div>@endif
            <label>Email<input type="email" name="email" required value="{{ old('email') }}" autocomplete="username" placeholder="nama@email.com"></label>
            <label>Kata sandi<input type="password" name="password" required autocomplete="current-password" placeholder="Kata sandi akunmu"></label>
            <label class="checkbox-label"><input type="checkbox" name="remember" value="1"> Ingat saya di perangkat ini</label>
            <button class="button gold-button" type="submit">Masuk ruang peserta <span aria-hidden="true">→</span></button>
        </form>
        <div class="login-help">Belum punya akun atau lupa kata sandi?<a href="{{ \App\Support\SafeHtml::url($sections->get('contact')?->button_url) }}" class="text-link">Hubungi tim fasilitator <span aria-hidden="true">↗</span></a></div>
    </div>
</div></section>
@endsection

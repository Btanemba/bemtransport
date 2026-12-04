@extends(backpack_view('layouts.auth'))

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap');

        body { margin: 0; background: #f8fafc !important; color: #1e293b; font-family: 'DM Sans', sans-serif; }
        body > footer, .switch-mode { display: none !important; }
        .bem-login { min-height: 100vh; display: grid; grid-template-columns: minmax(0, 1fr) minmax(420px, 0.9fr); }
        .bem-visual { position: relative; min-height: 100vh; display: flex; flex-direction: column; justify-content: space-between; overflow: hidden; padding: 48px 56px; color: #fff; background: #0e2c52 url('https://images.unsplash.com/photo-1570125909232-eb263c188f7e?auto=format&fit=crop&w=1800&q=85') center center / cover no-repeat; }
        .bem-visual::before { content: ''; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(14, 44, 82, .72), rgba(14, 44, 82, .2) 48%, rgba(14, 44, 82, .84)); }
        .bem-visual > * { position: relative; }
        .bem-brand { display: inline-flex; align-items: center; gap: 12px; color: inherit; font-family: 'Manrope', sans-serif; font-size: 19px; font-weight: 800; }
        .bem-brand-mark { display: grid; place-items: center; width: 40px; height: 40px; border: 1px solid currentColor; border-radius: 8px; font-size: 17px; }
        .bem-visual-copy { max-width: 500px; }
        .bem-eyebrow { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; color: #fbbf24; font-size: 11px; font-weight: 700; letter-spacing: 0; text-transform: uppercase; }
        .bem-eyebrow::before { content: ''; width: 28px; height: 2px; background: #fbbf24; }
        .bem-visual h1 { margin: 0 0 16px; font-family: 'Manrope', sans-serif; font-size: 52px; font-weight: 700; line-height: 1.12; letter-spacing: 0; }
        .bem-visual-copy p { margin: 0; max-width: 360px; color: rgba(255,255,255,.82); font-size: 16px; line-height: 1.7; }
        .bem-panel { display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 72px 40px; background: #f8fafc; }
        .bem-form-wrap { width: 100%; max-width: 390px; }
        .bem-mobile-brand { display: none; color: #184b89; margin-bottom: 56px; }
        .bem-form-kicker { margin-bottom: 14px; color: #1f5da8; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .bem-form-wrap h2 { margin: 0 0 32px !important; color: #0e2c52; font-family: 'Manrope', sans-serif; font-size: 32px; font-weight: 800; text-align: left !important; letter-spacing: 0; }
        .bem-form-wrap h2::after { content: 'Welcome back. Sign in to your account.'; display: block; margin-top: 10px; color: #64748b; font-family: 'DM Sans', sans-serif; font-size: 15px; font-weight: 400; line-height: 1.6; }
        .bem-form-wrap .form-label { margin-bottom: 8px; color: #0e2c52; font-size: 13px; font-weight: 700; }
        .bem-form-wrap .mb-3, .bem-form-wrap .mb-2 { margin-bottom: 20px !important; }
        .bem-form-wrap .form-control { min-height: 50px; border: 1px solid #cbd5e1; border-radius: 6px !important; background: #fff; color: #1e293b; box-shadow: none; }
        .bem-form-wrap .form-control:focus { border-color: #1f5da8; box-shadow: 0 0 0 3px rgba(31,93,168,.14); }
        .bem-form-wrap .invalid-feedback { display: block; }
        .bem-form-wrap .form-check-label, .bem-form-wrap a { font-size: 13px; }
        .bem-form-wrap a { color: #1f5da8; font-weight: 700; text-decoration: none; }
        .bem-form-wrap a:hover { text-decoration: underline; }
        .bem-form-wrap .form-check-input:checked { background-color: #1f5da8; border-color: #1f5da8; }
        .bem-form-wrap .form-footer { margin-top: 28px; }
        .bem-form-wrap .btn-primary { min-height: 50px; border: 0; border-radius: 6px; background: #1f5da8; color: #fff; font-weight: 700; }
        .bem-form-wrap .btn-primary:hover, .bem-form-wrap .btn-primary:focus { background: #184b89; }
        .bem-register { margin-top: 26px; color: #64748b; text-align: center; font-size: 13px; }
        .bem-panel-note { margin-top: 70px; color: #94a3b8; font-size: 12px; text-align: center; }
        @media (max-width: 800px) {
            .bem-login { display: block; }
            .bem-visual { display: none; }
            .bem-panel { min-height: 100vh; padding: 40px 24px; }
            .bem-mobile-brand { display: inline-flex; }
            .bem-panel-note { margin-top: 48px; }
        }
        @media (max-width: 380px) {
            .bem-form-wrap .d-flex.justify-content-between { flex-wrap: wrap; gap: 12px; }
        }
    </style>

    <main class="bem-login">
        <section class="bem-visual" aria-label="BEM Transport">
            <div class="bem-brand"><span class="bem-brand-mark">B</span><span>BEM Transport</span></div>
            <div class="bem-visual-copy">
                <div class="bem-eyebrow">Moving communities forward</div>
                <h1>Better journeys start here.</h1>
                <p>Connecting people and places, one journey at a time.</p>
            </div>
        </section>

        <section class="bem-panel" aria-label="Sign in">
            <div class="bem-form-wrap">
                <div class="bem-brand bem-mobile-brand"><span class="bem-brand-mark">B</span><span>BEM Transport</span></div>
                <div class="bem-form-kicker">BEM Transport</div>
                @if (session('status'))
                    <div class="alert alert-success" role="alert">{{ session('status') }}</div>
                @endif
                @include(backpack_view('auth.login.inc.form'))
                @if (config('backpack.base.registration_open'))
                    <div class="bem-register">Need an account? <a href="{{ route('backpack.auth.register') }}">{{ trans('backpack::base.register') }}</a></div>
                @endif
                <div class="bem-panel-note">&copy; {{ date('Y') }} BEM Transport</div>
            </div>
        </section>
    </main>
@endsection

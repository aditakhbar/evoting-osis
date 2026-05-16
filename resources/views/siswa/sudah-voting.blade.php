<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suara Terkirim – E-Voting OSIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Nunito', sans-serif; }
        body { background: #F0F4FF; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        body::before { content: ''; position: fixed; inset: 0; background-image: radial-gradient(circle, #C7D2FE 1px, transparent 1px); background-size: 28px 28px; opacity: 0.4; pointer-events: none; }
        .blob1 { position: fixed; top: -80px; right: -80px; width: 360px; height: 360px; background: radial-gradient(circle, rgba(34,197,94,0.15) 0%, transparent 70%); border-radius: 50%; pointer-events: none; }
        .blob2 { position: fixed; bottom: -60px; left: -60px; width: 280px; height: 280px; background: radial-gradient(circle, rgba(37,99,235,0.12) 0%, transparent 70%); border-radius: 50%; pointer-events: none; }
        .card { position: relative; z-index: 1; background: white; border-radius: 24px; box-shadow: 0 8px 48px rgba(37,99,235,0.1), 0 2px 8px rgba(0,0,0,0.05); width: 100%; max-width: 420px; overflow: hidden; animation: fadeUp 0.5s ease both; }
        .top-strip { background: linear-gradient(135deg, #16A34A, #15803D); padding: 40px 36px 48px; text-align: center; position: relative; overflow: hidden; }
        .top-strip::before { content: ''; position: absolute; top: -60px; right: -60px; width: 180px; height: 180px; background: rgba(255,255,255,0.07); border-radius: 50%; }
        .top-strip::after  { content: ''; position: absolute; bottom: -40px; left: -40px; width: 140px; height: 140px; background: rgba(255,255,255,0.05); border-radius: 50%; }
        .check-ring { width: 80px; height: 80px; background: rgba(255,255,255,0.15); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; position: relative; z-index: 1; animation: popIn 0.5s cubic-bezier(0.34,1.56,0.64,1) 0.2s both; }
        .check-ring::before { content: ''; position: absolute; inset: -6px; border: 2px solid rgba(255,255,255,0.25); border-radius: 50%; animation: ringPulse 2s ease infinite; }
        @keyframes ringPulse { 0%,100% { transform:scale(1); opacity:0.6; } 50% { transform:scale(1.08); opacity:0.2; } }
        @keyframes popIn { from { opacity:0; transform:scale(0.6); } to { opacity:1; transform:scale(1); } }
        .strip-title { font-size: 22px; font-weight: 900; color: white; margin-bottom: 6px; position: relative; z-index:1; }
        .strip-sub { font-size: 13px; color: rgba(255,255,255,0.75); position: relative; z-index:1; }
        .curve { height: 28px; background: white; border-radius: 24px 24px 0 0; margin-top: -24px; position: relative; z-index: 2; }
        .card-body { padding: 8px 32px 32px; }
        .info-row { background: #F8FAFC; border: 1.5px solid #E2E8F0; border-radius: 12px; padding: 14px 16px; margin-bottom: 12px; }
        .info-label { font-size: 10px; font-weight: 800; color: #94A3B8; letter-spacing: 0.06em; text-transform: uppercase; margin-bottom: 4px; }
        .info-value { font-size: 14px; font-weight: 800; color: #1E293B; }
        .notice { background: #FFFBEB; border: 1.5px solid #FDE68A; border-radius: 10px; padding: 11px 14px; font-size: 12px; color: #92400E; font-weight: 600; display: flex; align-items: flex-start; gap: 8px; margin-bottom: 20px; }
        .btn-hasil { width: 100%; padding: 14px; background: #2563EB; border: none; border-radius: 12px; color: white; font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 14px; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none; margin-bottom: 10px; }
        .btn-hasil:hover { background: #1D4ED8; transform: translateY(-1px); box-shadow: 0 6px 16px rgba(37,99,235,0.3); }
        .btn-logout { width: 100%; padding: 14px; background: #FEF2F2; border: 1.5px solid #FECACA; border-radius: 12px; color: #DC2626; font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 14px; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .btn-logout:hover { background: #FEE2E2; transform: translateY(-1px); box-shadow: 0 6px 16px rgba(220,38,38,0.15); }
        .footer-note { text-align: center; margin-top: 20px; font-size: 12px; color: #94A3B8; display: flex; align-items: center; justify-content: center; gap: 5px; }
        @keyframes fadeUp { from { opacity:0; transform:translateY(18px); } to { opacity:1; transform:translateY(0); } }
        .card-body > * { animation: fadeUp 0.4s ease both; }
        .card-body > *:nth-child(1) { animation-delay: 0.45s; }
        .card-body > *:nth-child(2) { animation-delay: 0.55s; }
        .card-body > *:nth-child(3) { animation-delay: 0.65s; }
        .card-body > *:nth-child(4) { animation-delay: 0.75s; }
        .card-body > *:nth-child(5) { animation-delay: 0.85s; }
    </style>
</head>
<body>
    <div class="blob1"></div>
    <div class="blob2"></div>

    <div>
        <div class="card">
            <div class="top-strip">
                <div class="check-ring">
                    <svg width="38" height="38" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <p class="strip-title">Suara Terkirim! 🎉</p>
                <p class="strip-sub">Terima kasih sudah berpartisipasi</p>
            </div>
            <div class="curve"></div>
            <div class="card-body">
                <div class="info-row">
                    <p class="info-label">Pemilihan</p>
                    <p class="info-value">{{ $pemilihan->judul }}</p>
                </div>
                <div class="info-row">
                    <p class="info-label">Status Suaramu</p>
                    <p class="info-value" style="color:#16A34A;display:flex;align-items:center;gap:6px;">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Sudah tercatat
                    </p>
                </div>
                <div class="notice">
                    <svg width="15" height="15" fill="currentColor" viewBox="0 0 20 20" style="flex-shrink:0;margin-top:1px;"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                    @if($pemilihan->status === 'selesai')
                        Pemilihan telah selesai. Kamu bisa melihat hasil voting sekarang!
                    @else
                        Hasil voting akan diumumkan setelah periode pemilihan selesai. Pantau terus pengumuman dari OSIS!
                    @endif
                </div>

                @if($pemilihan->status === 'selesai')
                <a href="{{ route('siswa.hasil') }}" class="btn-hasil">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    Lihat Hasil Voting
                </a>
                @endif

                <form method="POST" action="{{ route('siswa.logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Keluar dari Akun
                    </button>
                </form>
            </div>
        </div>
        <div class="footer-note">
            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            Voting bersifat rahasia & aman
        </div>
    </div>
</body>
</html>
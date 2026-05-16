<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Voting – E-Voting OSIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Nunito', sans-serif; }
        body { background: #F0F4FF; min-height: 100vh; }
        body::before {
            content: ''; position: fixed; inset: 0;
            background-image: radial-gradient(circle, #C7D2FE 1px, transparent 1px);
            background-size: 28px 28px; opacity: 0.4; pointer-events: none;
        }
        nav {
            position: sticky; top: 0; z-index: 40;
            background: white; border-bottom: 1.5px solid #E2E8F0;
            box-shadow: 0 1px 8px rgba(37,99,235,0.06);
        }
        .nav-inner { max-width: 1000px; margin: 0 auto; padding: 14px 24px; display: flex; align-items: center; justify-content: space-between; }
        .nav-brand { display: flex; align-items: center; gap: 10px; }
        .nav-icon { width: 36px; height: 36px; background: #EEF2FF; border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        .nav-title { font-size: 15px; font-weight: 900; color: #1E293B; }
        .nav-sub { font-size: 11px; color: #94A3B8; margin-top: 1px; }
        .page { max-width: 1000px; margin: 0 auto; padding: 36px 24px 60px; }
    </style>
</head>
<body>
    <nav>
        <div class="nav-inner">
            <div class="nav-brand">
                <div class="nav-icon">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#2563EB" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div>
                    <p class="nav-title">E-Voting OSIS</p>
                    <p class="nav-sub">Hasil Pemilihan</p>
                </div>
            </div>
        </div>
    </nav>

    <div class="page">
        @if(!$pemilihan)
            <div style="text-align:center;padding:80px 24px;">
                <h2 style="font-size:20px;font-weight:900;color:#1E293B;margin-bottom:8px;">Belum Ada Hasil</h2>
                <p style="font-size:13px;color:#94A3B8;">Pemilihan belum selesai atau belum ada data.</p>
            </div>
        @else
            <div style="margin-bottom:32px;">
                <p style="font-size:12px;font-weight:800;color:#64748B;letter-spacing:0.05em;text-transform:uppercase;margin-bottom:6px;">Hasil Resmi</p>
                <h1 style="font-size:26px;font-weight:900;color:#1E293B;margin-bottom:4px;">{{ $pemilihan->judul }}</h1>
                <p style="font-size:13px;color:#64748B;">Total suara masuk: <strong>{{ $total }}</strong></p>
            </div>

            @if($pemenang)
            <div style="background:linear-gradient(135deg,#1D4ED8,#2563EB);border-radius:20px;padding:28px 32px;margin-bottom:28px;display:flex;align-items:center;gap:24px;color:white;">
                <div style="width:56px;height:56px;background:rgba(255,255,255,0.15);border-radius:14px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                </div>
                <div>
                    <p style="font-size:11px;font-weight:800;letter-spacing:0.08em;text-transform:uppercase;opacity:0.7;margin-bottom:4px;">Pemenang</p>
                    <p style="font-size:24px;font-weight:900;margin-bottom:2px;">{{ $pemenang->nama }}</p>
                    <p style="font-size:13px;opacity:0.8;">{{ $pemenang->kelas }} &bull; {{ $pemenang->hasil_votings_count }} suara ({{ $pemenang->persen }}%)</p>
                </div>
            </div>
            @endif

            <div style="background:white;border-radius:18px;border:1.5px solid #E2E8F0;overflow:hidden;">
                <div style="padding:20px 24px;border-bottom:1.5px solid #E2E8F0;">
                    <p style="font-size:14px;font-weight:800;color:#1E293B;">Rekap Perolehan Suara</p>
                </div>
                @foreach($kandidats as $index => $k)
                <div style="padding:18px 24px;{{ !$loop->last ? 'border-bottom:1.5px solid #F1F5F9;' : '' }}display:flex;align-items:center;gap:16px;">
                    <div style="width:36px;height:36px;border-radius:10px;background:{{ $index === 0 ? '#EEF2FF' : '#F8FAFC' }};display:flex;align-items:center;justify-content:center;font-size:16px;font-weight:900;color:{{ $index === 0 ? '#2563EB' : '#94A3B8' }};flex-shrink:0;">
                        {{ $k->nomor_urut }}
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                            @if($index === 0)
                            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="#2563EB" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                            @endif
                            <p style="font-size:14px;font-weight:800;color:#1E293B;">{{ $k->nama }}</p>
                            <span style="font-size:11px;color:#64748B;">{{ $k->kelas }}</span>
                        </div>
                        <div style="background:#F1F5F9;border-radius:99px;height:8px;overflow:hidden;">
                            <div style="height:100%;width:{{ $k->persen }}%;background:{{ $index === 0 ? 'linear-gradient(90deg,#2563EB,#60A5FA)' : '#CBD5E1' }};border-radius:99px;"></div>
                        </div>
                    </div>
                    <div style="text-align:right;flex-shrink:0;">
                        <p style="font-size:15px;font-weight:900;color:{{ $index === 0 ? '#2563EB' : '#1E293B' }};">{{ $k->hasil_votings_count }}</p>
                        <p style="font-size:11px;color:#94A3B8;">{{ $k->persen }}%</p>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>
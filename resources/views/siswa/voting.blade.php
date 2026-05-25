<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voting – E-Voting OSIS</title>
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
            background: white;
            border-bottom: 1.5px solid #E2E8F0;
            box-shadow: 0 1px 8px rgba(37,99,235,0.06);
        }
        .nav-inner { max-width: 1000px; margin: 0 auto; padding: 14px 24px; display: flex; align-items: center; justify-content: space-between; }
        .nav-brand { display: flex; align-items: center; gap: 10px; }
        .nav-icon { width: 36px; height: 36px; background: #EEF2FF; border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        .nav-title { font-size: 15px; font-weight: 900; color: #1E293B; }
        .nav-sub { font-size: 11px; color: #94A3B8; margin-top: 1px; }
        .user-pill { display: flex; align-items: center; gap: 10px; background: #F8FAFC; border: 1.5px solid #E2E8F0; border-radius: 99px; padding: 6px 14px 6px 8px; }
        .user-avatar { width: 28px; height: 28px; background: #2563EB; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; color: white; }
        .user-name { font-size: 13px; font-weight: 700; color: #1E293B; }
        .user-meta { font-size: 10px; color: #94A3B8; }
        .btn-logout { display: flex; align-items: center; gap: 5px; padding: 7px 12px; background: #FEF2F2; border: 1.5px solid #FECACA; border-radius: 8px; color: #DC2626; font-size: 12px; font-weight: 700; cursor: pointer; transition: all 0.2s; font-family: 'Nunito', sans-serif; }
        .btn-logout:hover { background: #FEE2E2; }
        .page { max-width: 1000px; margin: 0 auto; padding: 36px 24px 60px; }
        .live-badge { display: inline-flex; align-items: center; gap: 7px; background: #DCFCE7; border: 1.5px solid #86EFAC; border-radius: 99px; padding: 4px 12px; font-size: 11px; font-weight: 800; color: #16A34A; margin-bottom: 14px; letter-spacing: 0.03em; }
        .pulse-dot { width: 6px; height: 6px; background: #22C55E; border-radius: 50%; animation: pulse 1.4s ease infinite; }
        @keyframes pulse { 0%,100% { opacity:1; transform:scale(1); } 50% { opacity:0.5; transform:scale(0.7); } }
        .page-title { font-size: 26px; font-weight: 900; color: #1E293B; letter-spacing: -0.02em; margin-bottom: 6px; }
        .page-sub { font-size: 13px; color: #64748B; }
        .alert-error { background: #FEF2F2; border: 1.5px solid #FECACA; border-radius: 12px; padding: 12px 16px; font-size: 13px; color: #DC2626; font-weight: 600; display: flex; align-items: center; gap: 8px; margin-bottom: 24px; }
        .candidates-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px; margin-bottom: 36px; }
        .cand-label { display: block; cursor: pointer; height: 100%; }
        .cand-label input[type="radio"] { display: none; }
        .cand-card {
            background: white; border: 2px solid #E2E8F0; border-radius: 18px; padding: 22px;
            height: 100%; display: flex; flex-direction: column; transition: all 0.25s;
            position: relative; overflow: hidden;
        }
        .cand-card::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
            background: linear-gradient(90deg, #2563EB, #60A5FA);
            transform: scaleX(0); transform-origin: left; transition: transform 0.3s ease;
        }
        .cand-label:hover .cand-card { border-color: #93C5FD; transform: translateY(-3px); box-shadow: 0 12px 32px rgba(37,99,235,0.12); }
        .cand-label input:checked + .cand-card { border-color: #2563EB; box-shadow: 0 0 0 4px rgba(37,99,235,0.12), 0 12px 32px rgba(37,99,235,0.12); }
        .cand-label input:checked + .cand-card::before { transform: scaleX(1); }
        .num-badge { width: 44px; height: 44px; border-radius: 12px; background: #EEF2FF; border: 1.5px solid #C7D2FE; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 900; color: #2563EB; }
        .check-indicator { width: 22px; height: 22px; border-radius: 50%; background: #2563EB; display: flex; align-items: center; justify-content: center; opacity: 0; transform: scale(0.5); transition: all 0.25s cubic-bezier(0.34,1.56,0.64,1); }
        .cand-label input:checked + .cand-card .check-indicator { opacity: 1; transform: scale(1); }
        .cand-photo { width: 100%; height: 280px; border-radius: 12px; object-fit: cover; object-position: top center; border: 1.5px solid #E2E8F0; margin-bottom: 14px; }
        .cand-photo-placeholder { width: 100%; height: 280px; border-radius: 12px; background: #EEF2FF; border: 1.5px solid #C7D2FE; display: flex; align-items: center; justify-content: center; margin-bottom: 14px; }
        .cand-name { font-size: 16px; font-weight: 800; color: #1E293B; margin-bottom: 2px; }
        .cand-class { font-size: 12px; color: #94A3B8; font-weight: 600; }
        .info-block { background: #F8FAFC; border: 1.5px solid #E2E8F0; border-radius: 10px; padding: 11px 13px; }
        .info-label { font-size: 10px; font-weight: 800; letter-spacing: 0.06em; text-transform: uppercase; margin-bottom: 5px; }
        .info-text { font-size: 12px; color: #475569; line-height: 1.55; font-weight: 500; }
        .submit-area { display: flex; justify-content: center; }
        .btn-vote { display: flex; align-items: center; gap: 10px; padding: 15px 48px; background: #2563EB; color: white; font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 15px; border: none; border-radius: 14px; cursor: pointer; transition: all 0.25s; }
        .btn-vote:hover:not(:disabled) { background: #1D4ED8; transform: translateY(-2px); box-shadow: 0 10px 28px rgba(37,99,235,0.35); }
        .btn-vote:disabled { background: #E2E8F0; color: #94A3B8; cursor: not-allowed; }
        .empty-state { text-align: center; padding: 80px 24px; }
        .empty-icon { width: 72px; height: 72px; background: white; border: 2px solid #E2E8F0; border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
        .modal-overlay { position: fixed; inset: 0; z-index: 50; background: rgba(15,23,42,0.45); backdrop-filter: blur(4px); display: none; align-items: center; justify-content: center; padding: 24px; }
        .modal-overlay.show { display: flex; }
        .modal-box { background: white; border-radius: 22px; padding: 36px 32px; width: 100%; max-width: 360px; text-align: center; box-shadow: 0 24px 64px rgba(0,0,0,0.15); animation: popIn 0.25s cubic-bezier(0.34,1.4,0.64,1) both; }
        @keyframes popIn { from { opacity:0; transform:scale(0.9); } to { opacity:1; transform:scale(1); } }
        .modal-icon { width: 60px; height: 60px; background: #EEF2FF; border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 18px; }
        .modal-title { font-size: 18px; font-weight: 900; color: #1E293B; margin-bottom: 6px; }
        .modal-sub { font-size: 12px; color: #94A3B8; margin-bottom: 14px; }
        .modal-name { background: #EEF2FF; border: 1.5px solid #C7D2FE; border-radius: 10px; padding: 10px 18px; font-size: 15px; font-weight: 800; color: #2563EB; display: inline-block; }
        .modal-warn { font-size: 11px; color: #F59E0B; background: #FFFBEB; border: 1px solid #FDE68A; border-radius: 8px; padding: 7px 12px; margin: 14px 0 22px; display: flex; align-items: center; gap: 6px; }
        .modal-actions { display: flex; gap: 10px; }
        .btn-cancel { flex:1; padding:12px; background:#F8FAFC; border:1.5px solid #E2E8F0; border-radius:10px; color:#64748B; font-size:13px; font-weight:700; cursor:pointer; transition:all 0.2s; font-family:'Nunito',sans-serif; }
        .btn-cancel:hover { background:#F1F5F9; }
        .btn-confirm { flex:1; padding:12px; background:#2563EB; border:none; border-radius:10px; color:white; font-family:'Nunito',sans-serif; font-weight:800; font-size:13px; cursor:pointer; transition:all 0.2s; }
        .btn-confirm:hover { background:#1D4ED8; box-shadow:0 6px 18px rgba(37,99,235,0.35); }
        @keyframes fadeUp { from { opacity:0; transform:translateY(14px); } to { opacity:1; transform:translateY(0); } }
        .cand-anim { animation: fadeUp 0.4s ease both; }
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
                    <p class="nav-sub">Sistem Pemilihan Digital</p>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:10px;">
                <div class="user-pill">
                    <div class="user-avatar">{{ strtoupper(substr(session('siswa')->nama, 0, 1)) }}</div>
                    <div>
                        <p class="user-name">{{ session('siswa')->nama }}</p>
                        <p class="user-meta">{{ session('siswa')->nis }} · {{ session('siswa')->kelas->nama ?? '-' }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('siswa.logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="page">
        @if(!$pemilihan)
        <div class="empty-state">
            <div class="empty-icon">
                <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="#94A3B8" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <h2 style="font-size:20px;font-weight:900;color:#1E293B;margin-bottom:8px;">Belum Ada Pemilihan Aktif</h2>
            <p style="font-size:13px;color:#94A3B8;">Pemilihan akan segera dibuka. Pantau terus informasi dari OSIS.</p>
        </div>
        @else

        <div style="margin-bottom:32px;">
            <div class="live-badge"><span class="pulse-dot"></span> Sedang Berlangsung</div>
            <h1 class="page-title">{{ $pemilihan->judul }}</h1>
            <p class="page-sub">Pilih satu kandidat favoritmu. Suara bersifat rahasia dan tidak bisa diubah.</p>
        </div>

        @if ($errors->any())
        <div class="alert-error">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('siswa.vote') }}" id="voteForm">
            @csrf
            <input type="hidden" name="pemilihan_id" value="{{ $pemilihan->id }}">
            <input type="hidden" name="kandidat_id" id="selectedKandidat" value="">

            <div class="candidates-grid">
                @foreach($kandidats as $index => $kandidat)
                <label class="cand-label cand-anim" style="animation-delay:{{ $index * 0.07 }}s;">
                    <input type="radio" name="_kandidat" value="{{ $kandidat->id }}"
                        onchange="onSelect({{ $kandidat->id }}, '{{ addslashes($kandidat->nama) }}')">
                    <div class="cand-card">
                        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:16px;">
                            <div class="num-badge">{{ $kandidat->nomor_urut }}</div>
                            <div class="check-indicator">
                                <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </div>
                        </div>

                        @if($kandidat->foto)
                        <img src="{{ asset('storage/' . $kandidat->foto) }}" alt="{{ $kandidat->nama }}" class="cand-photo">
                        @else
                        <div class="cand-photo-placeholder">
                            <span style="font-size:64px;font-weight:900;color:#2563EB;">{{ strtoupper(substr($kandidat->nama, 0, 1)) }}</span>
                        </div>
                        @endif

                        <p class="cand-name">{{ $kandidat->nama }}</p>
                        <p class="cand-class" style="margin-bottom:16px;">{{ $kandidat->kelas }}</p>

                        <div style="margin-top:auto;display:flex;flex-direction:column;gap:8px;">
                            <div class="info-block">
                                <p class="info-label" style="color:#2563EB;">Visi</p>
                                <p class="info-text">{{ Str::limit($kandidat->visi, 100) }}</p>
                            </div>
                            @if($kandidat->misi)
                            <div class="info-block">
                                <p class="info-label" style="color:#7C3AED;">Misi</p>
                                <p class="info-text">{{ Str::limit($kandidat->misi, 100) }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </label>
                @endforeach
            </div>

            <div class="submit-area">
                <button type="button" id="voteBtn" class="btn-vote" disabled onclick="showModal()">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <span id="btnLabel">Pilih Kandidat Dulu</span>
                </button>
            </div>
        </form>
        @endif
    </div>

    <div class="modal-overlay" id="modal" onclick="closeBg(event)">
        <div class="modal-box">
            <div class="modal-icon">
                <svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="#2563EB" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <p class="modal-title">Konfirmasi Pilihan</p>
            <p class="modal-sub">Kamu akan memberikan suara kepada:</p>
            <div class="modal-name" id="modalNama">-</div>
            <div class="modal-warn">
                <svg width="13" height="13" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                Suara tidak bisa diubah setelah dikonfirmasi!
            </div>
            <div class="modal-actions">
                <button class="btn-cancel" onclick="hideModal()">Batal</button>
                <button class="btn-confirm" onclick="submitVote()">Ya, Kirim Suara!</button>
            </div>
        </div>
    </div>

    <script>
        let selId = null, selNama = null;
        function onSelect(id, nama) {
            selId = id; selNama = nama;
            document.getElementById('selectedKandidat').value = id;
            document.getElementById('voteBtn').disabled = false;
            document.getElementById('btnLabel').textContent = 'Kirim Suaraku';
        }
        function showModal() {
            if (!selId) return;
            document.getElementById('modalNama').textContent = selNama;
            document.getElementById('modal').classList.add('show');
        }
        function hideModal() { document.getElementById('modal').classList.remove('show'); }
        function closeBg(e) { if (e.target === e.currentTarget) hideModal(); }
        function submitVote() { document.getElementById('voteForm').submit(); }
    </script>
</body>
</html>
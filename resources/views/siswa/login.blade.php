<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa – E-Voting OSIS SMKN 2 Guguak</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Nunito', sans-serif; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }

        .bg-photo {
            position: fixed; inset: 0;
            background-image: url('/smkn2guguak.jpeg');
            background-size: cover;
            background-position: center;
            z-index: 0;
        }

        .bg-overlay {
            position: fixed; inset: 0;
            background: rgba(10, 25, 55, 0.60);
            z-index: 1;
        }

        .top-bar {
            position: fixed; top: 0; left: 0; right: 0;
            z-index: 10;
            padding: 18px 32px;
            display: flex; align-items: center; justify-content: space-between;
            background: linear-gradient(to bottom, rgba(10,25,55,0.55) 0%, transparent 100%);
        }
        .top-brand { display: flex; align-items: center; gap: 10px; }
        .top-icon {
            width: 34px; height: 34px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
        }
        .top-name { font-size: 13px; font-weight: 900; color: white; }
        .top-sub  { font-size: 10px; color: rgba(255,255,255,0.55); margin-top: 1px; }
        .top-school { font-size: 12px; font-weight: 700; color: rgba(255,255,255,0.65); text-align: right; }

        .card {
            position: relative; z-index: 5;
            background: white;
            border-radius: 20px;
            width: 100%; max-width: 400px;
            box-shadow: 0 24px 64px rgba(0,0,0,0.35), 0 4px 16px rgba(0,0,0,0.2);
            overflow: hidden;
            animation: fadeUp 0.45s ease both;
        }

        .card-stripe {
            height: 4px;
            background: linear-gradient(90deg, #1D4ED8, #3B82F6, #1D4ED8);
        }

        .card-body { padding: 36px 36px 32px; }

        .card-icon {
            width: 48px; height: 48px;
            background: #EEF2FF;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 18px;
        }
        .card-title { font-size: 20px; font-weight: 900; color: #0F172A; letter-spacing: -0.02em; margin-bottom: 5px; }
        .card-sub   { font-size: 12px; color: #64748B; line-height: 1.6; margin-bottom: 26px; }

        .field-group { margin-bottom: 15px; }
        .field-label {
            display: block; font-size: 10px; font-weight: 800;
            color: #475569; margin-bottom: 7px;
            letter-spacing: 0.07em; text-transform: uppercase;
        }
        .field-wrap { position: relative; }
        .field-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: #94A3B8; pointer-events: none; line-height: 0; }
        .field {
            width: 100%; background: #F8FAFC;
            border: 1.5px solid #E2E8F0; border-radius: 10px;
            padding: 12px 13px 12px 42px;
            font-size: 14px; font-weight: 600; color: #1E293B;
            font-family: 'Nunito', sans-serif; outline: none; transition: all 0.2s;
        }
        .field::placeholder { color: #CBD5E1; font-weight: 400; }
        .field:focus { border-color: #2563EB; background: white; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .toggle-pw {
            position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            color: #94A3B8; padding: 0; line-height: 0; transition: color 0.2s;
        }
        .toggle-pw:hover { color: #2563EB; }

        .btn-submit {
            width: 100%; padding: 13px;
            background: #1D4ED8; color: white;
            font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 14px;
            border: none; border-radius: 10px; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: all 0.22s; margin-top: 8px;
        }
        .btn-submit:hover:not(:disabled) { background: #1E40AF; transform: translateY(-1px); box-shadow: 0 8px 20px rgba(29,78,216,0.4); }
        .btn-submit:active:not(:disabled) { transform: translateY(0); box-shadow: none; }
        .btn-submit:disabled { background: #93C5FD; cursor: not-allowed; opacity: 0.7; }

        .alert-error {
            background: #FEF2F2; border: 1.5px solid #FECACA;
            border-radius: 10px; padding: 10px 13px;
            font-size: 12px; color: #B91C1C; font-weight: 600;
            display: flex; align-items: center; gap: 8px; margin-bottom: 18px;
        }

        .card-footer {
            padding: 16px 36px 20px;
            border-top: 1.5px solid #F1F5F9;
            display: flex; align-items: center; justify-content: space-between;
            background: #FAFBFC;
        }
        .secure-note { display: flex; align-items: center; gap: 5px; font-size: 11px; color: #94A3B8; }
        .admin-link  { font-size: 11px; font-weight: 700; color: #2563EB; text-decoration: none; }
        .admin-link:hover { text-decoration: underline; }

        .school-caption { position: relative; z-index: 5; text-align: center; margin-top: 20px; }
        .school-caption p { font-size: 13px; font-weight: 700; color: rgba(255,255,255,0.85); }
        .school-caption span { font-size: 11px; color: rgba(255,255,255,0.5); }

        @keyframes fadeUp {
            from { opacity:0; transform:translateY(20px); }
            to   { opacity:1; transform:translateY(0); }
        }
    </style>
</head>
<body>

    <div class="bg-photo"></div>
    <div class="bg-overlay"></div>

    <div class="top-bar">
        <div class="top-brand">
            <div class="top-icon">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div>
                <p class="top-name">E-Voting OSIS</p>
                <p class="top-sub">Sistem Pemilihan Digital</p>
            </div>
        </div>
        <div class="top-school">
            <p>SMKN 2 Guguak</p>
        </div>
    </div>

    <div style="width:100%; max-width:400px; position:relative; z-index:5;">

        <div class="card">
            <div class="card-stripe"></div>
            <div class="card-body">
                <div class="card-icon">
                    <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#1D4ED8" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>

                <h1 class="card-title">Masuk ke Sistem</h1>
                <p class="card-sub">Gunakan NIS dan password dari panitia untuk memilih.</p>

                @if ($errors->any())
                <div class="alert-error">
                    <svg width="15" height="15" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    {{ $errors->first() }}
                </div>
                @endif

                <form method="POST" action="{{ route('siswa.login') }}" id="loginForm">
                    @csrf
                    <div class="field-group">
                        <label class="field-label">Nomor Induk Siswa (NIS)</label>
                        <div class="field-wrap">
                            <span class="field-icon">
                                <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/>
                                </svg>
                            </span>
                            <input
                                type="text"
                                name="nis"
                                class="field"
                                placeholder="Masukkan NIS"
                                value="{{ old('nis') }}"
                                autocomplete="off"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <div class="field-group">
                        <label class="field-label">Password</label>
                        <div class="field-wrap">
                            <span class="field-icon">
                                <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </span>
                            <input
                                type="password"
                                name="password"
                                id="pw"
                                class="field"
                                placeholder="Masukkan password"
                                autocomplete="off"
                                required
                            >
                            <button type="button" class="toggle-pw" onclick="togglePw()">
                                <svg id="eye-open" width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg id="eye-closed" width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display:none;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit" id="btnSubmit">
                        <span id="btnText">Masuk</span>
                        <svg id="btnArrow" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                        <svg id="btnSpinner" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="display:none; animation: spin 0.8s linear infinite;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 2v4m0 12v4M4.93 4.93l2.83 2.83m8.48 8.48l2.83 2.83M2 12h4m12 0h4M4.93 19.07l2.83-2.83m8.48-8.48l2.83-2.83"/>
                        </svg>
                    </button>
                </form>
            </div>

            <div class="card-footer">
                <div class="secure-note">
                    <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    Suara bersifat rahasia
                </div>
            </div>
        </div>

        <div class="school-caption">
            <p>SMK Negeri 2 Guguak</p>
            <span>Kabupaten Lima Puluh Kota, Sumatera Barat</span>
        </div>

    </div>

    <style>
        @keyframes spin {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }
    </style>

    <script>
        function togglePw() {
            const pw = document.getElementById('pw');
            const isPass = pw.type === 'password';
            pw.type = isPass ? 'text' : 'password';
            document.getElementById('eye-open').style.display  = isPass ? 'none' : '';
            document.getElementById('eye-closed').style.display = isPass ? '' : 'none';
        }

        document.getElementById('loginForm').addEventListener('submit', function () {
            const btn     = document.getElementById('btnSubmit');
            const text    = document.getElementById('btnText');
            const arrow   = document.getElementById('btnArrow');
            const spinner = document.getElementById('btnSpinner');

            btn.disabled       = true;
            text.textContent   = 'Memproses...';
            arrow.style.display   = 'none';
            spinner.style.display = '';
        });
    </script>
</body>
</html>
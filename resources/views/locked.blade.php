<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Locked Antrian Bank</title>
  <link rel="stylesheet" href="{{ asset('css/locked.css') }}">
</head>
<body>
  <div class="wrap">
    <header>
      <div>
        <h1>Locked Antrian - Bank SMKN 05 Sol-Sel</h1>
        <p>Halaman tampilan antrian ketika sistem dikunci (locked)</p>
      </div>
    </header>

    <div class="layout">
      <div class="card">
        <div class="status">
          <div class="lock-row">
            <div class="lock-ico" title="Status terkunci">
              <!-- lock SVG -->
              <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 15a1.5 1.5 0 100-3 1.5 1.5 0 000 3z" fill="currentColor"/>
                <path d="M17 9V8a5 5 0 10-10 0v1H5a1 1 0 00-1 1v8a1 1 0 001 1h14a1 1 0 001-1v-8a1 1 0 00-1-1h-2z" stroke="rgba(255,255,255,0.6)" stroke-width="0.6"/>
              </svg>
            </div>
            <div>
              <h2>Antrian Terkunci</h2>
              <p>Sistem antrian sedang dikunci. Pelayanan ditunda sampai diberitahukan kembali.</p>
            </div>
          </div>

          <div class="meta">
            <div class="pill">Loket 3</div>
            <div class="pill">Jam: 10:45</div>
            <div class="pill">Total Antrian: 3</div>
          </div>

          <div style="display:flex;gap:10px;margin-top:8px">
            <button class="btn primary">Buka Antrian</button>
            <button class="btn ghost">Umumkan ke Layar</button>
            <button class="btn danger">Reset Antrian</button>
          </div>

          <div class="illustration">
            <div style="display:flex;align-items:center;justify-content:space-between">
              <strong>Ilustrasi antrian terkunci</strong>
              <small class="muted">status: terkunci</small>
            </div>
            <div style="height:14px"></div>
            <div class="people">
              <div class="person">A</div>
              <div class="person">B</div>
              <div class="queue-line"></div>
            </div>
          </div>

        </div>
      </div>

      <div class="card">
        <div class="panel-title">
          <div>
            <h3 style="margin:0">Daftar Antrian</h3>
            <small style="color:var(--muted)">Semua tiket di-lock dan tidak dipanggil</small>
          </div>
          <div>
            <button class="btn ghost">Tambah Tiket Baru</button>
          </div>
        </div>

        <div class="queue">
          <div class="ticket locked">
            <div class="num">1</div>
            <div class="meta">
              <div>Nomor Tiket <strong>1</strong></div>
              <small>Waktu daftar: 10:30</small>
            </div>
            <div style="margin-left:auto">
              <small style="color:var(--muted)">Terkunci</small>
            </div>
          </div>

          <div class="ticket locked">
            <div class="num">2</div>
            <div class="meta">
              <div>Nomor Tiket <strong>2</strong></div>
              <small>Waktu daftar: 10:32</small>
            </div>
            <div style="margin-left:auto">
              <small style="color:var(--muted)">Terkunci</small>
            </div>
          </div>

          <div class="ticket locked">
            <div class="num">3</div>
            <div class="meta">
              <div>Nomor Tiket <strong>3</strong></div>
              <small>Waktu daftar: 10:40</small>
            </div>
            <div style="margin-left:auto">
              <small style="color:var(--muted)">Terkunci</small>
            </div>
          </div>
        </div>

        <footer>
          <small>Desain ini menunjukkan skenario <strong>locked queue</strong> di bank: pengguna tidak dapat dipanggil sampai petugas membuka antrian.</small>
        </footer>
      </div>
    </div>
  </div>
</body>
</html>

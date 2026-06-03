<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $judul ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; }
    body { background: #0a0d14; color: #e2e8f0; margin: 0; min-height: 100vh; }
    .sidebar { width:220px;position:fixed;top:60px;bottom:0;left:0;background:#0e1117;border-right:1px solid #1e2a3a;overflow-y:auto;z-index:40; }
    .sidebar-link { display:flex;align-items:center;gap:12px;padding:9px 14px;border-radius:8px;font-size:.82rem;font-weight:500;color:#64748b;text-decoration:none;margin:1px 8px;transition:all .18s; }
    .sidebar-link:hover { background:#141b26;color:#cbd5e1; }
    .sidebar-link.active { background:rgba(16,126,75,.18);color:#4ade80;border:1px solid rgba(16,126,75,.3); }
    .navbar { position:fixed;top:0;left:0;right:0;height:60px;z-index:100;background:#0e1117;border-bottom:1px solid #1e2a3a;display:flex;align-items:center;justify-content:space-between;padding:0 24px; }
    .stat-card { border-radius:14px;padding:20px;border:1px solid; }
    .main { margin-left:220px;padding:28px 32px;padding-top:88px; }
    .table-row:hover { background:rgba(255,255,255,.03); }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <div style="display:flex;align-items:center;gap:10px;">
    <div style="width:34px;height:34px;background:#0f7e4b;border-radius:8px;display:flex;align-items:center;justify-content:center;">
      <i class="fas fa-mountain" style="color:#fff;font-size:15px;"></i>
    </div>
    <span style="font-weight:700;color:#fff;font-size:.95rem;">Hiker<span style="color:#64d4a0;">Best</span></span>
    <span style="color:#3d5068;font-size:.8rem;margin-left:4px;">Admin</span>
  </div>
  <div style="display:flex;align-items:center;gap:14px;">
    <div style="text-align:right;">
      <div style="font-size:.82rem;font-weight:600;color:#e2e8f0;"><?= htmlspecialchars($this->session->userdata('nama')) ?></div>
      <div style="font-size:.7rem;color:#4ade80;">Administrator</div>
    </div>
    <a href="<?= base_url('logout') ?>" style="padding:8px 14px;background:#1e2a3a;border:1px solid #2d3f55;color:#94a3b8;border-radius:8px;font-size:.75rem;text-decoration:none;">
      <i class="fas fa-sign-out-alt"></i> Keluar
    </a>
  </div>
</nav>

<!-- Sidebar -->
<aside class="sidebar">
  <div style="padding:16px 8px 8px;">
    <div style="font-size:.68rem;font-weight:700;color:#3d5068;letter-spacing:1px;text-transform:uppercase;padding:0 8px;margin-bottom:8px;">UTAMA</div>
    <a href="<?= base_url('admin/dashboard') ?>" class="sidebar-link active"><i class="fas fa-gauge-high" style="width:16px;"></i> Dashboard</a>
    <a href="<?= base_url('admin/gunung') ?>"    class="sidebar-link"><i class="fas fa-mountain" style="width:16px;"></i> Kelola Gunung</a>
    <a href="<?= base_url('admin/booking') ?>"   class="sidebar-link"><i class="fas fa-calendar-check" style="width:16px;"></i> Kelola Booking</a>

    <div style="font-size:.68rem;font-weight:700;color:#3d5068;letter-spacing:1px;text-transform:uppercase;padding:0 8px;margin:16px 0 8px;">DATA</div>
    <a href="<?= base_url('admin/user') ?>"      class="sidebar-link"><i class="fas fa-users" style="width:16px;"></i> Kelola User</a>
    <a href="<?= base_url('admin/cuaca') ?>"     class="sidebar-link"><i class="fas fa-cloud-sun" style="width:16px;"></i> Kelola Cuaca</a>
    <a href="<?= base_url('admin/peralatan') ?>" class="sidebar-link"><i class="fas fa-backpack" style="width:16px;"></i> Peralatan</a>

    <div style="margin-top:auto;padding:16px 8px;border-top:1px solid #1e2a3a;position:absolute;bottom:0;left:0;right:0;">
      <a href="<?= base_url() ?>" class="sidebar-link" target="_blank"><i class="fas fa-external-link" style="width:16px;"></i> Lihat Website</a>
    </div>
  </div>
</aside>

<!-- Konten -->
<main class="main">

  <!-- Flash -->
  <?php if ($this->session->flashdata('sukses')): ?>
  <div style="background:rgba(74,222,128,.1);border:1px solid rgba(74,222,128,.3);color:#4ade80;padding:12px 16px;border-radius:10px;margin-bottom:20px;font-size:.875rem;">
    <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('sukses') ?>
  </div>
  <?php endif; ?>

  <div style="margin-bottom:24px;">
    <h1 style="font-size:1.4rem;font-weight:800;color:#e2e8f0;">Dashboard</h1>
    <p style="color:#64748b;font-size:.82rem;">Selamat datang, <?= htmlspecialchars($this->session->userdata('nama')) ?>!</p>
  </div>

  <!-- Stat Cards -->
  <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:28px;">
    <?php
    $cards = [
      ['label'=>'Total Gunung',    'value'=>$total_gunung,      'icon'=>'fa-mountain',       'bg'=>'rgba(16,126,75,.12)',  'border'=>'rgba(16,126,75,.3)',  'color'=>'#4ade80'],
      ['label'=>'Total User',      'value'=>$total_user,        'icon'=>'fa-users',           'bg'=>'rgba(14,165,233,.1)',  'border'=>'rgba(14,165,233,.3)', 'color'=>'#38bdf8'],
      ['label'=>'Total Booking',   'value'=>$total_booking,     'icon'=>'fa-calendar-check',  'bg'=>'rgba(139,92,246,.1)', 'border'=>'rgba(139,92,246,.3)', 'color'=>'#a78bfa'],
      ['label'=>'Menunggu Konfirmasi','value'=>$booking_pending, 'icon'=>'fa-clock',           'bg'=>'rgba(245,158,11,.1)', 'border'=>'rgba(245,158,11,.3)', 'color'=>'#fbbf24'],
    ];
    foreach ($cards as $c): ?>
    <div class="stat-card" style="background:<?= $c['bg'] ?>;border-color:<?= $c['border'] ?>;">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
        <div style="width:40px;height:40px;background:<?= $c['bg'] ?>;border-radius:10px;display:flex;align-items:center;justify-content:center;">
          <i class="fas <?= $c['icon'] ?>" style="color:<?= $c['color'] ?>;font-size:.95rem;"></i>
        </div>
      </div>
      <div style="font-size:1.8rem;font-weight:800;color:#e2e8f0;"><?= $c['value'] ?></div>
      <div style="color:#64748b;font-size:.78rem;margin-top:4px;"><?= $c['label'] ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Tabel Booking Terbaru -->
  <div style="background:#0e1117;border:1px solid #1e2a3a;border-radius:16px;overflow:hidden;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:20px 24px;border-bottom:1px solid #1e2a3a;">
      <h3 style="font-weight:700;font-size:.95rem;color:#e2e8f0;">Booking Terbaru</h3>
      <a href="<?= base_url('admin/booking') ?>" style="color:#4ade80;font-size:.75rem;text-decoration:none;">Lihat Semua →</a>
    </div>
    <div style="overflow-x:auto;">
      <table style="width:100%;border-collapse:collapse;">
        <thead>
          <tr style="border-bottom:1px solid #1e2a3a;">
            <th style="padding:12px 24px;text-align:left;font-size:.72rem;color:#475569;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Kode</th>
            <th style="padding:12px 16px;text-align:left;font-size:.72rem;color:#475569;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Pendaki</th>
            <th style="padding:12px 16px;text-align:left;font-size:.72rem;color:#475569;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Gunung</th>
            <th style="padding:12px 16px;text-align:left;font-size:.72rem;color:#475569;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Tanggal</th>
            <th style="padding:12px 16px;text-align:left;font-size:.72rem;color:#475569;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Status</th>
            <th style="padding:12px 16px;text-align:left;font-size:.72rem;color:#475569;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($booking_terbaru)): ?>
          <tr><td colspan="6" style="padding:24px;text-align:center;color:#475569;">Belum ada booking</td></tr>
          <?php else: ?>
          <?php foreach (array_slice($booking_terbaru, 0, 10) as $b): ?>
          <?php
            $st_color = [
              'pending'      => ['#fbbf24','rgba(245,158,11,.12)'],
              'dikonfirmasi' => ['#4ade80','rgba(74,222,128,.12)'],
              'ditolak'      => ['#f87171','rgba(239,68,68,.12)'],
              'selesai'      => ['#38bdf8','rgba(14,165,233,.12)'],
              'dibatalkan'   => ['#94a3b8','rgba(148,163,184,.1)'],
            ][$b->status] ?? ['#94a3b8','rgba(0,0,0,.1)'];
          ?>
          <tr class="table-row" style="border-bottom:1px solid #111827;">
            <td style="padding:14px 24px;font-size:.8rem;color:#4ade80;font-weight:600;"><?= htmlspecialchars($b->kode_booking) ?></td>
            <td style="padding:14px 16px;font-size:.8rem;color:#cbd5e1;"><?= htmlspecialchars($b->nama_user) ?></td>
            <td style="padding:14px 16px;font-size:.8rem;color:#94a3b8;"><?= htmlspecialchars($b->nama_gunung) ?></td>
            <td style="padding:14px 16px;font-size:.8rem;color:#94a3b8;"><?= date('d M Y', strtotime($b->tanggal_pendakian)) ?></td>
            <td style="padding:14px 16px;">
              <span style="padding:4px 12px;background:<?= $st_color[1] ?>;color:<?= $st_color[0] ?>;border-radius:999px;font-size:.7rem;font-weight:700;">
                <?= ucfirst($b->status) ?>
              </span>
            </td>
            <td style="padding:14px 16px;">
              <a href="<?= base_url('admin/booking/detail/'.$b->id_booking) ?>"
                 style="color:#64748b;font-size:.75rem;text-decoration:none;padding:6px 10px;border:1px solid #2d3f55;border-radius:6px;">
                Detail
              </a>
              <?php if ($b->status === 'pending'): ?>
              <a href="<?= base_url('admin/booking/konfirmasi/'.$b->id_booking) ?>"
                 style="color:#4ade80;font-size:.75rem;text-decoration:none;padding:6px 10px;border:1px solid rgba(74,222,128,.3);border-radius:6px;margin-left:6px;">
                Konfirmasi
              </a>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
</body>
</html>

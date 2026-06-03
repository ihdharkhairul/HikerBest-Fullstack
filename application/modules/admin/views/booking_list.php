<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $judul ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; }
    body { background: #0a0d14; color: #e2e8f0; margin: 0; }
    .navbar { position:fixed;top:0;left:0;right:0;height:60px;z-index:100;background:#0e1117;border-bottom:1px solid #1e2a3a;display:flex;align-items:center;justify-content:space-between;padding:0 24px; }
    .sidebar { width:220px;position:fixed;top:60px;bottom:0;left:0;background:#0e1117;border-right:1px solid #1e2a3a;overflow-y:auto;z-index:40;padding:14px 8px; }
    .sidebar-link { display:flex;align-items:center;gap:12px;padding:9px 14px;border-radius:8px;font-size:.82rem;font-weight:500;color:#64748b;text-decoration:none;margin:1px 0;transition:all .18s; }
    .sidebar-link:hover { background:#141b26;color:#cbd5e1; }
    .sidebar-link.active { background:rgba(16,126,75,.18);color:#4ade80;border:1px solid rgba(16,126,75,.3); }
    .main { margin-left:220px;padding:88px 32px 32px; }
    .btn { display:inline-flex;align-items:center;gap:5px;padding:6px 14px;border-radius:6px;font-size:.75rem;font-weight:600;text-decoration:none; }
    .btn-konfirmasi { background:rgba(74,222,128,.12);color:#4ade80;border:1px solid rgba(74,222,128,.3); }
    .btn-tolak      { background:rgba(239,68,68,.1);color:#f87171;border:1px solid rgba(239,68,68,.2); }
    .btn-selesai    { background:rgba(56,189,248,.1);color:#38bdf8;border:1px solid rgba(56,189,248,.2); }
    .btn-detail     { background:#1e2a3a;color:#94a3b8;border:1px solid #2d3f55; }
    .btn:hover { opacity:.85; }
  </style>
</head>
<body>

<nav class="navbar">
  <div style="display:flex;align-items:center;gap:10px;">
    <div style="width:34px;height:34px;background:#0f7e4b;border-radius:8px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-mountain" style="color:#fff;font-size:15px;"></i></div>
    <span style="font-weight:700;color:#fff;font-size:.95rem;">Hiker<span style="color:#64d4a0;">Best</span> <span style="color:#3d5068;font-size:.8rem;">Admin</span></span>
  </div>
  <a href="<?= base_url('logout') ?>" style="padding:8px 14px;background:#1e2a3a;border:1px solid #2d3f55;color:#94a3b8;border-radius:8px;font-size:.75rem;text-decoration:none;">
    <i class="fas fa-sign-out-alt"></i> Keluar
  </a>
</nav>

<aside class="sidebar">
  <a href="<?= base_url('admin/dashboard') ?>" class="sidebar-link"><i class="fas fa-gauge-high" style="width:16px;"></i> Dashboard</a>
  <a href="<?= base_url('admin/gunung') ?>"    class="sidebar-link"><i class="fas fa-mountain" style="width:16px;"></i> Kelola Gunung</a>
  <a href="<?= base_url('admin/booking') ?>"   class="sidebar-link active"><i class="fas fa-calendar-check" style="width:16px;"></i> Kelola Booking</a>
  <a href="<?= base_url('admin/user') ?>"      class="sidebar-link"><i class="fas fa-users" style="width:16px;"></i> Kelola User</a>
  <a href="<?= base_url('admin/cuaca') ?>"     class="sidebar-link"><i class="fas fa-cloud-sun" style="width:16px;"></i> Kelola Cuaca</a>
  <a href="<?= base_url('admin/peralatan') ?>" class="sidebar-link"><i class="fas fa-backpack" style="width:16px;"></i> Peralatan</a>
</aside>

<main class="main">

  <?php if ($this->session->flashdata('sukses')): ?>
  <div style="background:rgba(74,222,128,.1);border:1px solid rgba(74,222,128,.3);color:#4ade80;padding:12px 16px;border-radius:10px;margin-bottom:20px;font-size:.875rem;">
    <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('sukses') ?>
  </div>
  <?php endif; ?>

  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
    <div>
      <h1 style="font-size:1.3rem;font-weight:800;color:#e2e8f0;">Kelola Booking</h1>
      <p style="color:#64748b;font-size:.8rem;"><?= count($daftar) ?> total booking</p>
    </div>
    <!-- Filter status -->
    <div style="display:flex;gap:6px;flex-wrap:wrap;">
      <?php
      $status_tabs = [
        '' => 'Semua', 'pending' => 'Pending',
        'dikonfirmasi' => 'Konfirmasi', 'selesai' => 'Selesai',
        'ditolak' => 'Ditolak', 'dibatalkan' => 'Batal',
      ];
      foreach ($status_tabs as $v => $lbl):
      ?>
      <a href="<?= base_url('admin/booking?status='.$v) ?>"
         style="padding:6px 14px;border-radius:6px;font-size:.75rem;font-weight:600;text-decoration:none;
         <?= ($status ?? '')===$v ? 'background:rgba(16,126,75,.2);color:#4ade80;border:1px solid rgba(16,126,75,.3);' : 'background:#141b26;color:#64748b;border:1px solid #1e2a3a;' ?>">
        <?= $lbl ?>
      </a>
      <?php endforeach; ?>
    </div>
  </div>

  <div style="background:#0e1117;border:1px solid #1e2a3a;border-radius:16px;overflow:hidden;">
    <div style="overflow-x:auto;">
      <table style="width:100%;border-collapse:collapse;">
        <thead>
          <tr style="border-bottom:1px solid #1e2a3a;">
            <th style="padding:13px 20px;text-align:left;font-size:.7rem;color:#475569;font-weight:600;text-transform:uppercase;">Kode</th>
            <th style="padding:13px 14px;text-align:left;font-size:.7rem;color:#475569;font-weight:600;text-transform:uppercase;">Pendaki</th>
            <th style="padding:13px 14px;text-align:left;font-size:.7rem;color:#475569;font-weight:600;text-transform:uppercase;">Gunung</th>
            <th style="padding:13px 14px;text-align:left;font-size:.7rem;color:#475569;font-weight:600;text-transform:uppercase;">Tgl Pendakian</th>
            <th style="padding:13px 14px;text-align:left;font-size:.7rem;color:#475569;font-weight:600;text-transform:uppercase;">Jml</th>
            <th style="padding:13px 14px;text-align:left;font-size:.7rem;color:#475569;font-weight:600;text-transform:uppercase;">Status</th>
            <th style="padding:13px 14px;text-align:left;font-size:.7rem;color:#475569;font-weight:600;text-transform:uppercase;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($daftar)): ?>
          <tr><td colspan="7" style="padding:40px;text-align:center;color:#475569;font-size:.875rem;">Tidak ada data booking</td></tr>
          <?php else: ?>
          <?php foreach ($daftar as $b):
            $sc = [
              'pending'      => ['#fbbf24','rgba(245,158,11,.12)'],
              'dikonfirmasi' => ['#4ade80','rgba(74,222,128,.12)'],
              'selesai'      => ['#38bdf8','rgba(14,165,233,.12)'],
              'ditolak'      => ['#f87171','rgba(239,68,68,.12)'],
              'dibatalkan'   => ['#94a3b8','rgba(148,163,184,.1)'],
            ][$b->status] ?? ['#94a3b8','rgba(0,0,0,.1)'];
          ?>
          <tr style="border-bottom:1px solid #111827;">
            <td style="padding:13px 20px;font-size:.78rem;color:#4ade80;font-weight:700;"><?= htmlspecialchars($b->kode_booking) ?></td>
            <td style="padding:13px 14px;">
              <div style="font-size:.8rem;color:#cbd5e1;font-weight:500;"><?= htmlspecialchars($b->nama_user) ?></div>
              <div style="font-size:.7rem;color:#475569;"><?= htmlspecialchars($b->email) ?></div>
            </td>
            <td style="padding:13px 14px;font-size:.8rem;color:#94a3b8;"><?= htmlspecialchars($b->nama_gunung) ?></td>
            <td style="padding:13px 14px;font-size:.8rem;color:#94a3b8;"><?= date('d M Y', strtotime($b->tanggal_pendakian)) ?></td>
            <td style="padding:13px 14px;font-size:.8rem;color:#94a3b8;"><?= $b->jumlah_pendaki ?></td>
            <td style="padding:13px 14px;">
              <span style="padding:3px 10px;background:<?= $sc[1] ?>;color:<?= $sc[0] ?>;border-radius:999px;font-size:.7rem;font-weight:700;">
                <?= ucfirst($b->status) ?>
              </span>
            </td>
            <td style="padding:13px 14px;">
              <div style="display:flex;gap:5px;flex-wrap:wrap;">
                <a href="<?= base_url('admin/booking/detail/'.$b->id_booking) ?>" class="btn btn-detail">
                  <i class="fas fa-eye"></i>
                </a>
                <?php if ($b->status === 'pending'): ?>
                <a href="<?= base_url('admin/booking/konfirmasi/'.$b->id_booking) ?>" class="btn btn-konfirmasi"
                   onclick="return confirm('Konfirmasi booking ini?')">
                  <i class="fas fa-check"></i> OK
                </a>
                <a href="<?= base_url('admin/booking/tolak/'.$b->id_booking) ?>" class="btn btn-tolak"
                   onclick="return confirm('Tolak booking ini?')">
                  <i class="fas fa-times"></i>
                </a>
                <?php elseif ($b->status === 'dikonfirmasi'): ?>
                <a href="<?= base_url('admin/booking/selesai/'.$b->id_booking) ?>" class="btn btn-selesai"
                   onclick="return confirm('Tandai selesai? Sertifikat otomatis dibuat.')">
                  <i class="fas fa-flag-checkered"></i> Selesai
                </a>
                <?php endif; ?>
              </div>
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

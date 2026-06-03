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
    .navbar { position:fixed;top:0;left:0;right:0;height:60px;z-index:100;background:#0e1117;border-bottom:1px solid #1e2a3a;display:flex;align-items:center;justify-content:space-between;padding:0 24px; }
    .sidebar { width:220px;position:fixed;top:60px;bottom:0;left:0;background:#0e1117;border-right:1px solid #1e2a3a;overflow-y:auto;z-index:40; }
    .sidebar-link { display:flex;align-items:center;gap:12px;padding:9px 14px;border-radius:8px;font-size:.82rem;font-weight:500;color:#64748b;text-decoration:none;margin:1px 8px;transition:all .18s; }
    .sidebar-link:hover { background:#141b26;color:#cbd5e1; }
    .sidebar-link.active { background:rgba(16,126,75,.18);color:#4ade80;border:1px solid rgba(16,126,75,.3); }
    .main { margin-left:220px;padding:28px 32px;padding-top:88px; }
    .btn-green { padding:9px 18px;background:rgba(16,126,75,.2);color:#4ade80;border:1px solid rgba(16,126,75,.3);border-radius:8px;font-size:.8rem;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;cursor:pointer; }
    .btn-green:hover { background:rgba(16,126,75,.35); }
    .btn-red { padding:7px 14px;background:rgba(239,68,68,.1);color:#f87171;border:1px solid rgba(239,68,68,.2);border-radius:6px;font-size:.75rem;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:5px; }
    .btn-red:hover { background:rgba(239,68,68,.2); }
    .btn-blue { padding:7px 14px;background:rgba(14,165,233,.1);color:#38bdf8;border:1px solid rgba(14,165,233,.2);border-radius:6px;font-size:.75rem;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:5px; }
    .btn-blue:hover { background:rgba(14,165,233,.2); }
  </style>
</head>
<body>
<!-- Navbar -->
<nav class="navbar">
  <div style="display:flex;align-items:center;gap:10px;">
    <div style="width:34px;height:34px;background:#0f7e4b;border-radius:8px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-mountain" style="color:#fff;font-size:15px;"></i></div>
    <span style="font-weight:700;color:#fff;font-size:.95rem;">Hiker<span style="color:#64d4a0;">Best</span> <span style="color:#3d5068;font-size:.8rem;">Admin</span></span>
  </div>
  <a href="<?= base_url('logout') ?>" style="padding:8px 14px;background:#1e2a3a;border:1px solid #2d3f55;color:#94a3b8;border-radius:8px;font-size:.75rem;text-decoration:none;">
    <i class="fas fa-sign-out-alt"></i> Keluar
  </a>
</nav>

<!-- Sidebar -->
<aside class="sidebar">
  <div style="padding:16px 8px 8px;">
    <a href="<?= base_url('admin/dashboard') ?>" class="sidebar-link"><i class="fas fa-gauge-high" style="width:16px;"></i> Dashboard</a>
    <a href="<?= base_url('admin/gunung') ?>"    class="sidebar-link active"><i class="fas fa-mountain" style="width:16px;"></i> Kelola Gunung</a>
    <a href="<?= base_url('admin/booking') ?>"   class="sidebar-link"><i class="fas fa-calendar-check" style="width:16px;"></i> Kelola Booking</a>
    <a href="<?= base_url('admin/user') ?>"      class="sidebar-link"><i class="fas fa-users" style="width:16px;"></i> Kelola User</a>
    <a href="<?= base_url('admin/cuaca') ?>"     class="sidebar-link"><i class="fas fa-cloud-sun" style="width:16px;"></i> Kelola Cuaca</a>
    <a href="<?= base_url('admin/peralatan') ?>" class="sidebar-link"><i class="fas fa-backpack" style="width:16px;"></i> Peralatan</a>
  </div>
</aside>

<main class="main">

  <!-- Flash -->
  <?php if ($this->session->flashdata('sukses')): ?>
  <div style="background:rgba(74,222,128,.1);border:1px solid rgba(74,222,128,.3);color:#4ade80;padding:12px 16px;border-radius:10px;margin-bottom:20px;font-size:.875rem;">
    <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('sukses') ?>
  </div>
  <?php endif; ?>

  <!-- Header -->
  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <div>
      <h1 style="font-size:1.3rem;font-weight:800;color:#e2e8f0;">Kelola Gunung</h1>
      <p style="color:#64748b;font-size:.8rem;"><?= count($daftar) ?> gunung terdaftar</p>
    </div>
    <a href="<?= base_url('admin/gunung/tambah') ?>" class="btn-green">
      <i class="fas fa-plus"></i> Tambah Gunung
    </a>
  </div>

  <!-- Tabel -->
  <div style="background:#0e1117;border:1px solid #1e2a3a;border-radius:16px;overflow:hidden;">
    <div style="overflow-x:auto;">
      <table style="width:100%;border-collapse:collapse;">
        <thead>
          <tr style="border-bottom:1px solid #1e2a3a;">
            <th style="padding:14px 20px;text-align:left;font-size:.72rem;color:#475569;font-weight:600;text-transform:uppercase;">#</th>
            <th style="padding:14px 16px;text-align:left;font-size:.72rem;color:#475569;font-weight:600;text-transform:uppercase;">Nama Gunung</th>
            <th style="padding:14px 16px;text-align:left;font-size:.72rem;color:#475569;font-weight:600;text-transform:uppercase;">Lokasi</th>
            <th style="padding:14px 16px;text-align:left;font-size:.72rem;color:#475569;font-weight:600;text-transform:uppercase;">Ketinggian</th>
            <th style="padding:14px 16px;text-align:left;font-size:.72rem;color:#475569;font-weight:600;text-transform:uppercase;">Kesulitan</th>
            <th style="padding:14px 16px;text-align:left;font-size:.72rem;color:#475569;font-weight:600;text-transform:uppercase;">Kuota</th>
            <th style="padding:14px 16px;text-align:left;font-size:.72rem;color:#475569;font-weight:600;text-transform:uppercase;">Status</th>
            <th style="padding:14px 16px;text-align:left;font-size:.72rem;color:#475569;font-weight:600;text-transform:uppercase;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($daftar)): ?>
          <tr><td colspan="8" style="padding:40px;text-align:center;color:#475569;">Belum ada data gunung</td></tr>
          <?php else: ?>
          <?php foreach ($daftar as $i => $g): ?>
          <?php
            $k_color = ['mudah'=>['#4ade80','rgba(74,222,128,.12)'], 'sedang'=>['#fbbf24','rgba(245,158,11,.12)'], 'sulit'=>['#f87171','rgba(239,68,68,.12)']][$g->tingkat_kesulitan];
          ?>
          <tr style="border-bottom:1px solid #111827;">
            <td style="padding:14px 20px;color:#475569;font-size:.8rem;"><?= $i+1 ?></td>
            <td style="padding:14px 16px;">
              <div style="font-weight:600;color:#e2e8f0;font-size:.85rem;"><?= htmlspecialchars($g->nama_gunung) ?></div>
            </td>
            <td style="padding:14px 16px;color:#94a3b8;font-size:.8rem;"><?= htmlspecialchars($g->lokasi) ?></td>
            <td style="padding:14px 16px;color:#cbd5e1;font-size:.8rem;font-weight:600;"><?= number_format($g->ketinggian) ?> mdpl</td>
            <td style="padding:14px 16px;">
              <span style="padding:4px 12px;background:<?= $k_color[1] ?>;color:<?= $k_color[0] ?>;border-radius:999px;font-size:.7rem;font-weight:700;">
                <?= ucfirst($g->tingkat_kesulitan) ?>
              </span>
            </td>
            <td style="padding:14px 16px;color:#94a3b8;font-size:.8rem;"><?= $g->kuota_per_hari ?>/hari</td>
            <td style="padding:14px 16px;">
              <span style="padding:4px 12px;background:<?= $g->status==='aktif' ? 'rgba(74,222,128,.12)' : 'rgba(100,116,139,.1)' ?>;color:<?= $g->status==='aktif' ? '#4ade80' : '#64748b' ?>;border-radius:999px;font-size:.7rem;font-weight:700;">
                <?= ucfirst($g->status) ?>
              </span>
            </td>
            <td style="padding:14px 16px;">
              <div style="display:flex;gap:6px;">
                <a href="<?= base_url('admin/gunung/edit/'.$g->id_gunung) ?>" class="btn-blue">
                  <i class="fas fa-pen"></i> Edit
                </a>
                <a href="<?= base_url('admin/gunung/hapus/'.$g->id_gunung) ?>" class="btn-red"
                   onclick="return confirm('Hapus <?= htmlspecialchars($g->nama_gunung) ?>?')">
                  <i class="fas fa-trash"></i> Hapus
                </a>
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

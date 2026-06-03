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
  </style>
</head>
<body>
<nav class="navbar">
  <div style="display:flex;align-items:center;gap:10px;">
    <div style="width:34px;height:34px;background:#0f7e4b;border-radius:8px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-mountain" style="color:#fff;font-size:15px;"></i></div>
    <span style="font-weight:700;color:#fff;font-size:.95rem;">Hiker<span style="color:#64d4a0;">Best</span> <span style="color:#3d5068;font-size:.8rem;">Admin</span></span>
  </div>
  <a href="<?= base_url('logout') ?>" style="padding:8px 14px;background:#1e2a3a;border:1px solid #2d3f55;color:#94a3b8;border-radius:8px;font-size:.75rem;text-decoration:none;"><i class="fas fa-sign-out-alt"></i> Keluar</a>
</nav>
<aside class="sidebar">
  <a href="<?= base_url('admin/dashboard') ?>" class="sidebar-link"><i class="fas fa-gauge-high" style="width:16px;"></i> Dashboard</a>
  <a href="<?= base_url('admin/gunung') ?>"    class="sidebar-link"><i class="fas fa-mountain" style="width:16px;"></i> Kelola Gunung</a>
  <a href="<?= base_url('admin/booking') ?>"   class="sidebar-link"><i class="fas fa-calendar-check" style="width:16px;"></i> Kelola Booking</a>
  <a href="<?= base_url('admin/user') ?>"      class="sidebar-link"><i class="fas fa-users" style="width:16px;"></i> Kelola User</a>
  <a href="<?= base_url('admin/cuaca') ?>"     class="sidebar-link active"><i class="fas fa-cloud-sun" style="width:16px;"></i> Kelola Cuaca</a>
  <a href="<?= base_url('admin/peralatan') ?>" class="sidebar-link"><i class="fas fa-backpack" style="width:16px;"></i> Peralatan</a>
</aside>

<main class="main">

  <?php if ($this->session->flashdata('sukses')): ?>
  <div style="background:rgba(74,222,128,.1);border:1px solid rgba(74,222,128,.3);color:#4ade80;padding:12px 16px;border-radius:10px;margin-bottom:20px;font-size:.875rem;">
    <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('sukses') ?>
  </div>
  <?php endif; ?>
  <?php if ($this->session->flashdata('error')): ?>
  <div style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:#f87171;padding:12px 16px;border-radius:10px;margin-bottom:20px;font-size:.875rem;">
    <i class="fas fa-exclamation-circle"></i> <?= $this->session->flashdata('error') ?>
  </div>
  <?php endif; ?>

  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
    <div>
      <h1 style="font-size:1.3rem;font-weight:800;color:#e2e8f0;">Kelola Data Cuaca</h1>
      <p style="color:#64748b;font-size:.8rem;"><?= count($daftar) ?> data cuaca tersimpan</p>
    </div>
    <a href="<?= base_url('admin/cuaca/tambah') ?>"
       style="display:inline-flex;align-items:center;gap:6px;padding:9px 18px;background:rgba(16,126,75,.2);color:#4ade80;border:1px solid rgba(16,126,75,.3);border-radius:8px;font-size:.8rem;font-weight:600;text-decoration:none;">
      <i class="fas fa-plus"></i> Tambah Data
    </a>
  </div>

  <!-- Filter per gunung -->
  <div style="background:#0e1117;border:1px solid #1e2a3a;border-radius:12px;padding:14px 16px;margin-bottom:18px;display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
    <label style="color:#64748b;font-size:.78rem;">Filter Gunung:</label>
    <select onchange="window.location.href='<?= base_url('admin/cuaca?gunung=') ?>'+this.value"
            style="padding:8px 12px;background:#141b26;border:1px solid #2d3f55;border-radius:8px;color:#e2e8f0;font-size:.8rem;font-family:inherit;outline:none;">
      <option value="">Semua Gunung</option>
      <?php $sel_gunung = $this->input->get('gunung') ?? ''; ?>
      <?php foreach ($gunung as $g): ?>
      <option value="<?= $g->id_gunung ?>" <?= $sel_gunung == $g->id_gunung ? 'selected' : '' ?>>
        <?= htmlspecialchars($g->nama_gunung) ?>
      </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div style="background:#0e1117;border:1px solid #1e2a3a;border-radius:16px;overflow:hidden;">
    <table style="width:100%;border-collapse:collapse;">
      <thead>
        <tr style="border-bottom:1px solid #1e2a3a;">
          <th style="padding:12px 20px;text-align:left;font-size:.7rem;color:#475569;font-weight:600;text-transform:uppercase;">#</th>
          <th style="padding:12px 14px;text-align:left;font-size:.7rem;color:#475569;font-weight:600;text-transform:uppercase;">Gunung</th>
          <th style="padding:12px 14px;text-align:left;font-size:.7rem;color:#475569;font-weight:600;text-transform:uppercase;">Tanggal</th>
          <th style="padding:12px 14px;text-align:left;font-size:.7rem;color:#475569;font-weight:600;text-transform:uppercase;">Suhu</th>
          <th style="padding:12px 14px;text-align:left;font-size:.7rem;color:#475569;font-weight:600;text-transform:uppercase;">Kondisi</th>
          <th style="padding:12px 14px;text-align:left;font-size:.7rem;color:#475569;font-weight:600;text-transform:uppercase;">Kelembaban</th>
          <th style="padding:12px 14px;text-align:left;font-size:.7rem;color:#475569;font-weight:600;text-transform:uppercase;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($daftar)): ?>
        <tr><td colspan="7" style="padding:32px;text-align:center;color:#475569;">Belum ada data cuaca</td></tr>
        <?php else: ?>
        <?php foreach ($daftar as $i => $c):
          $kc = ['cerah'=>['#fbbf24','rgba(245,158,11,.12)'],'berawan'=>['#94a3b8','rgba(0,0,0,.1)'],'hujan'=>['#38bdf8','rgba(14,165,233,.12)'],'badai'=>['#f87171','rgba(239,68,68,.12)'],'berkabut'=>['#94a3b8','rgba(148,163,184,.08)']][$c->kondisi] ?? ['#94a3b8','rgba(0,0,0,.1)'];
        ?>
        <tr style="border-bottom:1px solid #111827;">
          <td style="padding:12px 20px;color:#475569;font-size:.78rem;"><?= $i+1 ?></td>
          <td style="padding:12px 14px;color:#cbd5e1;font-size:.8rem;font-weight:500;"><?= htmlspecialchars($c->nama_gunung) ?></td>
          <td style="padding:12px 14px;color:#94a3b8;font-size:.8rem;"><?= date('d M Y', strtotime($c->tanggal)) ?></td>
          <td style="padding:12px 14px;color:#e2e8f0;font-size:.8rem;font-weight:700;"><?= $c->suhu ?>°C</td>
          <td style="padding:12px 14px;">
            <span style="padding:3px 10px;background:<?= $kc[1] ?>;color:<?= $kc[0] ?>;border-radius:999px;font-size:.7rem;font-weight:700;"><?= ucfirst($c->kondisi) ?></span>
          </td>
          <td style="padding:12px 14px;color:#94a3b8;font-size:.8rem;"><?= $c->kelembaban ? $c->kelembaban.'%' : '—' ?></td>
          <td style="padding:12px 14px;">
            <div style="display:flex;gap:6px;">
              <a href="<?= base_url('admin/cuaca/edit/'.$c->id_cuaca) ?>"
                 style="padding:6px 12px;background:rgba(14,165,233,.1);color:#38bdf8;border:1px solid rgba(14,165,233,.2);border-radius:6px;font-size:.75rem;text-decoration:none;">
                <i class="fas fa-pen"></i>
              </a>
              <a href="<?= base_url('admin/cuaca/hapus/'.$c->id_cuaca) ?>"
                 onclick="return confirm('Hapus data cuaca ini?')"
                 style="padding:6px 12px;background:rgba(239,68,68,.1);color:#f87171;border:1px solid rgba(239,68,68,.2);border-radius:6px;font-size:.75rem;text-decoration:none;">
                <i class="fas fa-trash"></i>
              </a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</main>
</body>
</html>

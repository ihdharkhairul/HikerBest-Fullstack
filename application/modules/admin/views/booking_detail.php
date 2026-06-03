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
    .navbar { position:fixed;top:0;left:0;right:0;height:60px;z-index:100;background:#0e1117;border-bottom:1px solid #1e2a3a;display:flex;align-items:center;padding:0 24px;gap:14px; }
    .main { padding:88px 32px 40px;max-width:800px;margin:0 auto; }
    .row { display:flex;align-items:center;gap:14px;padding:12px 0;border-bottom:1px solid #1a2235; }
    .row:last-child { border-bottom:none; }
    .row-label { color:#64748b;font-size:.78rem;min-width:150px;flex-shrink:0; }
    .row-value { color:#e2e8f0;font-size:.875rem;font-weight:500; }
  </style>
</head>
<body>
<nav class="navbar">
  <a href="<?= base_url('admin/booking') ?>" style="color:#64748b;text-decoration:none;"><i class="fas fa-arrow-left"></i></a>
  <span style="font-weight:700;color:#fff;font-size:.95rem;">Hiker<span style="color:#64d4a0;">Best</span> <span style="color:#3d5068;font-size:.8rem;">Admin — Detail Booking</span></span>
</nav>

<div class="main">
  <?php if ($this->session->flashdata('sukses')): ?>
  <div style="background:rgba(74,222,128,.1);border:1px solid rgba(74,222,128,.3);color:#4ade80;padding:12px 16px;border-radius:10px;margin-bottom:20px;font-size:.875rem;">
    <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('sukses') ?>
  </div>
  <?php endif; ?>

  <?php
  $st = $booking->status;
  $sc = [
    'pending'      => ['#fbbf24','rgba(245,158,11,.12)','Menunggu Konfirmasi'],
    'dikonfirmasi' => ['#4ade80','rgba(74,222,128,.12)','Dikonfirmasi'],
    'selesai'      => ['#38bdf8','rgba(14,165,233,.12)','Selesai'],
    'ditolak'      => ['#f87171','rgba(239,68,68,.12)', 'Ditolak'],
    'dibatalkan'   => ['#94a3b8','rgba(148,163,184,.1)','Dibatalkan'],
  ][$st] ?? ['#94a3b8','rgba(0,0,0,.1)', ucfirst($st)];
  ?>

  <!-- Header -->
  <div style="background:#0e1117;border:1px solid #1e2a3a;border-radius:16px;padding:24px;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;">
    <div>
      <p style="color:#475569;font-size:.72rem;margin-bottom:4px;">Kode Booking</p>
      <h2 style="color:#4ade80;font-size:1.4rem;font-weight:900;letter-spacing:2px;"><?= htmlspecialchars($booking->kode_booking) ?></h2>
    </div>
    <span style="padding:6px 18px;background:<?= $sc[1] ?>;color:<?= $sc[0] ?>;border-radius:999px;font-size:.8rem;font-weight:700;">
      <?= $sc[2] ?>
    </span>
  </div>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;">

    <!-- Info Pendakian -->
    <div style="background:#0e1117;border:1px solid #1e2a3a;border-radius:14px;padding:20px;">
      <h4 style="color:#e2e8f0;font-weight:700;font-size:.9rem;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid #1e2a3a;">
        <i class="fas fa-mountain" style="color:#4ade80;margin-right:8px;font-size:.85rem;"></i>Info Pendakian
      </h4>
      <div class="row"><span class="row-label">Gunung</span><span class="row-value"><?= htmlspecialchars($booking->nama_gunung) ?></span></div>
      <div class="row"><span class="row-label">Lokasi</span><span class="row-value" style="color:#94a3b8;"><?= htmlspecialchars($booking->lokasi) ?></span></div>
      <div class="row"><span class="row-label">Tanggal</span><span class="row-value"><?= date('D, d F Y', strtotime($booking->tanggal_pendakian)) ?></span></div>
      <div class="row"><span class="row-label">Jumlah Pendaki</span><span class="row-value"><?= $booking->jumlah_pendaki ?> orang</span></div>
      <div class="row"><span class="row-label">Dibuat</span><span class="row-value" style="color:#94a3b8;"><?= date('d M Y, H:i', strtotime($booking->created_at)) ?></span></div>
    </div>

    <!-- Info Pendaki -->
    <div style="background:#0e1117;border:1px solid #1e2a3a;border-radius:14px;padding:20px;">
      <h4 style="color:#e2e8f0;font-weight:700;font-size:.9rem;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid #1e2a3a;">
        <i class="fas fa-user" style="color:#38bdf8;margin-right:8px;font-size:.85rem;"></i>Info Pendaki
      </h4>
      <div class="row"><span class="row-label">Nama</span><span class="row-value"><?= htmlspecialchars($booking->nama) ?></span></div>
      <div class="row"><span class="row-label">Email</span><span class="row-value" style="color:#94a3b8;"><?= htmlspecialchars($booking->email) ?></span></div>
      <div class="row"><span class="row-label">Kontak Darurat</span><span class="row-value"><?= htmlspecialchars($booking->nama_kontak) ?></span></div>
      <?php if ($booking->no_telp_darurat): ?>
      <div class="row"><span class="row-label">No. Darurat</span><span class="row-value"><?= htmlspecialchars($booking->no_telp_darurat) ?></span></div>
      <?php endif; ?>
    </div>
  </div>

  <?php if ($booking->catatan): ?>
  <div style="background:#0e1117;border:1px solid #1e2a3a;border-radius:14px;padding:20px;margin-bottom:20px;">
    <h4 style="color:#e2e8f0;font-weight:700;font-size:.9rem;margin-bottom:10px;"><i class="fas fa-sticky-note" style="color:#fbbf24;margin-right:8px;"></i>Catatan Pendaki</h4>
    <p style="color:#94a3b8;font-size:.875rem;line-height:1.6;"><?= nl2br(htmlspecialchars($booking->catatan)) ?></p>
  </div>
  <?php endif; ?>

  <!-- Tombol Aksi -->
  <div style="background:#0e1117;border:1px solid #1e2a3a;border-radius:14px;padding:20px;">
    <h4 style="color:#e2e8f0;font-weight:700;font-size:.9rem;margin-bottom:16px;">Ubah Status Booking</h4>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
      <?php if ($booking->status === 'pending'): ?>
      <a href="<?= base_url('admin/booking/konfirmasi/'.$booking->id_booking) ?>"
         onclick="return confirm('Konfirmasi booking ini?')"
         style="padding:11px 22px;background:rgba(74,222,128,.15);color:#4ade80;border:1px solid rgba(74,222,128,.3);border-radius:10px;text-decoration:none;font-size:.85rem;font-weight:700;display:inline-flex;align-items:center;gap:6px;">
        <i class="fas fa-check-circle"></i> Konfirmasi
      </a>
      <a href="<?= base_url('admin/booking/tolak/'.$booking->id_booking) ?>"
         onclick="return confirm('Tolak booking ini?')"
         style="padding:11px 22px;background:rgba(239,68,68,.12);color:#f87171;border:1px solid rgba(239,68,68,.3);border-radius:10px;text-decoration:none;font-size:.85rem;font-weight:700;display:inline-flex;align-items:center;gap:6px;">
        <i class="fas fa-times-circle"></i> Tolak
      </a>
      <?php elseif ($booking->status === 'dikonfirmasi'): ?>
      <a href="<?= base_url('admin/booking/selesai/'.$booking->id_booking) ?>"
         onclick="return confirm('Tandai selesai? Sertifikat otomatis dibuat.')"
         style="padding:11px 22px;background:rgba(56,189,248,.12);color:#38bdf8;border:1px solid rgba(56,189,248,.3);border-radius:10px;text-decoration:none;font-size:.85rem;font-weight:700;display:inline-flex;align-items:center;gap:6px;">
        <i class="fas fa-flag-checkered"></i> Tandai Selesai
      </a>
      <?php else: ?>
      <p style="color:#475569;font-size:.85rem;">Booking sudah berstatus: <strong style="color:#94a3b8;"><?= ucfirst($booking->status) ?></strong></p>
      <?php endif; ?>

      <a href="<?= base_url('admin/booking') ?>"
         style="padding:11px 22px;background:#141b26;border:1px solid #2d3f55;color:#94a3b8;border-radius:10px;text-decoration:none;font-size:.85rem;font-weight:600;display:inline-flex;align-items:center;gap:6px;margin-left:auto;">
        <i class="fas fa-arrow-left"></i> Kembali
      </a>
    </div>
  </div>
</div>
</body>
</html>

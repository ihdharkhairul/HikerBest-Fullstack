<?php $this->load->view('home/_header'); ?>

<div style="max-width:1000px;margin:32px auto;padding:0 24px;">

  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
    <div>
      <h1 style="color:#14532d;font-weight:800;font-size:1.5rem;">Booking Saya</h1>
      <p style="color:#4b7055;font-size:.85rem;margin-top:4px;">Kelola semua reservasi pendakianmu</p>
    </div>
    <a href="<?= base_url('gunung') ?>" style="padding:10px 20px;background:#16a34a;color:#fff;border-radius:10px;text-decoration:none;font-weight:700;font-size:.85rem;">
      <i class="fas fa-plus"></i> Booking Baru
    </a>
  </div>

  <!-- Filter Tab Status -->
  <?php
  $status_tabs = [
    ''             => 'Semua',
    'pending'      => 'Menunggu',
    'dikonfirmasi' => 'Dikonfirmasi',
    'selesai'      => 'Selesai',
    'dibatalkan'   => 'Dibatalkan',
  ];
  $aktif = $this->input->get('status') ?? '';
  ?>
  <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px;">
    <?php foreach ($status_tabs as $val => $label): ?>
    <a href="<?= base_url('user/booking?status='.$val) ?>"
       style="padding:7px 16px;border-radius:999px;font-size:.78rem;font-weight:600;text-decoration:none;
       <?= $aktif===$val ? 'background:#16a34a;color:#fff;' : 'background:#fff;border:1px solid rgba(34,197,94,.25);color:#4b7055;' ?>">
      <?= $label ?>
    </a>
    <?php endforeach; ?>
  </div>

  <?php
  $filtered = array_filter((array)$booking, function($b) use ($aktif) {
    return $aktif === '' || $b->status === $aktif;
  });
  ?>

  <?php if (empty($filtered)): ?>
  <div style="background:#fff;border:1px solid rgba(34,197,94,.15);border-radius:20px;padding:72px;text-align:center;">
    <i class="fas fa-calendar-xmark" style="font-size:2.5rem;color:#d1d5db;margin-bottom:16px;display:block;"></i>
    <h3 style="color:#14532d;font-weight:700;margin-bottom:8px;">Belum Ada Booking</h3>
    <p style="color:#4b7055;font-size:.875rem;margin-bottom:20px;">Mulai rencanakan pendakianmu sekarang</p>
    <a href="<?= base_url('gunung') ?>" style="padding:12px 28px;background:#16a34a;color:#fff;border-radius:12px;text-decoration:none;font-weight:700;">
      Jelajahi Gunung
    </a>
  </div>
  <?php else: ?>
  <div style="display:flex;flex-direction:column;gap:14px;">
    <?php foreach ($filtered as $b):
      $st = $b->status;
      $st_cfg = [
        'pending'      => ['#92400e','#fef3c7','Menunggu Konfirmasi','fa-clock'],
        'dikonfirmasi' => ['#166534','#dcfce7','Dikonfirmasi',       'fa-check-circle'],
        'selesai'      => ['#1e3a5f','#dbeafe','Selesai',            'fa-flag-checkered'],
        'ditolak'      => ['#991b1b','#fee2e2','Ditolak',            'fa-times-circle'],
        'dibatalkan'   => ['#374151','#f3f4f6','Dibatalkan',         'fa-ban'],
      ][$st] ?? ['#374151','#f3f4f6', ucfirst($st), 'fa-circle'];
    ?>
    <div style="background:#fff;border:1px solid rgba(34,197,94,.15);border-radius:18px;overflow:hidden;">
      <div style="display:flex;align-items:center;gap:16px;padding:20px 24px;border-bottom:1px solid rgba(34,197,94,.07);">
        <!-- Cover Gunung -->
        <div style="width:64px;height:64px;border-radius:12px;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,#bbf7d0,#4ade80);display:flex;align-items:center;justify-content:center;">
          <?php if ($b->gambar): ?>
          <img src="<?= base_url('assets/uploads/gunung/'.$b->gambar) ?>" style="width:100%;height:100%;object-fit:cover;">
          <?php else: ?>
          <i class="fas fa-mountain" style="color:#16a34a;font-size:1.3rem;"></i>
          <?php endif; ?>
        </div>

        <div style="flex:1;min-width:0;">
          <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:4px;">
            <h4 style="color:#14532d;font-weight:700;font-size:.95rem;"><?= htmlspecialchars($b->nama_gunung) ?></h4>
            <span style="padding:3px 10px;background:<?= $st_cfg[1] ?>;color:<?= $st_cfg[0] ?>;border-radius:999px;font-size:.68rem;font-weight:700;display:inline-flex;align-items:center;gap:4px;">
              <i class="fas <?= $st_cfg[3] ?>" style="font-size:.6rem;"></i><?= $st_cfg[2] ?>
            </span>
          </div>
          <div style="display:flex;flex-wrap:wrap;gap:10px;">
            <span style="color:#4b7055;font-size:.78rem;"><i class="fas fa-tag" style="color:#22c55e;margin-right:4px;font-size:.65rem;"></i><?= htmlspecialchars($b->kode_booking) ?></span>
            <span style="color:#4b7055;font-size:.78rem;"><i class="fas fa-calendar" style="color:#22c55e;margin-right:4px;font-size:.65rem;"></i><?= date('d M Y', strtotime($b->tanggal_pendakian)) ?></span>
            <span style="color:#4b7055;font-size:.78rem;"><i class="fas fa-users" style="color:#22c55e;margin-right:4px;font-size:.65rem;"></i><?= $b->jumlah_pendaki ?> pendaki</span>
            <span style="color:#4b7055;font-size:.78rem;"><i class="fas fa-clock" style="color:#22c55e;margin-right:4px;font-size:.65rem;"></i>Dibuat <?= date('d M Y', strtotime($b->created_at)) ?></span>
          </div>
        </div>

        <!-- Aksi -->
        <div style="display:flex;flex-direction:column;gap:8px;flex-shrink:0;">
          <a href="<?= base_url('booking/status/'.$b->kode_booking) ?>"
             style="padding:8px 16px;background:#f0faf4;border:1px solid rgba(34,197,94,.25);color:#14532d;border-radius:8px;text-decoration:none;font-size:.78rem;font-weight:600;text-align:center;">
            <i class="fas fa-eye" style="margin-right:4px;"></i>Detail
          </a>
          <?php if ($b->status === 'pending'): ?>
          <a href="<?= base_url('booking/batalkan/'.$b->id_booking) ?>"
             onclick="return confirm('Batalkan booking <?= htmlspecialchars($b->kode_booking) ?>?')"
             style="padding:8px 16px;background:#fee2e2;border:1px solid rgba(239,68,68,.2);color:#991b1b;border-radius:8px;text-decoration:none;font-size:.78rem;font-weight:600;text-align:center;">
            <i class="fas fa-times" style="margin-right:4px;"></i>Batalkan
          </a>
          <?php endif; ?>
        </div>
      </div>

      <?php if ($b->catatan): ?>
      <div style="padding:10px 24px;background:#f8fffe;">
        <p style="color:#4b7055;font-size:.78rem;"><i class="fas fa-sticky-note" style="color:#22c55e;margin-right:6px;"></i><?= htmlspecialchars($b->catatan) ?></p>
      </div>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

<?php $this->load->view('home/_footer_script'); ?>

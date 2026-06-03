<?php $this->load->view('home/_header'); ?>

<div style="max-width:680px;margin:40px auto;padding:0 24px;">

  <?php
  $st = $booking->status;
  $st_cfg = [
    'pending'      => ['#92400e','#fef3c7','#f59e0b','fa-clock',           'Menunggu Konfirmasi', 'Booking Anda sedang menunggu konfirmasi admin. Biasanya diproses dalam 1×24 jam.'],
    'dikonfirmasi' => ['#166534','#dcfce7','#16a34a','fa-check-circle',    'Booking Dikonfirmasi','Booking Anda telah dikonfirmasi. Selamat bersiap mendaki!'],
    'selesai'      => ['#1e3a5f','#dbeafe','#0ea5e9','fa-flag-checkered',  'Pendakian Selesai',   'Selamat! Anda telah menyelesaikan pendakian. Cek sertifikat Anda.'],
    'ditolak'      => ['#991b1b','#fee2e2','#ef4444','fa-times-circle',    'Booking Ditolak',     'Maaf, booking Anda ditolak. Silakan hubungi admin atau coba tanggal lain.'],
    'dibatalkan'   => ['#374151','#f3f4f6','#6b7280','fa-ban',             'Booking Dibatalkan',  'Booking ini telah dibatalkan.'],
  ][$st] ?? ['#374151','#f3f4f6','#6b7280','fa-circle', ucfirst($st), ''];
  ?>

  <!-- Status Card -->
  <div style="background:#fff;border:2px solid <?= $st_cfg[2] ?>40;border-radius:24px;overflow:hidden;margin-bottom:20px;">

    <!-- Header Status -->
    <div style="background:<?= $st_cfg[1] ?>;padding:28px;text-align:center;border-bottom:1px solid <?= $st_cfg[2] ?>20;">
      <div style="width:64px;height:64px;background:<?= $st_cfg[2] ?>;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
        <i class="fas <?= $st_cfg[3] ?>" style="color:#fff;font-size:1.5rem;"></i>
      </div>
      <h2 style="color:<?= $st_cfg[0] ?>;font-weight:800;font-size:1.3rem;margin-bottom:8px;"><?= $st_cfg[4] ?></h2>
      <p style="color:<?= $st_cfg[0] ?>;font-size:.875rem;opacity:.8;"><?= $st_cfg[5] ?></p>
    </div>

    <!-- Detail Booking -->
    <div style="padding:24px;">
      <div style="text-align:center;margin-bottom:20px;">
        <div style="font-size:.75rem;color:#4b7055;margin-bottom:4px;">Kode Booking</div>
        <div style="font-size:1.4rem;font-weight:900;color:#14532d;letter-spacing:2px;"><?= htmlspecialchars($booking->kode_booking) ?></div>
      </div>

      <div style="display:flex;flex-direction:column;gap:0;border-top:1px solid rgba(34,197,94,.1);">
        <?php
        $rows = [
          ['fa-mountain',       'Gunung',            htmlspecialchars($booking->nama_gunung)],
          ['fa-map-marker-alt', 'Lokasi',            htmlspecialchars($booking->lokasi)],
          ['fa-calendar-day',   'Tanggal Pendakian', date('D, d F Y', strtotime($booking->tanggal_pendakian))],
          ['fa-users',          'Jumlah Pendaki',    $booking->jumlah_pendaki.' orang'],
          ['fa-user',           'Nama Kontak',       htmlspecialchars($booking->nama_kontak)],
          ['fa-clock',          'Dibuat Pada',       date('d M Y H:i', strtotime($booking->created_at))],
        ];
        foreach ($rows as $r): ?>
        <div style="display:flex;align-items:center;gap:14px;padding:12px 0;border-bottom:1px solid rgba(34,197,94,.06);">
          <div style="width:32px;height:32px;background:#f0faf4;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="fas <?= $r[0] ?>" style="color:#16a34a;font-size:.8rem;"></i>
          </div>
          <div style="flex:1;">
            <div style="color:#4b7055;font-size:.72rem;"><?= $r[1] ?></div>
            <div style="color:#14532d;font-weight:600;font-size:.875rem;"><?= $r[2] ?></div>
          </div>
        </div>
        <?php endforeach; ?>

        <?php if ($booking->catatan): ?>
        <div style="padding:12px 0;">
          <div style="color:#4b7055;font-size:.72rem;margin-bottom:4px;">Catatan</div>
          <div style="color:#14532d;font-size:.875rem;"><?= htmlspecialchars($booking->catatan) ?></div>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Aksi -->
  <div style="display:flex;flex-direction:column;gap:10px;">
    <?php if ($st === 'selesai'): ?>
    <a href="<?= base_url('user/sertifikat') ?>"
       style="display:block;text-align:center;padding:14px;background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;border-radius:14px;font-weight:700;text-decoration:none;">
      <i class="fas fa-certificate" style="margin-right:8px;"></i>Lihat Sertifikat
    </a>
    <?php endif; ?>

    <a href="<?= base_url('user/booking') ?>"
       style="display:block;text-align:center;padding:12px;background:#f0faf4;border:1px solid rgba(34,197,94,.2);color:#14532d;border-radius:12px;font-weight:600;text-decoration:none;">
      <i class="fas fa-list" style="margin-right:6px;"></i>Semua Booking Saya
    </a>

    <a href="<?= base_url('gunung') ?>"
       style="display:block;text-align:center;padding:12px;background:#fff;border:1px solid rgba(34,197,94,.2);color:#4b7055;border-radius:12px;font-weight:600;text-decoration:none;">
      <i class="fas fa-compass" style="margin-right:6px;"></i>Jelajahi Gunung Lain
    </a>
  </div>

  <!-- Checklist reminder -->
  <?php if (in_array($st, ['pending','dikonfirmasi'])): ?>
  <div style="margin-top:20px;background:#fff8f0;border:1px solid rgba(245,158,11,.25);border-radius:14px;padding:18px;">
    <h5 style="color:#92400e;font-weight:700;font-size:.875rem;margin-bottom:10px;">
      <i class="fas fa-list-check" style="margin-right:6px;"></i>Jangan Lupa Siapkan Peralatan!
    </h5>
    <p style="color:#92400e;font-size:.8rem;line-height:1.6;margin-bottom:12px;">
      Persiapan yang baik adalah kunci keselamatan pendakian. Gunakan checklist peralatan kami.
    </p>
    <a href="<?= base_url('peralatan/checklist') ?>"
       style="display:inline-flex;align-items:center;gap:6px;padding:9px 18px;background:#f59e0b;color:#fff;border-radius:8px;text-decoration:none;font-size:.8rem;font-weight:700;">
      <i class="fas fa-check-square"></i>Buka Checklist
    </a>
  </div>
  <?php endif; ?>
</div>

<?php $this->load->view('home/_footer_script'); ?>

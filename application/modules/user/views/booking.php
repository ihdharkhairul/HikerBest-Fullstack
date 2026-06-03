<?php $this->load->view('home/_header'); ?>
<?php
// View ini identik dengan booking/views/index.php tapi diakses dari /user/booking
// Reuse logic yang sama
?>
<div style="max-width:1000px;margin:32px auto;padding:0 24px;">

  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
    <div>
      <div style="font-size:.8rem;color:#4b7055;margin-bottom:4px;">
        <a href="<?= base_url('user/dashboard') ?>" style="color:#16a34a;text-decoration:none;">Dashboard</a> › Booking Saya
      </div>
      <h1 style="color:#14532d;font-weight:800;font-size:1.5rem;">Booking Saya</h1>
    </div>
    <a href="<?= base_url('gunung') ?>" style="padding:10px 20px;background:#16a34a;color:#fff;border-radius:10px;text-decoration:none;font-weight:700;font-size:.85rem;">
      <i class="fas fa-plus"></i> Booking Baru
    </a>
  </div>

  <?php if (empty($booking)): ?>
  <div style="background:#fff;border:1px solid rgba(34,197,94,.15);border-radius:20px;padding:72px;text-align:center;">
    <i class="fas fa-calendar-xmark" style="font-size:2.5rem;color:#d1d5db;margin-bottom:16px;display:block;"></i>
    <h3 style="color:#14532d;font-weight:700;margin-bottom:8px;">Belum Ada Booking</h3>
    <p style="color:#4b7055;font-size:.875rem;margin-bottom:20px;">Mulai rencanakan pendakianmu dengan menjelajahi daftar gunung</p>
    <a href="<?= base_url('gunung') ?>" style="padding:12px 28px;background:#16a34a;color:#fff;border-radius:12px;text-decoration:none;font-weight:700;">
      <i class="fas fa-compass" style="margin-right:6px;"></i>Jelajahi Gunung
    </a>
  </div>
  <?php else: ?>

  <!-- Ringkasan stat -->
  <?php
    $count_pending      = count(array_filter((array)$booking, fn($b) => $b->status === 'pending'));
    $count_dikonfirmasi = count(array_filter((array)$booking, fn($b) => $b->status === 'dikonfirmasi'));
    $count_selesai      = count(array_filter((array)$booking, fn($b) => $b->status === 'selesai'));
  ?>
  <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:20px;">
    <div style="background:#fff;border:1px solid rgba(34,197,94,.15);border-radius:12px;padding:14px 20px;min-width:120px;">
      <div style="font-size:1.3rem;font-weight:800;color:#14532d;"><?= count($booking) ?></div>
      <div style="color:#4b7055;font-size:.72rem;">Total</div>
    </div>
    <div style="background:#fef3c7;border:1px solid #fcd34d;border-radius:12px;padding:14px 20px;min-width:120px;">
      <div style="font-size:1.3rem;font-weight:800;color:#92400e;"><?= $count_pending ?></div>
      <div style="color:#92400e;font-size:.72rem;">Menunggu</div>
    </div>
    <div style="background:#dcfce7;border:1px solid #86efac;border-radius:12px;padding:14px 20px;min-width:120px;">
      <div style="font-size:1.3rem;font-weight:800;color:#166534;"><?= $count_dikonfirmasi ?></div>
      <div style="color:#166534;font-size:.72rem;">Dikonfirmasi</div>
    </div>
    <div style="background:#dbeafe;border:1px solid #93c5fd;border-radius:12px;padding:14px 20px;min-width:120px;">
      <div style="font-size:1.3rem;font-weight:800;color:#1e3a5f;"><?= $count_selesai ?></div>
      <div style="color:#1e3a5f;font-size:.72rem;">Selesai</div>
    </div>
  </div>

  <!-- Daftar -->
  <div style="display:flex;flex-direction:column;gap:12px;">
    <?php foreach ($booking as $b):
      $st = $b->status;
      $st_cfg = [
        'pending'      => ['#92400e','#fef3c7','Menunggu','fa-clock'],
        'dikonfirmasi' => ['#166534','#dcfce7','Dikonfirmasi','fa-check-circle'],
        'selesai'      => ['#1e3a5f','#dbeafe','Selesai','fa-flag-checkered'],
        'ditolak'      => ['#991b1b','#fee2e2','Ditolak','fa-times-circle'],
        'dibatalkan'   => ['#374151','#f3f4f6','Dibatalkan','fa-ban'],
      ][$st] ?? ['#374151','#f3f4f6', ucfirst($st), 'fa-circle'];
    ?>
    <div style="background:#fff;border:1px solid rgba(34,197,94,.12);border-radius:16px;padding:18px 22px;display:flex;align-items:center;gap:16px;flex-wrap:wrap;">

      <div style="width:56px;height:56px;background:#f0faf4;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden;">
        <?php if ($b->gambar): ?>
        <img src="<?= base_url('assets/uploads/gunung/'.$b->gambar) ?>" style="width:100%;height:100%;object-fit:cover;">
        <?php else: ?>
        <i class="fas fa-mountain" style="color:#16a34a;font-size:1.1rem;"></i>
        <?php endif; ?>
      </div>

      <div style="flex:1;min-width:200px;">
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:6px;">
          <h4 style="color:#14532d;font-weight:700;font-size:.9rem;margin:0;"><?= htmlspecialchars($b->nama_gunung) ?></h4>
          <span style="padding:2px 10px;background:<?= $st_cfg[1] ?>;color:<?= $st_cfg[0] ?>;border-radius:999px;font-size:.65rem;font-weight:700;display:inline-flex;align-items:center;gap:3px;">
            <i class="fas <?= $st_cfg[3] ?>" style="font-size:.55rem;"></i><?= $st_cfg[2] ?>
          </span>
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:10px;">
          <span style="color:#4b7055;font-size:.75rem;"><i class="fas fa-tag" style="color:#22c55e;margin-right:3px;font-size:.65rem;"></i><?= htmlspecialchars($b->kode_booking) ?></span>
          <span style="color:#4b7055;font-size:.75rem;"><i class="fas fa-calendar" style="color:#22c55e;margin-right:3px;font-size:.65rem;"></i><?= date('d M Y', strtotime($b->tanggal_pendakian)) ?></span>
          <span style="color:#4b7055;font-size:.75rem;"><i class="fas fa-users" style="color:#22c55e;margin-right:3px;font-size:.65rem;"></i><?= $b->jumlah_pendaki ?> pendaki</span>
        </div>
      </div>

      <div style="display:flex;gap:8px;flex-shrink:0;">
        <a href="<?= base_url('booking/status/'.$b->kode_booking) ?>"
           style="padding:8px 14px;background:#f0faf4;border:1px solid rgba(34,197,94,.2);color:#14532d;border-radius:8px;text-decoration:none;font-size:.75rem;font-weight:600;">
          <i class="fas fa-eye" style="margin-right:4px;"></i>Detail
        </a>
        <?php if ($b->status === 'pending'): ?>
        <a href="<?= base_url('booking/batalkan/'.$b->id_booking) ?>"
           onclick="return confirm('Batalkan booking <?= htmlspecialchars($b->kode_booking) ?>?')"
           style="padding:8px 14px;background:#fee2e2;border:1px solid rgba(239,68,68,.2);color:#991b1b;border-radius:8px;text-decoration:none;font-size:.75rem;font-weight:600;">
          <i class="fas fa-times" style="margin-right:4px;"></i>Batal
        </a>
        <?php endif; ?>
        <?php if ($b->status === 'selesai'): ?>
        <a href="<?= base_url('user/sertifikat') ?>"
           style="padding:8px 14px;background:#fef3c7;border:1px solid rgba(245,158,11,.3);color:#92400e;border-radius:8px;text-decoration:none;font-size:.75rem;font-weight:600;">
          <i class="fas fa-certificate" style="margin-right:4px;"></i>Sertifikat
        </a>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

<?php $this->load->view('home/_footer_script'); ?>

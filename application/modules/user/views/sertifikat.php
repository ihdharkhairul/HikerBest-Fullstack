<?php $this->load->view('home/_header'); ?>

<div style="max-width:1000px;margin:32px auto;padding:0 24px;">

  <div style="margin-bottom:24px;">
    <h1 style="color:#14532d;font-weight:800;font-size:1.5rem;">Sertifikat Pendakian</h1>
    <p style="color:#4b7055;font-size:.85rem;margin-top:4px;">Bukti nyata setiap puncak yang telah kamu taklukkan</p>
  </div>

  <?php if (empty($sertifikat)): ?>
  <div style="background:#fff;border:1px solid rgba(34,197,94,.18);border-radius:20px;padding:72px;text-align:center;">
    <i class="fas fa-certificate" style="font-size:3rem;color:#fcd34d;margin-bottom:16px;display:block;"></i>
    <h3 style="color:#14532d;font-weight:700;margin-bottom:8px;">Belum Ada Sertifikat</h3>
    <p style="color:#4b7055;font-size:.875rem;margin-bottom:20px;">Selesaikan pendakianmu untuk mendapatkan sertifikat resmi</p>
    <a href="<?= base_url('gunung') ?>" style="padding:12px 24px;background:#16a34a;color:#fff;border-radius:12px;text-decoration:none;font-weight:700;">
      Mulai Mendaki
    </a>
  </div>

  <?php else: ?>
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px;">
    <?php foreach ($sertifikat as $s): ?>
    <div style="background:#fff;border:1px solid rgba(245,158,11,.25);border-radius:20px;overflow:hidden;position:relative;">

      <!-- Header certificate -->
      <div style="background:linear-gradient(135deg,#1c1917 0%,#292524 100%);padding:24px;text-align:center;position:relative;">
        <div style="width:56px;height:56px;background:linear-gradient(135deg,#f59e0b,#d97706);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
          <i class="fas fa-certificate" style="color:#fff;font-size:1.4rem;"></i>
        </div>
        <p style="color:#fbbf24;font-size:.68rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;margin-bottom:4px;">Sertifikat Resmi</p>
        <p style="color:rgba(255,255,255,.5);font-size:.7rem;"><?= htmlspecialchars($s->no_sertifikat) ?></p>
        <!-- Ribbon pojok -->
        <div style="position:absolute;top:0;right:0;width:0;height:0;border-style:solid;border-width:0 48px 48px 0;border-color:transparent #f59e0b transparent transparent;"></div>
        <i class="fas fa-star" style="position:absolute;top:6px;right:7px;color:#fff;font-size:.6rem;"></i>
      </div>

      <!-- Body -->
      <div style="padding:20px;">
        <h4 style="color:#14532d;font-weight:800;font-size:1rem;margin-bottom:4px;"><?= htmlspecialchars($s->nama_gunung) ?></h4>
        <p style="color:#4b7055;font-size:.78rem;margin-bottom:12px;"><i class="fas fa-map-marker-alt" style="color:#22c55e;margin-right:4px;"></i><?= htmlspecialchars($s->lokasi) ?></p>

        <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px;">
          <span style="background:#fef3c7;color:#92400e;padding:3px 10px;border-radius:6px;font-size:.7rem;font-weight:600;">
            <i class="fas fa-mountain" style="font-size:.65rem;margin-right:3px;"></i><?= number_format($s->ketinggian) ?> mdpl
          </span>
          <span style="background:#fef3c7;color:#92400e;padding:3px 10px;border-radius:6px;font-size:.7rem;font-weight:600;">
            <i class="fas fa-calendar-check" style="font-size:.65rem;margin-right:3px;"></i><?= date('d M Y', strtotime($s->tanggal_selesai)) ?>
          </span>
        </div>

        <a href="<?= base_url('user/sertifikat/'.$s->id_sertifikat) ?>"
           style="display:block;text-align:center;padding:10px;background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;border-radius:10px;text-decoration:none;font-size:.82rem;font-weight:700;">
          <i class="fas fa-download" style="margin-right:6px;"></i>Lihat & Unduh
        </a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

<?php $this->load->view('home/_footer_script'); ?>

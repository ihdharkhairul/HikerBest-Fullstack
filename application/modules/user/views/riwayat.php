<?php $this->load->view('home/_header'); ?>

<div style="max-width:1000px;margin:32px auto;padding:0 24px;">

  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
    <div>
      <h1 style="color:#14532d;font-weight:800;font-size:1.5rem;">Riwayat Pendakian</h1>
      <p style="color:#4b7055;font-size:.85rem;margin-top:4px;">Semua perjalanan pendakianmu tercatat di sini</p>
    </div>
    <a href="<?= base_url('gunung') ?>" style="padding:10px 20px;background:#16a34a;color:#fff;border-radius:10px;text-decoration:none;font-weight:700;font-size:.85rem;">
      <i class="fas fa-plus"></i> Pendakian Baru
    </a>
  </div>

  <?php if (empty($riwayat)): ?>
  <div style="background:#fff;border:1px solid rgba(34,197,94,.18);border-radius:20px;padding:72px;text-align:center;">
    <i class="fas fa-route" style="font-size:3rem;color:#d1d5db;margin-bottom:16px;display:block;"></i>
    <h3 style="color:#14532d;font-weight:700;margin-bottom:8px;">Belum Ada Riwayat</h3>
    <p style="color:#4b7055;font-size:.875rem;margin-bottom:20px;">Mulai petualanganmu dengan mendaki gunung pertama</p>
    <a href="<?= base_url('gunung') ?>" style="padding:12px 24px;background:#16a34a;color:#fff;border-radius:12px;text-decoration:none;font-weight:700;">
      Jelajahi Gunung
    </a>
  </div>

  <?php else: ?>

  <!-- Statistik kecil -->
  <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:24px;">
    <div style="background:#dcfce7;border:1px solid #86efac;border-radius:12px;padding:14px 20px;min-width:130px;">
      <div style="font-size:1.4rem;font-weight:800;color:#14532d;"><?= count($riwayat) ?></div>
      <div style="color:#4b7055;font-size:.75rem;">Total Pendakian</div>
    </div>
    <?php
      $gunung_unik = count(array_unique(array_column((array)$riwayat, 'id_gunung')));
      $tertinggi   = max(array_column((array)$riwayat, 'ketinggian'));
    ?>
    <div style="background:#ede9fe;border:1px solid #c4b5fd;border-radius:12px;padding:14px 20px;min-width:130px;">
      <div style="font-size:1.4rem;font-weight:800;color:#5b21b6;"><?= $gunung_unik ?></div>
      <div style="color:#6b7280;font-size:.75rem;">Gunung Berbeda</div>
    </div>
    <div style="background:#fef3c7;border:1px solid #fcd34d;border-radius:12px;padding:14px 20px;min-width:130px;">
      <div style="font-size:1.4rem;font-weight:800;color:#92400e;"><?= number_format($tertinggi) ?></div>
      <div style="color:#6b7280;font-size:.75rem;">Ketinggian Tertinggi (mdpl)</div>
    </div>
  </div>

  <!-- Daftar Riwayat -->
  <div style="display:flex;flex-direction:column;gap:14px;">
    <?php foreach ($riwayat as $r): ?>
    <div style="background:#fff;border:1px solid rgba(34,197,94,.18);border-radius:16px;padding:20px;display:flex;align-items:center;gap:18px;">

      <div style="width:68px;height:68px;border-radius:14px;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,#bbf7d0,#4ade80);display:flex;align-items:center;justify-content:center;">
        <?php if ($r->gambar): ?>
        <img src="<?= base_url('assets/uploads/gunung/'.$r->gambar) ?>" style="width:100%;height:100%;object-fit:cover;">
        <?php else: ?>
        <i class="fas fa-mountain" style="color:#16a34a;font-size:1.4rem;"></i>
        <?php endif; ?>
      </div>

      <div style="flex:1;min-width:0;">
        <h4 style="color:#14532d;font-weight:700;font-size:.95rem;margin-bottom:4px;"><?= htmlspecialchars($r->nama_gunung) ?></h4>
        <p style="color:#4b7055;font-size:.78rem;margin-bottom:6px;"><i class="fas fa-map-marker-alt" style="color:#22c55e;margin-right:4px;"></i><?= htmlspecialchars($r->lokasi) ?></p>
        <div style="display:flex;flex-wrap:wrap;gap:8px;">
          <span style="background:#f0faf4;border:1px solid rgba(34,197,94,.2);color:#166534;padding:3px 10px;border-radius:6px;font-size:.7rem;font-weight:600;">
            <i class="fas fa-mountain" style="font-size:.65rem;margin-right:3px;"></i><?= number_format($r->ketinggian) ?> mdpl
          </span>
          <span style="background:#f0faf4;border:1px solid rgba(34,197,94,.2);color:#166534;padding:3px 10px;border-radius:6px;font-size:.7rem;font-weight:600;">
            <i class="fas fa-calendar" style="font-size:.65rem;margin-right:3px;"></i><?= date('d M Y', strtotime($r->tanggal_mulai)) ?>
          </span>
          <?php if ($r->tanggal_selesai && $r->tanggal_selesai !== $r->tanggal_mulai): ?>
          <span style="background:#f0faf4;border:1px solid rgba(34,197,94,.2);color:#166634;padding:3px 10px;border-radius:6px;font-size:.7rem;">
            s/d <?= date('d M Y', strtotime($r->tanggal_selesai)) ?>
          </span>
          <?php endif; ?>
        </div>
      </div>

      <div style="text-align:right;flex-shrink:0;">
        <span style="display:inline-flex;align-items:center;gap:6px;padding:5px 14px;background:#dcfce7;color:#166534;border-radius:999px;font-size:.75rem;font-weight:700;">
          <i class="fas fa-check-circle"></i> Selesai
        </span>
        <div style="margin-top:8px;">
          <a href="<?= base_url('gunung/'.$r->id_gunung) ?>" style="color:#16a34a;font-size:.75rem;text-decoration:none;">Lihat Gunung →</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

<?php $this->load->view('home/_footer_script'); ?>

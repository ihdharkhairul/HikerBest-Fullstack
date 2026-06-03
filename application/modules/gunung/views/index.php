<?php $this->load->view('home/_header'); ?>

<div style="max-width:1200px;margin:32px auto;padding:0 24px;">

  <!-- Hero kecil -->
  <div style="background:linear-gradient(135deg,#052e16,#14532d);border-radius:20px;padding:32px;margin-bottom:28px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
    <div>
      <h1 style="color:#fff;font-size:1.6rem;font-weight:800;margin-bottom:6px;">Destinasi Gunung</h1>
      <p style="color:rgba(255,255,255,.7);font-size:.875rem;"><?= count($daftar) ?> gunung tersedia di Jawa Barat</p>
    </div>
    <div style="display:flex;gap:10px;">
      <a href="<?= base_url('cuaca') ?>"     style="padding:10px 18px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);color:#fff;border-radius:10px;text-decoration:none;font-size:.8rem;font-weight:600;">
        <i class="fas fa-cloud-sun" style="margin-right:6px;"></i>Cek Cuaca
      </a>
    </div>
  </div>

  <!-- Filter -->
  <div style="background:#fff;border:1px solid rgba(34,197,94,.15);border-radius:14px;padding:16px 20px;margin-bottom:24px;display:flex;flex-wrap:wrap;gap:14px;align-items:center;">
    <form method="get" action="<?= base_url('gunung') ?>" style="display:flex;flex-wrap:wrap;gap:10px;flex:1;align-items:center;">
      <div style="position:relative;flex:1;min-width:200px;">
        <i class="fas fa-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#9ca3af;font-size:.8rem;"></i>
        <input type="text" name="q" placeholder="Cari nama gunung..." value="<?= htmlspecialchars($filter['search'] ?? '') ?>"
               style="width:100%;padding:10px 12px 10px 36px;border:1px solid rgba(34,197,94,.25);border-radius:8px;font-family:inherit;font-size:.875rem;color:#14532d;outline:none;"
               onfocus="this.style.borderColor='#16a34a'" onblur="this.style.borderColor='rgba(34,197,94,.25)'">
      </div>
      <select name="kesulitan" style="padding:10px 14px;border:1px solid rgba(34,197,94,.25);border-radius:8px;font-family:inherit;font-size:.875rem;color:#14532d;outline:none;background:#fff;"
              onfocus="this.style.borderColor='#16a34a'" onblur="this.style.borderColor='rgba(34,197,94,.25)'">
        <option value="">Semua Tingkat</option>
        <?php foreach (['mudah','sedang','sulit'] as $k): ?>
        <option value="<?= $k ?>" <?= ($filter['kesulitan'] ?? '') === $k ? 'selected' : '' ?>><?= ucfirst($k) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" style="padding:10px 20px;background:#16a34a;color:#fff;border:none;border-radius:8px;font-family:inherit;font-size:.875rem;font-weight:600;cursor:pointer;">
        <i class="fas fa-filter" style="margin-right:4px;"></i>Filter
      </button>
      <?php if (!empty($filter['search']) || !empty($filter['kesulitan'])): ?>
      <a href="<?= base_url('gunung') ?>" style="padding:10px 16px;background:#f3f4f6;color:#6b7280;border-radius:8px;text-decoration:none;font-size:.8rem;">
        <i class="fas fa-times" style="margin-right:4px;"></i>Reset
      </a>
      <?php endif; ?>
    </form>
  </div>

  <!-- Grid -->
  <?php if (empty($daftar)): ?>
  <div style="text-align:center;padding:72px 20px;">
    <i class="fas fa-mountain" style="font-size:2.5rem;color:#d1d5db;margin-bottom:16px;display:block;"></i>
    <h3 style="color:#14532d;font-weight:700;margin-bottom:8px;">Gunung Tidak Ditemukan</h3>
    <p style="color:#4b7055;font-size:.875rem;"><a href="<?= base_url('gunung') ?>" style="color:#16a34a;">Reset filter</a> untuk melihat semua gunung</p>
  </div>
  <?php else: ?>
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px;">
    <?php foreach ($daftar as $g):
      $badge_color = $g->tingkat_kesulitan === 'mudah' ? '#16a34a' : ($g->tingkat_kesulitan === 'sedang' ? '#d97706' : '#dc2626');
    ?>
    <div style="background:#fff;border:1px solid rgba(34,197,94,.15);border-radius:18px;overflow:hidden;transition:transform .25s,box-shadow .25s;" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(34,197,94,.12)'" onmouseout="this.style.transform='none';this.style.boxShadow='none'">

      <!-- Cover -->
      <div style="height:180px;background:linear-gradient(135deg,#bbf7d0,#4ade80);position:relative;overflow:hidden;display:flex;align-items:center;justify-content:center;">
        <?php if ($g->gambar): ?>
        <img src="<?= base_url('assets/uploads/gunung/'.$g->gambar) ?>" alt="<?= htmlspecialchars($g->nama_gunung) ?>" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;">
        <?php else: ?>
        <i class="fas fa-mountain" style="font-size:2.5rem;color:rgba(22,163,74,.4);"></i>
        <?php endif; ?>
        <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(5,46,22,.75) 0%,transparent 55%);"></div>
        <span style="position:absolute;top:12px;left:12px;background:<?= $badge_color ?>;color:#fff;padding:4px 12px;border-radius:999px;font-size:.68rem;font-weight:700;"><?= ucfirst($g->tingkat_kesulitan) ?></span>
        <div style="position:absolute;bottom:12px;left:14px;color:rgba(255,255,255,.9);font-size:.78rem;font-weight:600;">
          <i class="fas fa-mountain" style="font-size:.7rem;margin-right:4px;"></i><?= number_format($g->ketinggian) ?> mdpl
        </div>
      </div>

      <!-- Body -->
      <div style="padding:18px 20px 20px;">
        <h3 style="color:#14532d;font-weight:800;font-size:1rem;margin-bottom:4px;"><?= htmlspecialchars($g->nama_gunung) ?></h3>
        <p style="color:#4b7055;font-size:.78rem;margin-bottom:10px;display:flex;align-items:center;gap:4px;">
          <i class="fas fa-map-marker-alt" style="color:#22c55e;font-size:.65rem;"></i><?= htmlspecialchars($g->lokasi) ?>
        </p>
        <p style="color:#4b7055;font-size:.82rem;line-height:1.6;margin-bottom:14px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
          <?= htmlspecialchars($g->deskripsi ?? '') ?>
        </p>

        <div style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap;">
          <span style="background:#f0faf4;border:1px solid rgba(34,197,94,.2);color:#166534;padding:3px 10px;border-radius:6px;font-size:.7rem;font-weight:600;">
            <i class="fas fa-users" style="font-size:.6rem;margin-right:3px;"></i>Kuota <?= $g->kuota_per_hari ?>/hari
          </span>
          <?php if ($g->status === 'aktif'): ?>
          <span style="background:#dcfce7;color:#166534;padding:3px 10px;border-radius:6px;font-size:.7rem;font-weight:700;">
            <i class="fas fa-circle" style="font-size:.5rem;margin-right:3px;"></i>Buka
          </span>
          <?php else: ?>
          <span style="background:#fee2e2;color:#991b1b;padding:3px 10px;border-radius:6px;font-size:.7rem;font-weight:700;">
            <i class="fas fa-lock" style="font-size:.6rem;margin-right:3px;"></i>Tutup
          </span>
          <?php endif; ?>
        </div>

        <div style="display:flex;gap:8px;">
          <a href="<?= base_url('gunung/'.$g->id_gunung) ?>"
             style="flex:1;text-align:center;padding:10px;background:#f0faf4;border:1px solid rgba(34,197,94,.2);color:#14532d;border-radius:8px;text-decoration:none;font-size:.8rem;font-weight:600;">
            <i class="fas fa-info-circle" style="margin-right:4px;"></i>Detail
          </a>
          <?php if ($g->status === 'aktif'): ?>
          <a href="<?= base_url(is_logged_in() ? 'booking/buat/'.$g->id_gunung : 'login') ?>"
             style="flex:1;text-align:center;padding:10px;background:#16a34a;color:#fff;border-radius:8px;text-decoration:none;font-size:.8rem;font-weight:700;">
            <i class="fas fa-calendar-plus" style="margin-right:4px;"></i>Booking
          </a>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>

<?php $this->load->view('home/_footer_script'); ?>

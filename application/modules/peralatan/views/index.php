<?php $this->load->view('home/_header'); ?>

<div style="max-width:1100px;margin:32px auto;padding:0 24px;">

  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:14px;">
    <div>
      <h1 style="color:#14532d;font-weight:800;font-size:1.5rem;">Peralatan Pendakian</h1>
      <p style="color:#4b7055;font-size:.85rem;margin-top:4px;">Lengkapi peralatanmu sebelum mendaki</p>
    </div>
    <?php if (is_logged_in()): ?>
    <a href="<?= base_url('peralatan/checklist') ?>" style="padding:10px 20px;background:#16a34a;color:#fff;border-radius:10px;text-decoration:none;font-weight:700;font-size:.85rem;">
      <i class="fas fa-list-check"></i> Buka Checklist Saya
    </a>
    <?php endif; ?>
  </div>

  <!-- Filter Kategori -->
  <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:24px;">
    <?php
    $kategori_list = ['semua'=>'Semua', 'pakaian'=>'Pakaian', 'navigasi'=>'Navigasi', 'shelter'=>'Shelter', 'masak'=>'Masak', 'keselamatan'=>'Keselamatan', 'medis'=>'Medis', 'lain'=>'Lainnya'];
    $aktif_kat = $this->input->get('kat') ?? 'semua';
    foreach ($kategori_list as $k => $label): ?>
    <a href="<?= base_url('peralatan?kat='.$k) ?>"
       style="padding:7px 16px;border-radius:999px;font-size:.78rem;font-weight:600;text-decoration:none;<?= $aktif_kat===$k ? 'background:#16a34a;color:#fff;' : 'background:#fff;border:1px solid rgba(34,197,94,.25);color:#4b7055;' ?>">
      <?= $label ?>
    </a>
    <?php endforeach; ?>
  </div>

  <!-- Grid Peralatan -->
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:18px;">
    <?php
    $kat_icons = [
      'pakaian'=>['fa-shirt','#8b5cf6','#ede9fe'],
      'navigasi'=>['fa-compass','#0ea5e9','#e0f2fe'],
      'shelter'=>['fa-tent','#16a34a','#dcfce7'],
      'masak'=>['fa-fire-burner','#f59e0b','#fef3c7'],
      'keselamatan'=>['fa-shield-heart','#ef4444','#fee2e2'],
      'medis'=>['fa-kit-medical','#ec4899','#fce7f3'],
      'lain'=>['fa-box','#6b7280','#f3f4f6'],
    ];
    foreach ($daftar as $p):
      if ($aktif_kat !== 'semua' && $p->kategori !== $aktif_kat) continue;
      $ic = $kat_icons[$p->kategori] ?? ['fa-box','#6b7280','#f3f4f6'];
    ?>
    <div style="background:#fff;border:1px solid rgba(34,197,94,.15);border-radius:16px;padding:20px;<?= $p->status==='habis' ? 'opacity:.6;' : '' ?>">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;">
        <div style="width:46px;height:46px;background:<?= $ic[2] ?>;border-radius:12px;display:flex;align-items:center;justify-content:center;">
          <i class="fas <?= $ic[0] ?>" style="color:<?= $ic[1] ?>;font-size:1.1rem;"></i>
        </div>
        <span style="padding:4px 10px;background:<?= $p->status==='tersedia' ? '#dcfce7' : '#fee2e2' ?>;color:<?= $p->status==='tersedia' ? '#166534' : '#991b1b' ?>;border-radius:999px;font-size:.68rem;font-weight:700;">
          <?= $p->status==='tersedia' ? 'Tersedia' : 'Habis' ?>
        </span>
      </div>

      <h4 style="color:#14532d;font-weight:700;font-size:.9rem;margin-bottom:4px;"><?= htmlspecialchars($p->nama_peralatan) ?></h4>
      <p style="color:#4b7055;font-size:.75rem;text-transform:capitalize;margin-bottom:10px;"><?= $p->kategori ?></p>

      <?php if ($p->deskripsi): ?>
      <p style="color:#4b7055;font-size:.78rem;line-height:1.5;margin-bottom:12px;"><?= htmlspecialchars($p->deskripsi) ?></p>
      <?php endif; ?>

      <div style="display:flex;align-items:center;justify-content:space-between;border-top:1px solid rgba(34,197,94,.1);padding-top:12px;margin-top:auto;">
        <span style="color:#4b7055;font-size:.75rem;">Stok: <strong style="color:#14532d;"><?= $p->stok ?></strong></span>
        <?php if ($p->harga_sewa > 0): ?>
        <span style="color:#f59e0b;font-size:.75rem;font-weight:700;">Rp<?= number_format($p->harga_sewa,0,',','.') ?>/hari</span>
        <?php else: ?>
        <span style="color:#16a34a;font-size:.75rem;font-weight:600;">Gratis</span>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- CTA Login -->
  <?php if (!is_logged_in()): ?>
  <div style="background:linear-gradient(135deg,#dcf5e7,#f0faf4);border:1px solid rgba(34,197,94,.2);border-radius:16px;padding:28px;text-align:center;margin-top:32px;">
    <h4 style="color:#14532d;font-weight:700;margin-bottom:8px;">Buat Checklist Personalmu</h4>
    <p style="color:#4b7055;font-size:.875rem;margin-bottom:16px;">Login untuk menyimpan dan melacak progres persiapan peralatanmu</p>
    <a href="<?= base_url('login') ?>" style="padding:11px 24px;background:#16a34a;color:#fff;border-radius:10px;text-decoration:none;font-weight:700;font-size:.875rem;">
      Login Sekarang
    </a>
  </div>
  <?php endif; ?>
</div>

<?php $this->load->view('home/_footer_script'); ?>

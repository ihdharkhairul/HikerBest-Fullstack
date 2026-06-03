<?php $this->load->view('home/_header'); ?>

<div style="max-width:900px;margin:32px auto;padding:0 24px;">

  <div style="margin-bottom:24px;">
    <h1 style="color:#14532d;font-weight:800;font-size:1.5rem;"><i class="fas fa-list-check" style="color:#16a34a;margin-right:10px;"></i>Checklist Peralatan</h1>
    <p style="color:#4b7055;font-size:.85rem;margin-top:4px;">Centang peralatan yang sudah kamu siapkan untuk mendaki</p>
  </div>

  <!-- Progress Bar -->
  <?php
    $total_alat    = count($checklist);
    $sudah_siap    = count(array_filter((array)$checklist, fn($c) => $c->sudah_disiapkan));
    $persen        = $total_alat > 0 ? round($sudah_siap / $total_alat * 100) : 0;
  ?>
  <div style="background:#fff;border:1px solid rgba(34,197,94,.18);border-radius:16px;padding:20px;margin-bottom:24px;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
      <span style="color:#14532d;font-weight:700;font-size:.9rem;">Progress Persiapan</span>
      <span style="color:#16a34a;font-weight:800;"><?= $sudah_siap ?>/<?= $total_alat ?> item</span>
    </div>
    <div style="background:#e5e7eb;border-radius:999px;height:10px;overflow:hidden;">
      <div style="height:100%;width:<?= $persen ?>%;background:linear-gradient(90deg,#16a34a,#4ade80);border-radius:999px;transition:width .5s ease;"></div>
    </div>
    <p style="color:#4b7055;font-size:.75rem;margin-top:8px;"><?= $persen ?>% siap · <?= $total_alat - $sudah_siap ?> item belum disiapkan</p>
  </div>

  <!-- Grouped by kategori -->
  <?php
    $grouped = [];
    foreach ($checklist as $item) {
      $grouped[$item->kategori][] = $item;
    }
    $kategori_icons = [
      'pakaian'     => ['fa-shirt',        '#8b5cf6', '#ede9fe'],
      'navigasi'    => ['fa-compass',      '#0ea5e9', '#e0f2fe'],
      'shelter'     => ['fa-tent',         '#16a34a', '#dcfce7'],
      'masak'       => ['fa-fire-burner',  '#f59e0b', '#fef3c7'],
      'keselamatan' => ['fa-shield-heart', '#ef4444', '#fee2e2'],
      'medis'       => ['fa-kit-medical',  '#ec4899', '#fce7f3'],
      'lain'        => ['fa-ellipsis',     '#6b7280', '#f3f4f6'],
    ];
    ksort($grouped);
  ?>

  <?php foreach ($grouped as $kat => $items): ?>
  <?php $cfg = $kategori_icons[$kat] ?? ['fa-box','#6b7280','#f3f4f6']; ?>
  <div style="background:#fff;border:1px solid rgba(34,197,94,.15);border-radius:16px;overflow:hidden;margin-bottom:16px;">

    <!-- Header Kategori -->
    <div style="display:flex;align-items:center;gap:10px;padding:16px 20px;border-bottom:1px solid rgba(34,197,94,.1);background:#f8fffe;">
      <div style="width:34px;height:34px;background:<?= $cfg[2] ?>;border-radius:8px;display:flex;align-items:center;justify-content:center;">
        <i class="fas <?= $cfg[0] ?>" style="color:<?= $cfg[1] ?>;font-size:.9rem;"></i>
      </div>
      <span style="color:#14532d;font-weight:700;font-size:.9rem;text-transform:capitalize;"><?= $kat ?></span>
      <?php
        $siap_kat = count(array_filter($items, fn($x) => $x->sudah_disiapkan));
      ?>
      <span style="margin-left:auto;background:<?= $siap_kat==count($items) ? '#dcfce7' : '#f3f4f6' ?>;color:<?= $siap_kat==count($items) ? '#166534' : '#6b7280' ?>;padding:3px 10px;border-radius:999px;font-size:.7rem;font-weight:700;">
        <?= $siap_kat ?>/<?= count($items) ?>
      </span>
    </div>

    <!-- Item List -->
    <?php foreach ($items as $item): ?>
    <div style="display:flex;align-items:center;gap:14px;padding:14px 20px;border-bottom:1px solid rgba(0,0,0,.04);">
      <label style="display:flex;align-items:center;gap:14px;cursor:pointer;flex:1;">
        <input type="checkbox"
               class="checklist-item"
               data-id="<?= $item->id_peralatan ?>"
               <?= $item->sudah_disiapkan ? 'checked' : '' ?>
               style="width:18px;height:18px;accent-color:#16a34a;cursor:pointer;flex-shrink:0;">
        <div style="flex:1;">
          <div style="color:#14532d;font-weight:<?= $item->sudah_disiapkan ? '700' : '500' ?>;font-size:.875rem;<?= $item->sudah_disiapkan ? 'text-decoration:line-through;color:#9ca3af;' : '' ?>">
            <?= htmlspecialchars($item->nama_peralatan) ?>
          </div>
          <?php if ($item->deskripsi): ?>
          <div style="color:#4b7055;font-size:.75rem;margin-top:2px;"><?= htmlspecialchars($item->deskripsi) ?></div>
          <?php endif; ?>
        </div>
      </label>
      <?php if ($item->stok <= 0): ?>
      <span style="background:#fee2e2;color:#991b1b;padding:3px 10px;border-radius:6px;font-size:.68rem;font-weight:700;white-space:nowrap;">Habis</span>
      <?php elseif ($item->harga_sewa > 0): ?>
      <span style="background:#fef3c7;color:#92400e;padding:3px 10px;border-radius:6px;font-size:.68rem;font-weight:700;white-space:nowrap;">
        Sewa Rp<?= number_format($item->harga_sewa,0,',','.') ?>
      </span>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endforeach; ?>

</div>

<script>
document.querySelectorAll('.checklist-item').forEach(function(cb) {
  cb.addEventListener('change', function() {
    const id_peralatan = this.dataset.id;
    const label = this.parentElement;
    const nameEl = label.querySelector('div:first-child');

    // Visual langsung
    if (this.checked) {
      nameEl.style.textDecoration = 'line-through';
      nameEl.style.color = '#9ca3af';
    } else {
      nameEl.style.textDecoration = 'none';
      nameEl.style.color = '#14532d';
    }

    // AJAX ke server
    fetch('<?= base_url("peralatan/checklist/toggle") ?>', {
      method: 'POST',
      headers: {'Content-Type':'application/x-www-form-urlencoded'},
      body: '<?= $this->security->get_csrf_token_name() ?>=<?= $this->security->get_csrf_hash() ?>&id_peralatan='+id_peralatan
    });
  });
});
</script>

<?php $this->load->view('home/_footer_script'); ?>

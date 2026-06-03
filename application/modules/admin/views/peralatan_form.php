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
    .field-label { display:block;color:#94a3b8;font-size:.8rem;font-weight:600;margin-bottom:8px; }
    .field-input, .field-select, .field-textarea { width:100%;padding:12px 14px;background:#141b26;border:1px solid #1e2a3a;border-radius:10px;color:#e2e8f0;font-family:inherit;font-size:.875rem;outline:none; }
    .field-input:focus, .field-select:focus, .field-textarea:focus { border-color:#8b5cf6; }
    .field-textarea { resize:vertical; }
  </style>
</head>
<body>
<nav class="navbar">
  <a href="<?= base_url('admin/peralatan') ?>" style="color:#64748b;text-decoration:none;"><i class="fas fa-arrow-left"></i></a>
  <span style="font-weight:700;color:#fff;font-size:.95rem;">Hiker<span style="color:#64d4a0;">Best</span> <span style="color:#3d5068;font-size:.8rem;">Admin</span></span>
</nav>

<div style="padding:88px 32px 40px;max-width:640px;margin:0 auto;">
  <h1 style="font-size:1.2rem;font-weight:800;color:#e2e8f0;margin-bottom:24px;"><?= $judul ?></h1>

  <div style="background:#0e1117;border:1px solid #1e2a3a;border-radius:16px;padding:28px;">
    <?php $action = $peralatan
      ? base_url('admin/peralatan/update/'.$peralatan->id_peralatan)
      : base_url('admin/peralatan/simpan'); ?>
    <form action="<?= $action ?>" method="POST">
      <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

        <div style="grid-column:span 2;">
          <label class="field-label">Nama Peralatan <span style="color:#f87171;">*</span></label>
          <input type="text" name="nama_peralatan" class="field-input" required
                 placeholder="Contoh: Tenda Dome 2 Orang"
                 value="<?= $peralatan ? htmlspecialchars($peralatan->nama_peralatan) : '' ?>">
        </div>

        <div>
          <label class="field-label">Kategori <span style="color:#f87171;">*</span></label>
          <select name="kategori" class="field-select" required>
            <?php
            $kategori_opts = ['pakaian'=>'Pakaian','navigasi'=>'Navigasi','shelter'=>'Shelter','masak'=>'Masak','keselamatan'=>'Keselamatan','medis'=>'Medis','lain'=>'Lainnya'];
            foreach ($kategori_opts as $val => $lbl): ?>
            <option value="<?= $val ?>" <?= ($peralatan && $peralatan->kategori === $val) ? 'selected' : '' ?>>
              <?= $lbl ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div>
          <label class="field-label">Stok <span style="color:#f87171;">*</span></label>
          <input type="number" name="stok" class="field-input" min="0" required
                 placeholder="0"
                 value="<?= $peralatan ? $peralatan->stok : 0 ?>">
        </div>

        <div>
          <label class="field-label">Harga Sewa / Hari (Rp)</label>
          <input type="number" name="harga_sewa" class="field-input" min="0" step="1000"
                 placeholder="0 = Gratis"
                 value="<?= $peralatan ? $peralatan->harga_sewa : 0 ?>">
          <p style="color:#475569;font-size:.72rem;margin-top:4px;">Isi 0 jika tidak disewakan</p>
        </div>

        <div>
          <label class="field-label">Gambar (URL)</label>
          <input type="text" name="gambar" class="field-input"
                 placeholder="nama-file.jpg"
                 value="<?= $peralatan ? htmlspecialchars($peralatan->gambar ?? '') : '' ?>">
        </div>

        <div style="grid-column:span 2;">
          <label class="field-label">Deskripsi</label>
          <textarea name="deskripsi" class="field-textarea" rows="3"
                    placeholder="Keterangan singkat tentang peralatan ini..."><?= $peralatan ? htmlspecialchars($peralatan->deskripsi ?? '') : '' ?></textarea>
        </div>

      </div>

      <div style="display:flex;gap:12px;margin-top:24px;justify-content:flex-end;">
        <a href="<?= base_url('admin/peralatan') ?>"
           style="padding:11px 22px;background:#141b26;border:1px solid #2d3f55;color:#94a3b8;border-radius:10px;text-decoration:none;font-size:.875rem;font-weight:600;">
          Batal
        </a>
        <button type="submit"
                style="padding:11px 26px;background:#7c3aed;color:#fff;border:none;border-radius:10px;font-family:inherit;font-size:.875rem;font-weight:700;cursor:pointer;"
                onmouseover="this.style.background='#8b5cf6'" onmouseout="this.style.background='#7c3aed'">
          <i class="fas fa-save"></i> <?= $peralatan ? 'Perbarui' : 'Simpan' ?>
        </button>
      </div>
    </form>
  </div>
</div>
</body>
</html>

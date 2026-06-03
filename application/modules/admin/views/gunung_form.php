<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $judul ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; }
    body { background: #0a0d14; color: #e2e8f0; margin: 0; min-height: 100vh; }
    .navbar { position:fixed;top:0;left:0;right:0;height:60px;z-index:100;background:#0e1117;border-bottom:1px solid #1e2a3a;display:flex;align-items:center;padding:0 24px;gap:16px; }
    .field-label { display:block;color:#94a3b8;font-size:.8rem;font-weight:600;margin-bottom:8px; }
    .field-input { width:100%;padding:12px 14px;background:#141b26;border:1px solid #1e2a3a;border-radius:10px;color:#e2e8f0;font-family:inherit;font-size:.875rem;outline:none; }
    .field-input:focus { border-color:#16a34a; }
    .field-select { width:100%;padding:12px 14px;background:#141b26;border:1px solid #1e2a3a;border-radius:10px;color:#e2e8f0;font-family:inherit;font-size:.875rem;outline:none; }
    .field-textarea { width:100%;padding:12px 14px;background:#141b26;border:1px solid #1e2a3a;border-radius:10px;color:#e2e8f0;font-family:inherit;font-size:.875rem;outline:none;resize:vertical; }
    .field-textarea:focus, .field-select:focus { border-color:#16a34a; }
  </style>
</head>
<body>
<nav class="navbar">
  <a href="<?= base_url('admin/gunung') ?>" style="color:#64748b;text-decoration:none;"><i class="fas fa-arrow-left"></i></a>
  <div style="width:34px;height:34px;background:#0f7e4b;border-radius:8px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-mountain" style="color:#fff;font-size:15px;"></i></div>
  <span style="font-weight:700;color:#fff;font-size:.95rem;">Hiker<span style="color:#64d4a0;">Best</span> <span style="color:#3d5068;font-size:.8rem;">Admin</span></span>
</nav>

<div style="padding:88px 32px 40px;max-width:800px;margin:0 auto;">

  <div style="margin-bottom:24px;">
    <h1 style="font-size:1.3rem;font-weight:800;color:#e2e8f0;"><?= $judul ?></h1>
    <p style="color:#64748b;font-size:.8rem;margin-top:4px;">
      <?= $gunung ? 'Perbarui data gunung yang sudah ada' : 'Tambahkan gunung baru ke database' ?>
    </p>
  </div>

  <div style="background:#0e1117;border:1px solid #1e2a3a;border-radius:16px;padding:28px;">
    <?php
      $action = $gunung
        ? base_url('admin/gunung/update/'.$gunung->id_gunung)
        : base_url('admin/gunung/simpan');
    ?>
    <form action="<?= $action ?>" method="POST">
      <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">

        <div style="grid-column:span 2;">
          <label class="field-label">Nama Gunung <span style="color:#f87171;">*</span></label>
          <input type="text" name="nama_gunung" class="field-input" required
                 value="<?= $gunung ? htmlspecialchars($gunung->nama_gunung) : '' ?>"
                 placeholder="Contoh: Gunung Gede">
        </div>

        <div style="grid-column:span 2;">
          <label class="field-label">Lokasi <span style="color:#f87171;">*</span></label>
          <input type="text" name="lokasi" class="field-input" required
                 value="<?= $gunung ? htmlspecialchars($gunung->lokasi) : '' ?>"
                 placeholder="Contoh: Cianjur / Sukabumi, Jawa Barat">
        </div>

        <div>
          <label class="field-label">Ketinggian (mdpl) <span style="color:#f87171;">*</span></label>
          <input type="number" name="ketinggian" class="field-input" required
                 value="<?= $gunung ? $gunung->ketinggian : '' ?>"
                 placeholder="Contoh: 2958">
        </div>

        <div>
          <label class="field-label">Kuota Per Hari</label>
          <input type="number" name="kuota_per_hari" class="field-input"
                 value="<?= $gunung ? $gunung->kuota_per_hari : 50 ?>"
                 placeholder="50">
        </div>

        <div>
          <label class="field-label">Tingkat Kesulitan <span style="color:#f87171;">*</span></label>
          <select name="tingkat_kesulitan" class="field-select" required>
            <?php foreach (['mudah','sedang','sulit'] as $k): ?>
            <option value="<?= $k ?>" <?= ($gunung && $gunung->tingkat_kesulitan===$k) ? 'selected' : '' ?>>
              <?= ucfirst($k) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div>
          <label class="field-label">Status</label>
          <select name="status" class="field-select">
            <option value="aktif"  <?= ($gunung && $gunung->status==='aktif')  ? 'selected' : '' ?>>Aktif</option>
            <option value="tutup"  <?= ($gunung && $gunung->status==='tutup')  ? 'selected' : '' ?>>Tutup</option>
          </select>
        </div>

        <div style="grid-column:span 2;">
          <label class="field-label">Deskripsi</label>
          <textarea name="deskripsi" class="field-textarea" rows="4" placeholder="Deskripsi singkat gunung..."><?= $gunung ? htmlspecialchars($gunung->deskripsi) : '' ?></textarea>
        </div>

        <div style="grid-column:span 2;">
          <label class="field-label">Info Jalur Pendakian</label>
          <textarea name="jalur_pendakian" class="field-textarea" rows="3" placeholder="Jalur-jalur pendakian yang tersedia..."><?= $gunung ? htmlspecialchars($gunung->jalur_pendakian ?? '') : '' ?></textarea>
        </div>

        <div style="grid-column:span 2;">
          <label class="field-label">Flora & Fauna</label>
          <textarea name="flora_fauna" class="field-textarea" rows="3" placeholder="Jenis flora dan fauna di gunung ini..."><?= $gunung ? htmlspecialchars($gunung->flora_fauna ?? '') : '' ?></textarea>
        </div>

      </div>

      <div style="display:flex;gap:12px;margin-top:24px;justify-content:flex-end;">
        <a href="<?= base_url('admin/gunung') ?>"
           style="padding:11px 22px;background:#141b26;border:1px solid #2d3f55;color:#94a3b8;border-radius:10px;text-decoration:none;font-size:.875rem;font-weight:600;">
          Batal
        </a>
        <button type="submit"
                style="padding:11px 26px;background:#0f7e4b;color:#fff;border:none;border-radius:10px;font-family:inherit;font-size:.875rem;font-weight:700;cursor:pointer;"
                onmouseover="this.style.background='#16a34a'" onmouseout="this.style.background='#0f7e4b'">
          <i class="fas fa-save"></i> <?= $gunung ? 'Perbarui' : 'Simpan' ?>
        </button>
      </div>
    </form>
  </div>
</div>
</body>
</html>

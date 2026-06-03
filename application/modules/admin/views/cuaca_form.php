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
    .field-input, .field-select { width:100%;padding:12px 14px;background:#141b26;border:1px solid #1e2a3a;border-radius:10px;color:#e2e8f0;font-family:inherit;font-size:.875rem;outline:none; }
    .field-input:focus, .field-select:focus { border-color:#0ea5e9; }
  </style>
</head>
<body>
<nav class="navbar">
  <a href="<?= base_url('admin/cuaca') ?>" style="color:#64748b;text-decoration:none;"><i class="fas fa-arrow-left"></i></a>
  <span style="font-weight:700;color:#fff;font-size:.95rem;">Hiker<span style="color:#64d4a0;">Best</span> <span style="color:#3d5068;font-size:.8rem;">Admin</span></span>
</nav>

<div style="padding:88px 32px 40px;max-width:640px;margin:0 auto;">
  <h1 style="font-size:1.2rem;font-weight:800;color:#e2e8f0;margin-bottom:24px;"><?= $judul ?></h1>

  <div style="background:#0e1117;border:1px solid #1e2a3a;border-radius:16px;padding:28px;">
    <?php $action = $cuaca ? base_url('admin/cuaca/update/'.$cuaca->id_cuaca) : base_url('admin/cuaca/simpan'); ?>
    <form action="<?= $action ?>" method="POST">
      <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

        <div style="grid-column:span 2;">
          <label class="field-label">Gunung <span style="color:#f87171;">*</span></label>
          <select name="id_gunung" class="field-select" required>
            <option value="">-- Pilih Gunung --</option>
            <?php foreach ($gunung as $g): ?>
            <option value="<?= $g->id_gunung ?>" <?= ($cuaca && $cuaca->id_gunung == $g->id_gunung) ? 'selected' : '' ?>>
              <?= htmlspecialchars($g->nama_gunung) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div>
          <label class="field-label">Tanggal <span style="color:#f87171;">*</span></label>
          <input type="date" name="tanggal" class="field-input" required
                 value="<?= $cuaca ? $cuaca->tanggal : date('Y-m-d') ?>">
        </div>

        <div>
          <label class="field-label">Suhu (°C) <span style="color:#f87171;">*</span></label>
          <input type="number" name="suhu" class="field-input" step="0.1" required
                 placeholder="Contoh: 18.5"
                 value="<?= $cuaca ? $cuaca->suhu : '' ?>">
        </div>

        <div>
          <label class="field-label">Kondisi <span style="color:#f87171;">*</span></label>
          <select name="kondisi" class="field-select" required>
            <?php foreach (['cerah','berawan','hujan','badai','berkabut'] as $k): ?>
            <option value="<?= $k ?>" <?= ($cuaca && $cuaca->kondisi === $k) ? 'selected' : '' ?>>
              <?= ucfirst($k) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div>
          <label class="field-label">Kelembaban (%)</label>
          <input type="number" name="kelembaban" class="field-input" min="0" max="100"
                 placeholder="Contoh: 80"
                 value="<?= $cuaca ? ($cuaca->kelembaban ?? '') : '' ?>">
        </div>

        <div>
          <label class="field-label">Kecepatan Angin (km/j)</label>
          <input type="number" name="kecepatan_angin" class="field-input" min="0"
                 placeholder="Contoh: 15"
                 value="<?= $cuaca ? ($cuaca->kecepatan_angin ?? '') : '' ?>">
        </div>

      </div>

      <div style="display:flex;gap:12px;margin-top:24px;justify-content:flex-end;">
        <a href="<?= base_url('admin/cuaca') ?>"
           style="padding:11px 22px;background:#141b26;border:1px solid #2d3f55;color:#94a3b8;border-radius:10px;text-decoration:none;font-size:.875rem;font-weight:600;">
          Batal
        </a>
        <button type="submit"
                style="padding:11px 26px;background:#0284c7;color:#fff;border:none;border-radius:10px;font-family:inherit;font-size:.875rem;font-weight:700;cursor:pointer;"
                onmouseover="this.style.background='#0ea5e9'" onmouseout="this.style.background='#0284c7'">
          <i class="fas fa-save"></i> <?= $cuaca ? 'Perbarui' : 'Simpan' ?>
        </button>
      </div>
    </form>
  </div>
</div>
</body>
</html>

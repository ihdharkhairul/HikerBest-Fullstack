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
    .field-input:focus, .field-select:focus { border-color:#38bdf8; }
  </style>
</head>
<body>
<nav class="navbar">
  <a href="<?= base_url('admin/user') ?>" style="color:#64748b;text-decoration:none;"><i class="fas fa-arrow-left"></i></a>
  <span style="font-weight:700;color:#fff;font-size:.95rem;">Hiker<span style="color:#64d4a0;">Best</span> <span style="color:#3d5068;font-size:.8rem;">Admin</span></span>
</nav>

<div style="padding:88px 32px 40px;max-width:620px;margin:0 auto;">
  <h1 style="font-size:1.2rem;font-weight:800;color:#e2e8f0;margin-bottom:24px;"><?= $judul ?></h1>

  <div style="background:#0e1117;border:1px solid #1e2a3a;border-radius:16px;padding:28px;">
    <?php $action = $user
      ? base_url('admin/user/update/'.$user->id_user)
      : base_url('admin/user/simpan'); ?>
    <form action="<?= $action ?>" method="POST">
      <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

        <div style="grid-column:span 2;">
          <label class="field-label">Nama Lengkap <span style="color:#f87171;">*</span></label>
          <input type="text" name="nama" class="field-input" required
                 placeholder="Nama lengkap user"
                 value="<?= $user ? htmlspecialchars($user->nama) : '' ?>">
        </div>

        <div>
          <label class="field-label">Email <span style="color:#f87171;">*</span></label>
          <input type="email" name="email" class="field-input" required
                 placeholder="email@contoh.com"
                 value="<?= $user ? htmlspecialchars($user->email) : '' ?>">
        </div>

        <div>
          <label class="field-label">Role <span style="color:#f87171;">*</span></label>
          <select name="role" class="field-select" required>
            <option value="user"  <?= ($user && $user->role==='user')  ? 'selected' : '' ?>>User</option>
            <option value="admin" <?= ($user && $user->role==='admin') ? 'selected' : '' ?>>Admin</option>
          </select>
        </div>

        <div>
          <label class="field-label">
            Password <?php if ($user): ?><span style="color:#475569;font-weight:400;">(kosong = tidak berubah)</span><?php else: ?><span style="color:#f87171;">*</span><?php endif; ?>
          </label>
          <input type="password" name="password" class="field-input"
                 placeholder="<?= $user ? 'Biarkan kosong jika tidak diubah' : 'Min. 8 karakter' ?>"
                 <?= !$user ? 'required' : '' ?>>
        </div>

        <div>
          <label class="field-label">No. Telepon</label>
          <input type="text" name="no_telp" class="field-input"
                 placeholder="08xxxxxxxxxx"
                 value="<?= $user ? htmlspecialchars($user->no_telp ?? '') : '' ?>">
        </div>

      </div>

      <div style="display:flex;gap:12px;margin-top:24px;justify-content:flex-end;">
        <a href="<?= base_url('admin/user') ?>"
           style="padding:11px 22px;background:#141b26;border:1px solid #2d3f55;color:#94a3b8;border-radius:10px;text-decoration:none;font-size:.875rem;font-weight:600;">
          Batal
        </a>
        <button type="submit"
                style="padding:11px 26px;background:#185fa5;color:#fff;border:none;border-radius:10px;font-family:inherit;font-size:.875rem;font-weight:700;cursor:pointer;"
                onmouseover="this.style.background='#378add'" onmouseout="this.style.background='#185fa5'">
          <i class="fas fa-save"></i> <?= $user ? 'Perbarui' : 'Simpan' ?>
        </button>
      </div>
    </form>
  </div>
</div>
</body>
</html>

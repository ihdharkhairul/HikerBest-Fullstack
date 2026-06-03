<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $judul ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; background: #0a1628; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 40px 20px; }
  </style>
</head>
<body>
<div style="width:100%;max-width:480px;">

  <div style="text-align:center;margin-bottom:28px;">
    <a href="<?= base_url() ?>" style="display:inline-flex;align-items:center;gap:10px;text-decoration:none;">
      <div style="width:44px;height:44px;background:#16a34a;border-radius:12px;display:flex;align-items:center;justify-content:center;">
        <i class="fas fa-mountain" style="color:#fff;font-size:1.2rem;"></i>
      </div>
      <span style="font-weight:800;color:#fff;font-size:1.3rem;">Hiker<span style="color:#4ade80;">Best</span></span>
    </a>
  </div>

  <div style="background:#0e1117;border:1px solid #1e2a3a;border-radius:20px;padding:36px;">
    <h2 style="color:#fff;font-weight:800;font-size:1.3rem;margin-bottom:6px;">Buat Akun Baru</h2>
    <p style="color:#64748b;font-size:.875rem;margin-bottom:28px;">Bergabung dan mulai petualanganmu</p>

    <?php if ($this->session->flashdata('error')): ?>
    <div style="background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.3);color:#f87171;padding:12px 16px;border-radius:10px;font-size:.875rem;margin-bottom:20px;">
      <?= $this->session->flashdata('error') ?>
    </div>
    <?php endif; ?>

    <form action="<?= base_url('register/proses') ?>" method="POST">
      <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

      <?php
      $fields = [
        ['nama',           'text',     'fa-user',     'Nama Lengkap',       'Nama lengkap kamu',    ''],
        ['email',          'email',    'fa-envelope', 'Alamat Email',       'email@contoh.com',     ''],
        ['password',       'password', 'fa-lock',     'Password',           'Min. 8 karakter',      ''],
        ['konfirmasi_pass','password', 'fa-lock',     'Konfirmasi Password','Ulangi password',      ''],
      ];
      foreach ($fields as $f):
      ?>
      <div style="margin-bottom:16px;">
        <label style="display:block;color:#94a3b8;font-size:.8rem;font-weight:600;margin-bottom:8px;"><?= $f[3] ?></label>
        <div style="position:relative;">
          <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#475569;"><i class="fas <?= $f[2] ?>" style="font-size:.8rem;"></i></span>
          <input type="<?= $f[1] ?>" name="<?= $f[0] ?>" placeholder="<?= $f[4] ?>" required
                 style="width:100%;padding:12px 14px 12px 40px;background:#141b26;border:1px solid #1e2a3a;border-radius:10px;color:#fff;font-family:inherit;font-size:.875rem;outline:none;"
                 onfocus="this.style.borderColor='#16a34a'" onblur="this.style.borderColor='#1e2a3a'"
                 value="<?= $this->input->post($f[0]) ?>">
        </div>
      </div>
      <?php endforeach; ?>

      <div style="background:#141b26;border:1px solid #1e2a3a;border-radius:10px;padding:12px 14px;margin-bottom:20px;">
        <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;">
          <input type="checkbox" required style="margin-top:3px;accent-color:#16a34a;">
          <span style="color:#64748b;font-size:.78rem;line-height:1.6;">Saya menyetujui <a href="<?= base_url('syarat') ?>" style="color:#4ade80;">Syarat & Ketentuan</a> HikerBest</span>
        </label>
      </div>

      <button type="submit"
              style="width:100%;padding:14px;background:#16a34a;color:#fff;border:none;border-radius:12px;font-family:inherit;font-size:.95rem;font-weight:700;cursor:pointer;"
              onmouseover="this.style.background='#22c55e'" onmouseout="this.style.background='#16a34a'">
        <i class="fas fa-user-plus" style="margin-right:8px;"></i>Daftar Sekarang
      </button>
    </form>

    <p style="text-align:center;color:#64748b;font-size:.8rem;margin-top:20px;">
      Sudah punya akun? <a href="<?= base_url('login') ?>" style="color:#4ade80;font-weight:600;text-decoration:none;">Masuk</a>
    </p>
  </div>
</div>
</body>
</html>

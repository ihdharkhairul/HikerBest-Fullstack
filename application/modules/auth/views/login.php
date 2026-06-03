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
    body { font-family: 'Plus Jakarta Sans', sans-serif; background: #0a1628; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
  </style>
</head>
<body>
<div style="width:100%;max-width:440px;">

  <!-- Logo -->
  <div style="text-align:center;margin-bottom:32px;">
    <a href="<?= base_url() ?>" style="display:inline-flex;align-items:center;gap:10px;text-decoration:none;">
      <div style="width:44px;height:44px;background:#16a34a;border-radius:12px;display:flex;align-items:center;justify-content:center;">
        <i class="fas fa-mountain" style="color:#fff;font-size:1.2rem;"></i>
      </div>
      <span style="font-weight:800;color:#fff;font-size:1.3rem;">Hiker<span style="color:#4ade80;">Best</span></span>
    </a>
  </div>

  <!-- Card -->
  <div style="background:#0e1117;border:1px solid #1e2a3a;border-radius:20px;padding:36px;">
    <h2 style="color:#fff;font-weight:800;font-size:1.4rem;margin-bottom:6px;">Masuk ke Akun</h2>
    <p style="color:#64748b;font-size:.875rem;margin-bottom:28px;">Selamat datang kembali, pendaki!</p>

    <!-- Flash Messages -->
    <?php if ($this->session->flashdata('error')): ?>
    <div style="background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.3);color:#f87171;padding:12px 16px;border-radius:10px;font-size:.875rem;margin-bottom:20px;">
      <i class="fas fa-exclamation-circle" style="margin-right:6px;"></i><?= $this->session->flashdata('error') ?>
    </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('sukses')): ?>
    <div style="background:rgba(34,197,94,.15);border:1px solid rgba(34,197,94,.3);color:#4ade80;padding:12px 16px;border-radius:10px;font-size:.875rem;margin-bottom:20px;">
      <i class="fas fa-check-circle" style="margin-right:6px;"></i><?= $this->session->flashdata('sukses') ?>
    </div>
    <?php endif; ?>

    <!-- Form -->
    <form action="<?= base_url('login/proses') ?>" method="POST">
      <?= $this->security->get_csrf_token_name() ?>: <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

      <div style="margin-bottom:18px;">
        <label style="display:block;color:#94a3b8;font-size:.8rem;font-weight:600;margin-bottom:8px;">Email</label>
        <div style="position:relative;">
          <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#475569;"><i class="fas fa-envelope" style="font-size:.8rem;"></i></span>
          <input type="email" name="email" placeholder="email@contoh.com" required
                 style="width:100%;padding:12px 14px 12px 40px;background:#141b26;border:1px solid #1e2a3a;border-radius:10px;color:#fff;font-size:.875rem;font-family:inherit;outline:none;"
                 onfocus="this.style.borderColor='#16a34a'" onblur="this.style.borderColor='#1e2a3a'">
        </div>
      </div>

      <div style="margin-bottom:24px;">
        <label style="display:block;color:#94a3b8;font-size:.8rem;font-weight:600;margin-bottom:8px;">Password</label>
        <div style="position:relative;">
          <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#475569;"><i class="fas fa-lock" style="font-size:.8rem;"></i></span>
          <input type="password" name="password" id="passInput" placeholder="••••••••" required
                 style="width:100%;padding:12px 40px 12px 40px;background:#141b26;border:1px solid #1e2a3a;border-radius:10px;color:#fff;font-size:.875rem;font-family:inherit;outline:none;"
                 onfocus="this.style.borderColor='#16a34a'" onblur="this.style.borderColor='#1e2a3a'">
          <button type="button" onclick="togglePass()" style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;color:#475569;cursor:pointer;">
            <i class="fas fa-eye" id="passIcon" style="font-size:.8rem;"></i>
          </button>
        </div>
      </div>

      <button type="submit"
              style="width:100%;padding:14px;background:#16a34a;color:#fff;border:none;border-radius:12px;font-family:inherit;font-size:.95rem;font-weight:700;cursor:pointer;"
              onmouseover="this.style.background='#22c55e'" onmouseout="this.style.background='#16a34a'">
        <i class="fas fa-sign-in-alt" style="margin-right:8px;"></i>Masuk Sekarang
      </button>
    </form>

    <p style="text-align:center;color:#64748b;font-size:.8rem;margin-top:20px;">
      Belum punya akun?
      <a href="<?= base_url('register') ?>" style="color:#4ade80;font-weight:600;text-decoration:none;">Daftar di sini</a>
    </p>
  </div>
</div>

<script>
function togglePass() {
  const i = document.getElementById('passInput');
  const ic = document.getElementById('passIcon');
  if (i.type === 'password') { i.type = 'text'; ic.className = 'fas fa-eye-slash'; }
  else { i.type = 'password'; ic.className = 'fas fa-eye'; }
}
</script>
</body>
</html>

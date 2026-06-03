<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= isset($judul) ? $judul : 'HikerBest' ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f0faf4; color: #1a2e1a; overflow-x: hidden; }
    ::-webkit-scrollbar { width: 5px; }
    ::-webkit-scrollbar-track { background: #f0faf4; }
    ::-webkit-scrollbar-thumb { background: #22c55e; border-radius: 3px; }
    #navbar { position: fixed; top: 0; left: 0; right: 0; z-index: 100; transition: background .4s, border-color .4s, box-shadow .4s; }
    #navbar.scrolled { background: rgba(240,250,244,.97); backdrop-filter: blur(20px); border-bottom: 1px solid rgba(34,197,94,.25); box-shadow: 0 4px 24px rgba(22,163,74,.1); }
    .nav-inner { max-width: 1280px; margin: 0 auto; padding: 0 24px; height: 68px; display: flex; align-items: center; justify-content: space-between; }
    .nav-link { position: relative; color: #166534; font-size: .875rem; font-weight: 500; text-decoration: none; transition: color .2s; }
    .nav-link:hover { color: #14532d; }
    .btn-primary { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: #16a34a; color: #fff; border-radius: 10px; font-weight: 700; font-size: .875rem; text-decoration: none; transition: background .2s; }
    .btn-primary:hover { background: #22c55e; }
    .flash-sukses { background:#dcfce7; border:1px solid #86efac; color:#166534; padding:12px 20px; border-radius:12px; margin-bottom:16px; }
    .flash-error  { background:#fee2e2; border:1px solid #fca5a5; color:#991b1b; padding:12px 20px; border-radius:12px; margin-bottom:16px; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav id="navbar">
  <div class="nav-inner">
    <a href="<?= base_url() ?>" style="display:flex;align-items:center;gap:10px;text-decoration:none;">
      <div style="width:36px;height:36px;background:#16a34a;border-radius:10px;display:flex;align-items:center;justify-content:center;">
        <i class="fas fa-mountain" style="color:#fff;font-size:16px;"></i>
      </div>
      <span style="font-weight:800;color:#14532d;font-size:1.1rem;">Hiker<span style="color:#22c55e;">Best</span></span>
    </a>

    <div style="display:flex;align-items:center;gap:28px;">
      <a href="<?= base_url('destinasi') ?>" class="nav-link">Destinasi</a>
      <a href="<?= base_url('gunung') ?>"    class="nav-link">Gunung</a>
      <a href="<?= base_url('cuaca') ?>"     class="nav-link">Cuaca</a>
      <a href="<?= base_url('peralatan') ?>" class="nav-link">Peralatan</a>
      <a href="<?= base_url('tips') ?>"      class="nav-link">Tips</a>
    </div>

    <div style="display:flex;align-items:center;gap:12px;">
      <?php if (is_logged_in()): ?>
        <a href="<?= base_url(is_admin() ? 'admin/dashboard' : 'user/dashboard') ?>" class="nav-link">
          <i class="fas fa-user-circle" style="margin-right:6px;"></i>
          <?= htmlspecialchars($this->session->userdata('nama')) ?>
        </a>
        <a href="<?= base_url('logout') ?>" style="padding:9px 18px;background:#fee2e2;color:#991b1b;border-radius:10px;font-size:.875rem;font-weight:600;text-decoration:none;">
          <i class="fas fa-sign-out-alt"></i> Keluar
        </a>
      <?php else: ?>
        <a href="<?= base_url('login') ?>"    class="nav-link">Masuk</a>
        <a href="<?= base_url('register') ?>" class="btn-primary">Daftar Gratis</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<div style="height:68px;"></div>

<!-- Flash Messages -->
<div style="max-width:1280px;margin:12px auto;padding:0 24px;">
  <?php if ($this->session->flashdata('sukses')): ?>
    <div class="flash-sukses"><i class="fas fa-check-circle"></i> <?= $this->session->flashdata('sukses') ?></div>
  <?php endif; ?>
  <?php if ($this->session->flashdata('error')): ?>
    <div class="flash-error"><i class="fas fa-exclamation-circle"></i> <?= $this->session->flashdata('error') ?></div>
  <?php endif; ?>
</div>

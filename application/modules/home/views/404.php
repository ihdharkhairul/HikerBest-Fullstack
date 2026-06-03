<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $judul ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f0faf4; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
  </style>
</head>
<body>
<div style="text-align:center;max-width:480px;">
  <div style="width:80px;height:80px;background:#fee2e2;border-radius:24px;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;">
    <i class="fas fa-mountain" style="font-size:2rem;color:#ef4444;"></i>
  </div>
  <h1 style="font-size:4rem;font-weight:900;color:#14532d;line-height:1;">404</h1>
  <h2 style="font-size:1.3rem;font-weight:700;color:#14532d;margin:12px 0 8px;">Halaman Tidak Ditemukan</h2>
  <p style="color:#4b7055;line-height:1.7;margin-bottom:28px;">
    Jalur pendakian yang kamu cari tidak ada. Mungkin sudah ditutup atau URL-nya salah.
  </p>
  <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
    <a href="<?= base_url() ?>"
       style="padding:12px 24px;background:#16a34a;color:#fff;border-radius:12px;text-decoration:none;font-weight:700;">
      <i class="fas fa-home" style="margin-right:6px;"></i>Kembali ke Beranda
    </a>
    <a href="<?= base_url('gunung') ?>"
       style="padding:12px 24px;background:#f0faf4;border:1px solid rgba(34,197,94,.2);color:#14532d;border-radius:12px;text-decoration:none;font-weight:600;">
      <i class="fas fa-mountain" style="margin-right:6px;"></i>Jelajahi Gunung
    </a>
  </div>
</div>
</body>
</html>

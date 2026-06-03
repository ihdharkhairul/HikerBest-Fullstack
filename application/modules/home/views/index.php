<?php $this->load->view('home/_header'); ?>

<!-- Hero Section -->
<section style="background:linear-gradient(135deg,#052e16 0%,#14532d 50%,#166534 100%);padding:80px 24px;min-height:520px;display:flex;align-items:center;">
  <div style="max-width:1280px;margin:0 auto;width:100%;display:grid;grid-template-columns:1fr 380px;gap:48px;align-items:center;">
    <div>
      <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(34,197,94,.15);border:1px solid rgba(34,197,94,.3);border-radius:999px;padding:8px 18px;margin-bottom:24px;">
        <span style="width:8px;height:8px;background:#4ade80;border-radius:50%;display:inline-block;"></span>
        <span style="color:#4ade80;font-size:.875rem;font-weight:600;"><?= $total_gunung ?>+ Gunung Terdaftar</span>
      </div>
      <h1 style="font-size:clamp(2rem,4vw,3.2rem);font-weight:900;color:#fff;line-height:1.15;margin-bottom:20px;">
        Jelajahi Puncak<br>
        <span style="color:#4ade80;">Jawa Barat</span>
      </h1>
      <p style="color:rgba(255,255,255,.75);font-size:1.05rem;line-height:1.7;margin-bottom:32px;max-width:520px;">
        Platform pendakian terlengkap. Data gunung real-time, booking online, cuaca terupdate, dan panduan lengkap untuk pendaki Indonesia.
      </p>
      <div style="display:flex;gap:14px;flex-wrap:wrap;">
        <a href="<?= base_url('gunung') ?>" style="padding:14px 28px;background:#16a34a;color:#fff;border-radius:14px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:8px;">
          <i class="fas fa-compass"></i> Jelajahi Gunung
        </a>
        <a href="<?= base_url('register') ?>" style="padding:14px 28px;background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.3);border-radius:14px;font-weight:700;text-decoration:none;">
          Daftar Gratis →
        </a>
      </div>
    </div>

    <!-- Sidebar stat kecil -->
    <div style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);border-radius:20px;padding:28px;">
      <p style="color:#4ade80;font-weight:700;margin-bottom:16px;font-size:.9rem;">🏔 Gunung Populer</p>
      <?php foreach (array_slice($gunung_featured, 0, 4) as $g): ?>
      <a href="<?= base_url('gunung/'.$g->id_gunung) ?>" style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid rgba(255,255,255,.08);text-decoration:none;">
        <div style="width:36px;height:36px;background:rgba(34,197,94,.2);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <i class="fas fa-mountain" style="color:#4ade80;font-size:14px;"></i>
        </div>
        <div style="flex:1;min-width:0;">
          <div style="color:#fff;font-weight:600;font-size:.875rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($g->nama_gunung) ?></div>
          <div style="color:rgba(255,255,255,.5);font-size:.75rem;"><?= number_format($g->ketinggian) ?> mdpl</div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Gunung Terpopuler (Data Dinamis dari DB) -->
<section style="padding:72px 24px;background:#f0faf4;">
  <div style="max-width:1280px;margin:0 auto;">
    <div style="text-align:center;margin-bottom:48px;">
      <span style="background:#dcfce7;color:#166534;padding:6px 16px;border-radius:999px;font-size:.8rem;font-weight:700;">DESTINASI UNGGULAN</span>
      <h2 style="font-size:clamp(1.8rem,3vw,2.4rem);font-weight:800;color:#14532d;margin-top:12px;">Gunung Terpopuler</h2>
      <p style="color:#4b7055;margin-top:8px;">Pilihan terbaik pendaki Jawa Barat</p>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:24px;">
      <?php foreach ($gunung_featured as $g): ?>
      <?php
        $badge_class = $g->tingkat_kesulitan === 'mudah' ? '#16a34a' : ($g->tingkat_kesulitan === 'sedang' ? '#d97706' : '#dc2626');
      ?>
      <a href="<?= base_url('gunung/'.$g->id_gunung) ?>" style="display:block;text-decoration:none;border-radius:20px;overflow:hidden;background:#fff;border:1px solid rgba(34,197,94,.18);transition:transform .3s,box-shadow .3s;">
        <!-- Gambar / Placeholder -->
        <div style="height:200px;background:linear-gradient(135deg,#bbf7d0,#4ade80);position:relative;display:flex;align-items:center;justify-content:center;">
          <?php if ($g->gambar): ?>
            <img src="<?= base_url('assets/uploads/gunung/'.$g->gambar) ?>" alt="<?= htmlspecialchars($g->nama_gunung) ?>"
                 style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;">
          <?php else: ?>
            <i class="fas fa-mountain" style="font-size:3rem;color:rgba(22,163,74,.4);"></i>
          <?php endif; ?>
          <!-- Overlay -->
          <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(5,46,22,.8) 0%,transparent 60%);"></div>
          <!-- Badge tingkat -->
          <div style="position:absolute;top:14px;left:14px;background:<?= $badge_class ?>;color:#fff;padding:5px 14px;border-radius:999px;font-size:.72rem;font-weight:700;">
            <?= ucfirst($g->tingkat_kesulitan) ?>
          </div>
          <!-- Ketinggian di bawah -->
          <div style="position:absolute;bottom:12px;left:16px;color:#fff;font-size:.8rem;font-weight:600;">
            <i class="fas fa-mountain" style="margin-right:4px;font-size:.7rem;"></i><?= number_format($g->ketinggian) ?> mdpl
          </div>
        </div>

        <!-- Body -->
        <div style="padding:20px 22px 22px;">
          <h3 style="color:#14532d;font-weight:800;font-size:1.1rem;margin-bottom:4px;"><?= htmlspecialchars($g->nama_gunung) ?></h3>
          <p style="color:#4b7055;font-size:.8rem;margin-bottom:12px;display:flex;align-items:center;gap:6px;">
            <i class="fas fa-map-marker-alt" style="color:#22c55e;"></i><?= htmlspecialchars($g->lokasi) ?>
          </p>
          <p style="color:#4b7055;font-size:.84rem;line-height:1.6;margin-bottom:16px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
            <?= htmlspecialchars($g->deskripsi) ?>
          </p>
          <div style="display:flex;align-items:center;justify-content:space-between;border-top:1px solid rgba(34,197,94,.12);padding-top:14px;">
            <span style="color:#4b7055;font-size:.75rem;"><i class="fas fa-users" style="margin-right:4px;color:#22c55e;"></i>Kuota: <?= $g->kuota_per_hari ?>/hari</span>
            <span style="color:#16a34a;font-size:.82rem;font-weight:700;">Lihat Detail →</span>
          </div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>

    <div style="text-align:center;margin-top:40px;">
      <a href="<?= base_url('gunung') ?>" style="padding:14px 32px;background:#16a34a;color:#fff;border-radius:14px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:8px;">
        <i class="fas fa-list"></i> Lihat Semua <?= $total_gunung ?> Gunung
      </a>
    </div>
  </div>
</section>

<!-- Fitur Unggulan -->
<section style="padding:72px 24px;background:#fff;">
  <div style="max-width:1280px;margin:0 auto;">
    <h2 style="text-align:center;font-size:2rem;font-weight:800;color:#14532d;margin-bottom:40px;">Fitur HikerBest</h2>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px;">
      <?php
      $fitur = [
        ['fa-mountain',     '#16a34a', 'Info Gunung',    'Data lengkap 15+ gunung: ketinggian, jalur, flora-fauna, kondisi terkini.'],
        ['fa-cloud-sun',    '#0ea5e9', 'Cuaca Real-Time','Prakiraan cuaca dan status keselamatan pendakian tiap gunung.'],
        ['fa-calendar-alt', '#8b5cf6', 'Booking Online', 'Reservasi pendakian online, kuota real-time, konfirmasi instan.'],
        ['fa-backpack',     '#f59e0b', 'Cek Peralatan',  'Checklist peralatan lengkap agar tidak ada yang tertinggal.'],
        ['fa-certificate',  '#ef4444', 'Sertifikat',     'Dapatkan sertifikat resmi setiap menyelesaikan pendakian.'],
        ['fa-shield-alt',   '#10b981', 'Keselamatan',    'Tips dan panduan keselamatan dari pendaki berpengalaman.'],
      ];
      foreach ($fitur as $f): ?>
      <div style="background:#f8fffe;border:1px solid rgba(34,197,94,.15);border-radius:16px;padding:24px;text-align:center;">
        <div style="width:52px;height:52px;background:<?= $f[1] ?>1a;border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
          <i class="fas <?= $f[0] ?>" style="font-size:1.3rem;color:<?= $f[1] ?>;"></i>
        </div>
        <h4 style="color:#14532d;font-weight:700;font-size:.95rem;margin-bottom:8px;"><?= $f[2] ?></h4>
        <p style="color:#4b7055;font-size:.8rem;line-height:1.6;"><?= $f[3] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section style="padding:72px 24px;background:linear-gradient(135deg,#dcf5e7,#f0faf4);">
  <div style="max-width:680px;margin:0 auto;text-align:center;">
    <h2 style="font-size:2rem;font-weight:800;color:#14532d;margin-bottom:16px;">Siap Mendaki?</h2>
    <p style="color:#4b7055;margin-bottom:32px;line-height:1.7;">Bergabung dengan ribuan pendaki Indonesia. Daftar gratis dan mulai rencanakan petualangan terbaikmu.</p>
    <?php if (!is_logged_in()): ?>
    <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
      <a href="<?= base_url('register') ?>" style="padding:14px 32px;background:#16a34a;color:#fff;border-radius:14px;font-weight:700;text-decoration:none;">
        <i class="fas fa-user-plus"></i> Daftar Sekarang
      </a>
      <a href="<?= base_url('gunung') ?>" style="padding:14px 32px;background:rgba(22,163,74,.1);color:#14532d;border:1px solid rgba(22,163,74,.3);border-radius:14px;font-weight:700;text-decoration:none;">
        Lihat Destinasi
      </a>
    </div>
    <?php else: ?>
    <a href="<?= base_url('gunung') ?>" style="padding:14px 32px;background:#16a34a;color:#fff;border-radius:14px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:8px;">
      <i class="fas fa-compass"></i> Cari Gunung Sekarang
    </a>
    <?php endif; ?>
  </div>
</section>

<!-- Footer -->
<footer style="background:#e8f5ed;border-top:1px solid rgba(34,197,94,.2);padding:40px 24px 20px;">
  <div style="max-width:1280px;margin:0 auto;display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:32px;margin-bottom:32px;">
    <div>
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
        <div style="width:32px;height:32px;background:#16a34a;border-radius:8px;display:flex;align-items:center;justify-content:center;">
          <i class="fas fa-mountain" style="color:#fff;font-size:14px;"></i>
        </div>
        <span style="font-weight:800;color:#14532d;">Hiker<span style="color:#22c55e;">Best</span></span>
      </div>
      <p style="color:#4b7055;font-size:.8rem;line-height:1.65;">Platform pendakian terlengkap untuk gunung-gunung Jawa Barat.</p>
    </div>
    <div>
      <h5 style="color:#14532d;font-weight:700;font-size:.875rem;margin-bottom:14px;">Gunung Populer</h5>
      <?php foreach (array_slice($gunung_featured, 0, 5) as $g): ?>
      <div style="margin-bottom:6px;">
        <a href="<?= base_url('gunung/'.$g->id_gunung) ?>" style="color:#4b7055;font-size:.8rem;text-decoration:none;">
          <i class="fas fa-chevron-right" style="font-size:10px;color:#22c55e;margin-right:6px;"></i><?= htmlspecialchars($g->nama_gunung) ?>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
    <div>
      <h5 style="color:#14532d;font-weight:700;font-size:.875rem;margin-bottom:14px;">Layanan</h5>
      <div style="margin-bottom:6px;"><a href="<?= base_url('booking') ?>" style="color:#4b7055;font-size:.8rem;text-decoration:none;"><i class="fas fa-chevron-right" style="font-size:10px;color:#22c55e;margin-right:6px;"></i>Booking Pendakian</a></div>
      <div style="margin-bottom:6px;"><a href="<?= base_url('cuaca') ?>"   style="color:#4b7055;font-size:.8rem;text-decoration:none;"><i class="fas fa-chevron-right" style="font-size:10px;color:#22c55e;margin-right:6px;"></i>Info Cuaca</a></div>
      <div style="margin-bottom:6px;"><a href="<?= base_url('peralatan') ?>" style="color:#4b7055;font-size:.8rem;text-decoration:none;"><i class="fas fa-chevron-right" style="font-size:10px;color:#22c55e;margin-right:6px;"></i>Peralatan</a></div>
      <div style="margin-bottom:6px;"><a href="<?= base_url('tips') ?>"    style="color:#4b7055;font-size:.8rem;text-decoration:none;"><i class="fas fa-chevron-right" style="font-size:10px;color:#22c55e;margin-right:6px;"></i>Tips Mendaki</a></div>
    </div>
  </div>
  <div style="border-top:1px solid rgba(34,197,94,.2);padding-top:20px;text-align:center;color:#4b7055;font-size:.8rem;">
    © <?= date('Y') ?> HikerBest — Jelajahi Puncak Jawa Barat. Dibuat dengan ❤ untuk pendaki Indonesia.
  </div>
</footer>

<script>
  // Navbar scroll effect
  window.addEventListener('scroll', () => {
    document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 20);
  });
</script>
</body>
</html>

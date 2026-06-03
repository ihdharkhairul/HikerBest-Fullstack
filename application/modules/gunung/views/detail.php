<?php $this->load->view('home/_header'); ?>

<div style="max-width:1280px;margin:32px auto;padding:0 24px;">

  <!-- Breadcrumb -->
  <div style="color:#4b7055;font-size:.8rem;margin-bottom:20px;">
    <a href="<?= base_url() ?>"       style="color:#16a34a;text-decoration:none;">Home</a> /
    <a href="<?= base_url('gunung') ?>" style="color:#16a34a;text-decoration:none;">Gunung</a> /
    <?= htmlspecialchars($gunung->nama_gunung) ?>
  </div>

  <div style="display:grid;grid-template-columns:1fr 340px;gap:32px;align-items:start;">

    <!-- Konten Utama -->
    <div>
      <!-- Header Card -->
      <div style="background:#fff;border:1px solid rgba(34,197,94,.18);border-radius:20px;overflow:hidden;margin-bottom:24px;">

        <!-- Cover -->
        <div style="height:320px;background:linear-gradient(135deg,#bbf7d0,#4ade80);position:relative;">
          <?php if ($gunung->gambar): ?>
            <img src="<?= base_url('assets/uploads/gunung/'.$gunung->gambar) ?>"
                 alt="<?= htmlspecialchars($gunung->nama_gunung) ?>"
                 style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;">
          <?php endif; ?>
          <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(5,46,22,.85) 0%,transparent 55%);"></div>
          <?php
            $badge = $gunung->tingkat_kesulitan;
            $badge_color = $badge==='mudah' ? '#16a34a' : ($badge==='sedang' ? '#d97706' : '#dc2626');
          ?>
          <div style="position:absolute;top:20px;left:20px;background:<?= $badge_color ?>;color:#fff;padding:6px 18px;border-radius:999px;font-size:.8rem;font-weight:700;">
            <?= ucfirst($badge) ?>
          </div>
          <div style="position:absolute;bottom:24px;left:24px;">
            <h1 style="color:#fff;font-size:2rem;font-weight:900;"><?= htmlspecialchars($gunung->nama_gunung) ?></h1>
            <p style="color:rgba(255,255,255,.8);margin-top:6px;"><i class="fas fa-map-marker-alt" style="margin-right:6px;color:#4ade80;"></i><?= htmlspecialchars($gunung->lokasi) ?></p>
          </div>
        </div>

        <!-- Stat Row -->
        <div style="display:flex;flex-wrap:wrap;gap:0;border-bottom:1px solid rgba(34,197,94,.12);">
          <?php
          $stats = [
            ['fa-mountain',     number_format($gunung->ketinggian).' mdpl', 'Ketinggian',    '#16a34a'],
            ['fa-route',        $gunung->jalur_pendakian ?? '—',            'Jalur',          '#8b5cf6'],
            ['fa-users',        $gunung->kuota_per_hari.' / hari',          'Kuota',          '#0ea5e9'],
            ['fa-star',         $gunung->rating ?? '0.0',                   'Rating',         '#f59e0b'],
          ];
          foreach ($stats as $s): ?>
          <div style="flex:1;min-width:140px;padding:20px;border-right:1px solid rgba(34,197,94,.12);text-align:center;">
            <i class="fas <?= $s[0] ?>" style="font-size:1.2rem;color:<?= $s[3] ?>;margin-bottom:8px;display:block;"></i>
            <div style="font-weight:800;color:#14532d;font-size:1rem;"><?= $s[1] ?></div>
            <div style="color:#4b7055;font-size:.75rem;"><?= $s[2] ?></div>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- Deskripsi -->
        <div style="padding:24px;">
          <h3 style="color:#14532d;font-weight:700;margin-bottom:12px;">Tentang <?= htmlspecialchars($gunung->nama_gunung) ?></h3>
          <p style="color:#4b7055;line-height:1.75;"><?= nl2br(htmlspecialchars($gunung->deskripsi ?? '')) ?></p>
        </div>
      </div>

      <!-- Info Jalur -->
      <?php if ($gunung->jalur_pendakian): ?>
      <div style="background:#fff;border:1px solid rgba(34,197,94,.18);border-radius:20px;padding:24px;margin-bottom:24px;">
        <h3 style="color:#14532d;font-weight:700;margin-bottom:12px;"><i class="fas fa-route" style="margin-right:8px;color:#16a34a;"></i>Jalur Pendakian</h3>
        <p style="color:#4b7055;line-height:1.75;"><?= nl2br(htmlspecialchars($gunung->jalur_pendakian)) ?></p>
      </div>
      <?php endif; ?>

      <!-- Cuaca Terkini -->
      <?php if ($cuaca_terkini): ?>
      <div style="background:#fff;border:1px solid rgba(14,165,233,.25);border-radius:20px;padding:24px;margin-bottom:24px;">
        <h3 style="color:#14532d;font-weight:700;margin-bottom:16px;"><i class="fas fa-cloud-sun" style="margin-right:8px;color:#0ea5e9;"></i>Cuaca Terkini</h3>
        <div style="display:flex;align-items:center;gap:24px;flex-wrap:wrap;">
          <div style="text-align:center;">
            <div style="font-size:2.5rem;font-weight:900;color:#0ea5e9;"><?= $cuaca_terkini->suhu ?>°C</div>
            <div style="color:#4b7055;font-size:.8rem;">Suhu</div>
          </div>
          <div>
            <div style="font-weight:700;color:#14532d;font-size:1.1rem;"><?= ucfirst($cuaca_terkini->kondisi) ?></div>
            <?php if ($cuaca_terkini->kelembaban): ?>
            <div style="color:#4b7055;font-size:.8rem;">Kelembaban: <?= $cuaca_terkini->kelembaban ?>%</div>
            <?php endif; ?>
            <div style="color:#4b7055;font-size:.75rem;margin-top:4px;">Update: <?= date('d M Y', strtotime($cuaca_terkini->tanggal)) ?></div>
          </div>
        </div>
      </div>
      <?php endif; ?>

      <!-- Ulasan -->
      <?php if (!empty($ulasan)): ?>
      <div style="background:#fff;border:1px solid rgba(34,197,94,.18);border-radius:20px;padding:24px;">
        <h3 style="color:#14532d;font-weight:700;margin-bottom:20px;"><i class="fas fa-star" style="margin-right:8px;color:#f59e0b;"></i>Ulasan Pendaki</h3>
        <?php foreach ($ulasan as $u): ?>
        <div style="border-bottom:1px solid rgba(34,197,94,.1);padding-bottom:16px;margin-bottom:16px;">
          <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
            <div style="width:36px;height:36px;background:#16a34a;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.875rem;">
              <?= strtoupper(substr($u->nama, 0, 1)) ?>
            </div>
            <div>
              <div style="font-weight:700;color:#14532d;font-size:.9rem;"><?= htmlspecialchars($u->nama) ?></div>
              <div style="color:#f59e0b;font-size:.75rem;">
                <?php for ($i=1;$i<=5;$i++) echo $i<=$u->rating ? '★' : '☆'; ?>
              </div>
            </div>
          </div>
          <p style="color:#4b7055;font-size:.875rem;line-height:1.6;"><?= htmlspecialchars($u->komentar) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <!-- Sidebar -->
    <div style="position:sticky;top:88px;">
      <!-- Booking Card -->
      <div style="background:#fff;border:2px solid rgba(22,163,74,.35);border-radius:20px;padding:24px;margin-bottom:20px;">
        <h4 style="color:#14532d;font-weight:800;font-size:1.1rem;margin-bottom:4px;">Booking Pendakian</h4>
        <p style="color:#4b7055;font-size:.8rem;margin-bottom:20px;">Kuota: <?= $gunung->kuota_per_hari ?> pendaki/hari</p>

        <?php if (is_logged_in()): ?>
          <?php if ($gunung->status === 'aktif'): ?>
          <a href="<?= base_url('booking/buat/'.$gunung->id_gunung) ?>"
             style="display:block;text-align:center;padding:14px;background:#16a34a;color:#fff;border-radius:12px;font-weight:700;text-decoration:none;margin-bottom:12px;">
            <i class="fas fa-calendar-plus"></i> Booking Sekarang
          </a>
          <?php else: ?>
          <div style="text-align:center;padding:14px;background:#fee2e2;color:#991b1b;border-radius:12px;font-weight:700;">
            <i class="fas fa-lock"></i> Pendakian Ditutup
          </div>
          <?php endif; ?>
        <?php else: ?>
        <a href="<?= base_url('login') ?>"
           style="display:block;text-align:center;padding:14px;background:#16a34a;color:#fff;border-radius:12px;font-weight:700;text-decoration:none;margin-bottom:12px;">
          Login untuk Booking
        </a>
        <?php endif; ?>

        <a href="<?= base_url('peralatan/checklist') ?>"
           style="display:block;text-align:center;padding:12px;background:rgba(22,163,74,.08);color:#14532d;border:1px solid rgba(22,163,74,.25);border-radius:12px;font-weight:600;text-decoration:none;font-size:.875rem;">
          <i class="fas fa-list-check"></i> Cek Peralatan
        </a>
      </div>

      <!-- Info Singkat -->
      <div style="background:#f0faf4;border:1px solid rgba(34,197,94,.2);border-radius:16px;padding:20px;">
        <h5 style="color:#14532d;font-weight:700;margin-bottom:14px;font-size:.9rem;">Info Pendakian</h5>
        <div style="display:flex;flex-direction:column;gap:10px;">
          <div style="display:flex;justify-content:space-between;font-size:.8rem;">
            <span style="color:#4b7055;">Ketinggian</span>
            <span style="color:#14532d;font-weight:700;"><?= number_format($gunung->ketinggian) ?> mdpl</span>
          </div>
          <div style="display:flex;justify-content:space-between;font-size:.8rem;">
            <span style="color:#4b7055;">Kesulitan</span>
            <span style="color:<?= $badge_color ?>;font-weight:700;"><?= ucfirst($gunung->tingkat_kesulitan) ?></span>
          </div>
          <div style="display:flex;justify-content:space-between;font-size:.8rem;">
            <span style="color:#4b7055;">Kuota/hari</span>
            <span style="color:#14532d;font-weight:700;"><?= $gunung->kuota_per_hari ?> orang</span>
          </div>
          <div style="display:flex;justify-content:space-between;font-size:.8rem;">
            <span style="color:#4b7055;">Status</span>
            <span style="color:<?= $gunung->status==='aktif' ? '#16a34a' : '#dc2626' ?>;font-weight:700;">
              <?= $gunung->status === 'aktif' ? '✓ Buka' : '✕ Tutup' ?>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php $this->load->view('home/_footer_script'); ?>

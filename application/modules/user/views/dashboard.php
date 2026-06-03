<?php $this->load->view('home/_header'); ?>

<div style="max-width:1280px;margin:32px auto;padding:0 24px;">

  <!-- Header Welcome -->
  <div style="background:linear-gradient(135deg,#052e16 0%,#14532d 100%);border-radius:20px;padding:32px;margin-bottom:28px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:20px;">
    <div>
      <p style="color:#4ade80;font-size:.8rem;font-weight:600;margin-bottom:4px;"><i class="fas fa-wave-square"></i> Selamat Datang Kembali</p>
      <h1 style="color:#fff;font-size:1.8rem;font-weight:800;"><?= htmlspecialchars($user->nama) ?></h1>
      <p style="color:rgba(255,255,255,.6);font-size:.85rem;margin-top:4px;"><?= htmlspecialchars($user->email) ?></p>
    </div>
    <div style="display:flex;gap:12px;flex-wrap:wrap;">
      <a href="<?= base_url('gunung') ?>" style="padding:11px 22px;background:#16a34a;color:#fff;border-radius:12px;text-decoration:none;font-weight:700;font-size:.85rem;">
        <i class="fas fa-compass"></i> Cari Gunung
      </a>
      <a href="<?= base_url('user/profil') ?>" style="padding:11px 22px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);color:#fff;border-radius:12px;text-decoration:none;font-weight:600;font-size:.85rem;">
        <i class="fas fa-user-cog"></i> Edit Profil
      </a>
    </div>
  </div>

  <!-- Stat Cards -->
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px;margin-bottom:28px;">
    <?php
    $cards = [
      ['icon'=>'fa-mountain',    'color'=>'#16a34a', 'bg'=>'#dcfce7', 'label'=>'Total Pendakian',   'value'=>$stats['total_pendakian']],
      ['icon'=>'fa-calendar-alt','color'=>'#8b5cf6', 'bg'=>'#ede9fe', 'label'=>'Total Booking',     'value'=>$stats['total_booking']],
      ['icon'=>'fa-certificate', 'color'=>'#f59e0b', 'bg'=>'#fef3c7', 'label'=>'Sertifikat',        'value'=>$stats['total_sertifikat']],
      ['icon'=>'fa-clock',       'color'=>'#0ea5e9', 'bg'=>'#e0f2fe', 'label'=>'Booking Pending',   'value'=>$stats['booking_pending']],
    ];
    foreach ($cards as $c): ?>
    <div style="background:#fff;border:1px solid rgba(0,0,0,.07);border-radius:16px;padding:22px;">
      <div style="width:44px;height:44px;background:<?= $c['bg'] ?>;border-radius:12px;display:flex;align-items:center;justify-content:center;margin-bottom:14px;">
        <i class="fas <?= $c['icon'] ?>" style="color:<?= $c['color'] ?>;font-size:1.1rem;"></i>
      </div>
      <div style="font-size:1.6rem;font-weight:800;color:#14532d;"><?= $c['value'] ?></div>
      <div style="color:#4b7055;font-size:.78rem;margin-top:4px;"><?= $c['label'] ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <div style="display:grid;grid-template-columns:1fr 340px;gap:24px;align-items:start;">

    <!-- Booking Terbaru -->
    <div>
      <div style="background:#fff;border:1px solid rgba(34,197,94,.18);border-radius:20px;overflow:hidden;margin-bottom:24px;">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:20px 24px;border-bottom:1px solid rgba(34,197,94,.1);">
          <h3 style="color:#14532d;font-weight:700;font-size:.95rem;">Booking Terbaru</h3>
          <a href="<?= base_url('user/booking') ?>" style="color:#16a34a;font-size:.78rem;text-decoration:none;">Lihat Semua →</a>
        </div>
        <?php if (empty($booking_terbaru)): ?>
        <div style="padding:40px;text-align:center;">
          <i class="fas fa-calendar-xmark" style="font-size:2rem;color:#d1d5db;margin-bottom:12px;display:block;"></i>
          <p style="color:#9ca3af;font-size:.875rem;">Belum ada booking</p>
          <a href="<?= base_url('gunung') ?>" style="display:inline-block;margin-top:12px;padding:10px 20px;background:#16a34a;color:#fff;border-radius:10px;text-decoration:none;font-size:.8rem;font-weight:600;">Cari Gunung</a>
        </div>
        <?php else: ?>
        <?php foreach (array_slice($booking_terbaru, 0, 5) as $b): ?>
        <?php
          $st = $b->status;
          $st_cfg = [
            'pending'      => ['#92400e','#fef3c7','Menunggu'],
            'dikonfirmasi' => ['#166534','#dcfce7','Dikonfirmasi'],
            'selesai'      => ['#1e3a5f','#dbeafe','Selesai'],
            'ditolak'      => ['#991b1b','#fee2e2','Ditolak'],
            'dibatalkan'   => ['#374151','#f3f4f6','Dibatalkan'],
          ][$st] ?? ['#374151','#f3f4f6', ucfirst($st)];
        ?>
        <div style="display:flex;align-items:center;gap:16px;padding:16px 24px;border-bottom:1px solid rgba(34,197,94,.07);">
          <div style="width:44px;height:44px;background:#dcfce7;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="fas fa-mountain" style="color:#16a34a;font-size:.9rem;"></i>
          </div>
          <div style="flex:1;min-width:0;">
            <div style="font-weight:700;color:#14532d;font-size:.875rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($b->nama_gunung) ?></div>
            <div style="color:#4b7055;font-size:.75rem;"><?= date('d M Y', strtotime($b->tanggal_pendakian)) ?> · <?= $b->jumlah_pendaki ?> orang</div>
          </div>
          <span style="padding:4px 12px;background:<?= $st_cfg[1] ?>;color:<?= $st_cfg[0] ?>;border-radius:999px;font-size:.7rem;font-weight:700;white-space:nowrap;">
            <?= $st_cfg[2] ?>
          </span>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <!-- Riwayat Pendakian -->
      <div style="background:#fff;border:1px solid rgba(34,197,94,.18);border-radius:20px;overflow:hidden;">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:20px 24px;border-bottom:1px solid rgba(34,197,94,.1);">
          <h3 style="color:#14532d;font-weight:700;font-size:.95rem;">Riwayat Pendakian</h3>
          <a href="<?= base_url('user/riwayat') ?>" style="color:#16a34a;font-size:.78rem;text-decoration:none;">Lihat Semua →</a>
        </div>
        <?php if (empty($riwayat_terbaru)): ?>
        <div style="padding:40px;text-align:center;">
          <i class="fas fa-route" style="font-size:2rem;color:#d1d5db;margin-bottom:12px;display:block;"></i>
          <p style="color:#9ca3af;font-size:.875rem;">Belum ada riwayat pendakian</p>
        </div>
        <?php else: ?>
        <?php foreach (array_slice($riwayat_terbaru, 0, 4) as $r): ?>
        <div style="display:flex;align-items:center;gap:16px;padding:16px 24px;border-bottom:1px solid rgba(34,197,94,.07);">
          <div style="width:44px;height:44px;background:#f0faf4;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden;">
            <?php if ($r->gambar): ?>
            <img src="<?= base_url('assets/uploads/gunung/'.$r->gambar) ?>" style="width:100%;height:100%;object-fit:cover;">
            <?php else: ?>
            <i class="fas fa-mountain" style="color:#16a34a;font-size:.9rem;"></i>
            <?php endif; ?>
          </div>
          <div style="flex:1;">
            <div style="font-weight:700;color:#14532d;font-size:.875rem;"><?= htmlspecialchars($r->nama_gunung) ?></div>
            <div style="color:#4b7055;font-size:.75rem;"><?= date('d M Y', strtotime($r->tanggal_mulai)) ?> · <?= number_format($r->ketinggian) ?> mdpl</div>
          </div>
          <span style="color:#16a34a;font-size:.75rem;font-weight:600;"><i class="fas fa-check-circle"></i> Selesai</span>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- Sidebar Kanan -->
    <div>
      <!-- Profil Card -->
      <div style="background:#fff;border:1px solid rgba(34,197,94,.18);border-radius:20px;padding:24px;margin-bottom:20px;text-align:center;">
        <div style="width:72px;height:72px;background:#16a34a;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:1.6rem;font-weight:800;color:#fff;">
          <?php if ($user->foto): ?>
          <img src="<?= base_url('assets/uploads/foto/'.$user->foto) ?>" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
          <?php else: ?>
          <?= strtoupper(substr($user->nama, 0, 1)) ?>
          <?php endif; ?>
        </div>
        <h4 style="color:#14532d;font-weight:700;font-size:1rem;"><?= htmlspecialchars($user->nama) ?></h4>
        <p style="color:#4b7055;font-size:.78rem;margin-top:4px;"><?= htmlspecialchars($user->email) ?></p>
        <p style="color:#4b7055;font-size:.75rem;"><?= $user->no_telp ?? '—' ?></p>
        <a href="<?= base_url('user/profil') ?>" style="display:block;margin-top:16px;padding:10px;background:#f0faf4;border:1px solid rgba(34,197,94,.2);color:#14532d;border-radius:10px;text-decoration:none;font-size:.8rem;font-weight:600;">
          <i class="fas fa-pen"></i> Edit Profil
        </a>
      </div>

      <!-- Menu Cepat -->
      <div style="background:#fff;border:1px solid rgba(34,197,94,.18);border-radius:20px;padding:20px;">
        <h5 style="color:#14532d;font-weight:700;font-size:.9rem;margin-bottom:14px;">Menu Cepat</h5>
        <?php
        $menus = [
          ['fa-calendar-alt', 'Booking Saya',        'user/booking',        '#8b5cf6'],
          ['fa-route',        'Riwayat Pendakian',    'user/riwayat',        '#16a34a'],
          ['fa-certificate',  'Sertifikat Saya',      'user/sertifikat',     '#f59e0b'],
          ['fa-list-check',   'Checklist Peralatan',  'peralatan/checklist', '#0ea5e9'],
          ['fa-mountain',     'Jelajahi Gunung',       'gunung',             '#ef4444'],
          ['fa-cloud-sun',    'Cek Cuaca',             'cuaca',              '#10b981'],
        ];
        foreach ($menus as $m): ?>
        <a href="<?= base_url($m[2]) ?>" style="display:flex;align-items:center;gap:12px;padding:10px;border-radius:10px;text-decoration:none;margin-bottom:4px;transition:background .2s;" onmouseover="this.style.background='#f0faf4'" onmouseout="this.style.background='transparent'">
          <div style="width:34px;height:34px;background:<?= $m[3] ?>18;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="fas <?= $m[0] ?>" style="color:<?= $m[3] ?>;font-size:.85rem;"></i>
          </div>
          <span style="color:#14532d;font-size:.82rem;font-weight:600;"><?= $m[1] ?></span>
          <i class="fas fa-chevron-right" style="color:#4b7055;font-size:.65rem;margin-left:auto;"></i>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<?php $this->load->view('home/_footer_script'); ?>

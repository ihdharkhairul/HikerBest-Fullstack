<?php $this->load->view('home/_header'); ?>

<div style="max-width:960px;margin:32px auto;padding:0 24px;">

  <!-- Breadcrumb -->
  <div style="color:#4b7055;font-size:.8rem;margin-bottom:20px;">
    <a href="<?= base_url() ?>"       style="color:#16a34a;text-decoration:none;">Home</a> /
    <a href="<?= base_url('cuaca') ?>" style="color:#16a34a;text-decoration:none;">Cuaca</a> /
    <?= htmlspecialchars($gunung->nama_gunung) ?>
  </div>

  <!-- Header -->
  <div style="background:linear-gradient(135deg,#0ea5e9,#0284c7);border-radius:20px;padding:28px 32px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
    <div>
      <p style="color:rgba(255,255,255,.7);font-size:.8rem;margin-bottom:4px;"><i class="fas fa-cloud-sun"></i> Cuaca Terkini</p>
      <h1 style="color:#fff;font-size:1.5rem;font-weight:800;"><?= htmlspecialchars($gunung->nama_gunung) ?></h1>
      <p style="color:rgba(255,255,255,.7);font-size:.85rem;margin-top:4px;"><?= htmlspecialchars($gunung->lokasi) ?></p>
    </div>
    <?php if ($terkini): ?>
    <div style="text-align:center;">
      <div style="font-size:3rem;font-weight:900;color:#fff;line-height:1;"><?= $terkini->suhu ?>°C</div>
      <div style="color:rgba(255,255,255,.8);font-size:.875rem;text-transform:capitalize;margin-top:4px;"><?= $terkini->kondisi ?></div>
    </div>
    <?php endif; ?>
  </div>

  <?php if ($terkini): ?>
  <!-- Detail cuaca terkini -->
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:14px;margin-bottom:28px;">
    <?php
    $detail_cards = [
      ['fa-thermometer-half', '#ef4444', '#fee2e2', 'Suhu',       $terkini->suhu.'°C'],
      ['fa-droplet',          '#0ea5e9', '#e0f2fe', 'Kelembaban',  ($terkini->kelembaban ?? '—').'%'],
      ['fa-wind',             '#8b5cf6', '#ede9fe', 'Angin',       ($terkini->kecepatan_angin ?? '—').' km/j'],
      ['fa-cloud-sun',        '#f59e0b', '#fef3c7', 'Kondisi',     ucfirst($terkini->kondisi)],
      ['fa-calendar-day',     '#16a34a', '#dcfce7', 'Tanggal',     date('d M Y', strtotime($terkini->tanggal))],
    ];
    foreach ($detail_cards as $dc): ?>
    <div style="background:#fff;border:1px solid rgba(34,197,94,.15);border-radius:14px;padding:18px;text-align:center;">
      <div style="width:40px;height:40px;background:<?= $dc[2] ?>;border-radius:10px;display:flex;align-items:center;justify-content:center;margin:0 auto 10px;">
        <i class="fas <?= $dc[0] ?>" style="color:<?= $dc[1] ?>;font-size:.95rem;"></i>
      </div>
      <div style="font-weight:800;color:#14532d;font-size:1rem;"><?= $dc[4] ?></div>
      <div style="color:#4b7055;font-size:.72rem;margin-top:2px;"><?= $dc[3] ?></div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <!-- Riwayat Cuaca -->
  <div style="background:#fff;border:1px solid rgba(34,197,94,.15);border-radius:20px;overflow:hidden;">
    <div style="padding:18px 24px;border-bottom:1px solid rgba(34,197,94,.08);">
      <h3 style="color:#14532d;font-weight:700;font-size:.95rem;">
        <i class="fas fa-history" style="color:#16a34a;margin-right:8px;"></i>Riwayat Cuaca 7 Hari
      </h3>
    </div>

    <?php if (empty($cuaca)): ?>
    <div style="padding:40px;text-align:center;">
      <i class="fas fa-cloud" style="font-size:2rem;color:#d1d5db;margin-bottom:12px;display:block;"></i>
      <p style="color:#9ca3af;font-size:.875rem;">Belum ada data cuaca tersedia</p>
    </div>
    <?php else: ?>
    <div style="overflow-x:auto;">
      <table style="width:100%;border-collapse:collapse;">
        <thead>
          <tr style="background:#f8fffe;border-bottom:1px solid rgba(34,197,94,.1);">
            <th style="padding:12px 20px;text-align:left;font-size:.75rem;color:#4b7055;font-weight:600;">Tanggal</th>
            <th style="padding:12px 16px;text-align:left;font-size:.75rem;color:#4b7055;font-weight:600;">Kondisi</th>
            <th style="padding:12px 16px;text-align:left;font-size:.75rem;color:#4b7055;font-weight:600;">Suhu</th>
            <th style="padding:12px 16px;text-align:left;font-size:.75rem;color:#4b7055;font-weight:600;">Kelembaban</th>
            <th style="padding:12px 16px;text-align:left;font-size:.75rem;color:#4b7055;font-weight:600;">Angin</th>
            <th style="padding:12px 16px;text-align:left;font-size:.75rem;color:#4b7055;font-weight:600;">Rekomendasi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $kondisi_map = [
            'cerah'    => ['#16a34a', '#dcfce7', 'fa-sun',       'Aman'],
            'berawan'  => ['#6b7280', '#f3f4f6', 'fa-cloud',     'Waspada'],
            'hujan'    => ['#0ea5e9', '#e0f2fe', 'fa-cloud-rain','Hati-hati'],
            'badai'    => ['#ef4444', '#fee2e2', 'fa-bolt',      'Jangan Mendaki'],
            'berkabut' => ['#9ca3af', '#f9fafb', 'fa-smog',      'Hati-hati'],
          ];
          foreach (array_slice($cuaca, 0, 14) as $c):
            $km = $kondisi_map[$c->kondisi] ?? ['#9ca3af','#f9fafb','fa-question','—'];
          ?>
          <tr style="border-bottom:1px solid rgba(34,197,94,.06);">
            <td style="padding:14px 20px;font-size:.82rem;color:#14532d;font-weight:600;">
              <?= date('D, d M Y', strtotime($c->tanggal)) ?>
            </td>
            <td style="padding:14px 16px;">
              <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;background:<?= $km[1] ?>;color:<?= $km[0] ?>;border-radius:8px;font-size:.75rem;font-weight:600;">
                <i class="fas <?= $km[2] ?>" style="font-size:.65rem;"></i><?= ucfirst($c->kondisi) ?>
              </span>
            </td>
            <td style="padding:14px 16px;color:#14532d;font-weight:700;font-size:.875rem;"><?= $c->suhu ?>°C</td>
            <td style="padding:14px 16px;color:#4b7055;font-size:.82rem;"><?= $c->kelembaban ? $c->kelembaban.'%' : '—' ?></td>
            <td style="padding:14px 16px;color:#4b7055;font-size:.82rem;"><?= $c->kecepatan_angin ? $c->kecepatan_angin.' km/j' : '—' ?></td>
            <td style="padding:14px 16px;">
              <span style="color:<?= $km[0] ?>;font-size:.75rem;font-weight:600;"><?= $km[3] ?></span>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

  <!-- Link ke Detail Gunung & Booking -->
  <div style="display:flex;gap:12px;margin-top:20px;flex-wrap:wrap;">
    <a href="<?= base_url('gunung/'.$gunung->id_gunung) ?>" style="padding:12px 24px;background:#f0faf4;border:1px solid rgba(34,197,94,.2);color:#14532d;border-radius:12px;text-decoration:none;font-weight:600;font-size:.875rem;">
      <i class="fas fa-mountain" style="margin-right:6px;color:#16a34a;"></i>Info Gunung
    </a>
    <?php if (is_logged_in()): ?>
    <a href="<?= base_url('booking/buat/'.$gunung->id_gunung) ?>" style="padding:12px 24px;background:#16a34a;color:#fff;border-radius:12px;text-decoration:none;font-weight:700;font-size:.875rem;">
      <i class="fas fa-calendar-plus" style="margin-right:6px;"></i>Booking Pendakian
    </a>
    <?php endif; ?>
  </div>
</div>

<?php $this->load->view('home/_footer_script'); ?>

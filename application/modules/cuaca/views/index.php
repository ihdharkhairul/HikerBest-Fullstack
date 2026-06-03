<?php $this->load->view('home/_header'); ?>

<div style="max-width:1200px;margin:32px auto;padding:0 24px;">

  <div style="margin-bottom:28px;">
    <h1 style="color:#14532d;font-weight:800;font-size:1.5rem;">
      <i class="fas fa-cloud-sun" style="color:#0ea5e9;margin-right:10px;"></i>Informasi Cuaca Gunung
    </h1>
    <p style="color:#4b7055;font-size:.875rem;margin-top:6px;">Kondisi cuaca terkini di seluruh gunung Jawa Barat</p>
  </div>

  <?php
  $kondisi_icon = [
    'cerah'    => ['fa-sun',         '#f59e0b', '#fef3c7'],
    'berawan'  => ['fa-cloud',       '#6b7280', '#f3f4f6'],
    'hujan'    => ['fa-cloud-rain',  '#0ea5e9', '#e0f2fe'],
    'badai'    => ['fa-bolt',        '#ef4444', '#fee2e2'],
    'berkabut' => ['fa-smog',        '#9ca3af', '#f9fafb'],
  ];
  ?>

  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:18px;">
    <?php foreach ($gunung_list as $g):
      $cuaca = $cuaca_terkini[$g->id_gunung] ?? null;
      $ki = $cuaca ? ($kondisi_icon[$cuaca->kondisi] ?? ['fa-question','#9ca3af','#f3f4f6']) : null;
      $kesulitan_color = $g->tingkat_kesulitan === 'mudah' ? '#16a34a' : ($g->tingkat_kesulitan === 'sedang' ? '#d97706' : '#dc2626');
    ?>
    <a href="<?= base_url('cuaca/'.$g->id_gunung) ?>" style="display:block;text-decoration:none;background:#fff;border:1px solid rgba(34,197,94,.15);border-radius:18px;overflow:hidden;transition:transform .25s,box-shadow .25s;" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(34,197,94,.12)'" onmouseout="this.style.transform='none';this.style.boxShadow='none'">

      <!-- Header card -->
      <div style="padding:18px 20px 14px;border-bottom:1px solid rgba(34,197,94,.08);display:flex;align-items:flex-start;justify-content:space-between;">
        <div style="flex:1;min-width:0;">
          <h3 style="color:#14532d;font-weight:700;font-size:.95rem;margin-bottom:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($g->nama_gunung) ?></h3>
          <p style="color:#4b7055;font-size:.75rem;display:flex;align-items:center;gap:4px;">
            <i class="fas fa-map-marker-alt" style="color:#22c55e;font-size:.65rem;"></i>
            <?= htmlspecialchars(explode(',', $g->lokasi)[0]) ?>
          </p>
        </div>
        <span style="padding:4px 10px;background:<?= $kesulitan_color ?>18;color:<?= $kesulitan_color ?>;border-radius:999px;font-size:.65rem;font-weight:700;white-space:nowrap;margin-left:8px;">
          <?= ucfirst($g->tingkat_kesulitan) ?>
        </span>
      </div>

      <!-- Cuaca info -->
      <div style="padding:18px 20px;">
        <?php if ($cuaca && $ki): ?>
        <div style="display:flex;align-items:center;gap:16px;">
          <div style="width:52px;height:52px;background:<?= $ki[2] ?>;border-radius:14px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="fas <?= $ki[0] ?>" style="font-size:1.4rem;color:<?= $ki[1] ?>;"></i>
          </div>
          <div style="flex:1;">
            <div style="font-size:1.6rem;font-weight:800;color:#14532d;line-height:1;"><?= $cuaca->suhu ?>°C</div>
            <div style="color:#4b7055;font-size:.8rem;margin-top:2px;text-transform:capitalize;"><?= $cuaca->kondisi ?></div>
            <?php if ($cuaca->kelembaban): ?>
            <div style="color:#4b7055;font-size:.72rem;margin-top:2px;">Kelembaban: <?= $cuaca->kelembaban ?>%</div>
            <?php endif; ?>
          </div>
          <div style="text-align:right;">
            <div style="font-size:.65rem;color:#9ca3af;">Update</div>
            <div style="font-size:.72rem;color:#4b7055;font-weight:600;"><?= date('d M', strtotime($cuaca->tanggal)) ?></div>
          </div>
        </div>

        <!-- Rekomendasi singkat -->
        <div style="margin-top:14px;padding:10px 14px;border-radius:10px;font-size:.75rem;
          <?php
            if ($cuaca->kondisi === 'cerah')    echo 'background:#dcfce7;color:#166534;';
            elseif ($cuaca->kondisi === 'berawan') echo 'background:#f3f4f6;color:#374151;';
            elseif ($cuaca->kondisi === 'hujan')   echo 'background:#dbeafe;color:#1e40af;';
            elseif ($cuaca->kondisi === 'badai')   echo 'background:#fee2e2;color:#991b1b;';
            else echo 'background:#f9fafb;color:#6b7280;';
          ?>">
          <i class="fas <?php
            if ($cuaca->kondisi === 'cerah')      echo 'fa-check-circle';
            elseif ($cuaca->kondisi === 'berawan') echo 'fa-info-circle';
            elseif ($cuaca->kondisi === 'hujan')   echo 'fa-exclamation-circle';
            elseif ($cuaca->kondisi === 'badai')   echo 'fa-times-circle';
            else echo 'fa-eye-slash';
          ?>" style="margin-right:6px;"></i>
          <?php
            if ($cuaca->kondisi === 'cerah')      echo 'Kondisi ideal untuk mendaki';
            elseif ($cuaca->kondisi === 'berawan') echo 'Kondisi cukup baik, tetap waspada';
            elseif ($cuaca->kondisi === 'hujan')   echo 'Waspada jalur licin & genangan';
            elseif ($cuaca->kondisi === 'badai')   echo 'Tidak disarankan mendaki';
            else echo 'Visibilitas terbatas, hati-hati';
          ?>
        </div>

        <?php else: ?>
        <div style="text-align:center;padding:16px 0;">
          <i class="fas fa-question-circle" style="font-size:1.6rem;color:#d1d5db;margin-bottom:8px;display:block;"></i>
          <p style="color:#9ca3af;font-size:.78rem;">Data cuaca belum tersedia</p>
        </div>
        <?php endif; ?>

        <div style="display:flex;align-items:center;justify-content:space-between;margin-top:14px;padding-top:12px;border-top:1px solid rgba(34,197,94,.08);">
          <span style="color:#4b7055;font-size:.72rem;"><i class="fas fa-mountain" style="color:#22c55e;margin-right:4px;font-size:.65rem;"></i><?= number_format($g->ketinggian) ?> mdpl</span>
          <span style="color:#16a34a;font-size:.75rem;font-weight:600;">Lihat Detail →</span>
        </div>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</div>

<?php $this->load->view('home/_footer_script'); ?>

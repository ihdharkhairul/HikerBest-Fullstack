<?php $this->load->view('home/_header'); ?>

<div style="max-width:840px;margin:32px auto;padding:0 24px;">

  <div style="display:flex;align-items:center;gap:10px;margin-bottom:24px;flex-wrap:wrap;justify-content:space-between;">
    <a href="<?= base_url('user/sertifikat') ?>" style="color:#16a34a;text-decoration:none;font-size:.875rem;">
      <i class="fas fa-arrow-left" style="margin-right:6px;"></i>Kembali ke Sertifikat
    </a>
    <button onclick="window.print()"
            style="padding:10px 22px;background:#16a34a;color:#fff;border:none;border-radius:10px;font-family:inherit;font-size:.875rem;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:8px;">
      <i class="fas fa-print"></i> Cetak / Simpan PDF
    </button>
  </div>

  <!-- Sertifikat Utama -->
  <div id="certificate-card" style="background:#fff;border:3px solid #d97706;border-radius:24px;overflow:hidden;position:relative;">

    <!-- Pattern pojok kiri atas -->
    <div style="position:absolute;top:0;left:0;width:120px;height:120px;background:linear-gradient(135deg,#fef3c7 0%,transparent 70%);border-radius:0 0 80px 0;pointer-events:none;"></div>
    <!-- Pattern pojok kanan bawah -->
    <div style="position:absolute;bottom:0;right:0;width:120px;height:120px;background:linear-gradient(315deg,#fef3c7 0%,transparent 70%);border-radius:80px 0 0 0;pointer-events:none;"></div>

    <!-- Header Sertifikat -->
    <div style="background:linear-gradient(135deg,#1c1917,#292524);padding:36px 40px 28px;text-align:center;position:relative;">
      <!-- Bintang dekor -->
      <div style="display:flex;justify-content:center;gap:8px;margin-bottom:14px;">
        <?php for ($i=0;$i<5;$i++): ?>
        <i class="fas fa-star" style="color:#fbbf24;font-size:.8rem;"></i>
        <?php endfor; ?>
      </div>

      <div style="display:flex;align-items:center;justify-content:center;gap:14px;margin-bottom:16px;">
        <div style="width:52px;height:52px;background:#16a34a;border-radius:14px;display:flex;align-items:center;justify-content:center;">
          <i class="fas fa-mountain" style="color:#fff;font-size:1.3rem;"></i>
        </div>
        <div style="text-align:left;">
          <div style="color:#fff;font-size:1.1rem;font-weight:900;">HikerBest</div>
          <div style="color:#fbbf24;font-size:.72rem;font-weight:600;letter-spacing:.1em;">PLATFORM PENDAKIAN INDONESIA</div>
        </div>
      </div>

      <h1 style="color:#fbbf24;font-size:1.5rem;font-weight:900;letter-spacing:.05em;margin-bottom:4px;">SERTIFIKAT PENDAKIAN</h1>
      <p style="color:rgba(255,255,255,.5);font-size:.78rem;letter-spacing:.08em;">CERTIFICATE OF ACHIEVEMENT</p>
    </div>

    <!-- Body Sertifikat -->
    <div style="padding:36px 48px;text-align:center;background:#fffbf0;position:relative;">

      <p style="color:#78716c;font-size:.9rem;margin-bottom:12px;">Diberikan kepada</p>
      <h2 style="color:#1c1917;font-size:2rem;font-weight:900;margin-bottom:8px;font-style:italic;">
        <?= htmlspecialchars($sertifikat->nama) ?>
      </h2>
      <div style="width:80px;height:3px;background:linear-gradient(90deg,#d97706,#f59e0b,#d97706);margin:0 auto 20px;border-radius:999px;"></div>

      <p style="color:#78716c;font-size:.9rem;margin-bottom:8px;">telah berhasil menyelesaikan pendakian ke</p>
      <h3 style="color:#14532d;font-size:1.5rem;font-weight:900;margin-bottom:6px;"><?= htmlspecialchars($sertifikat->nama_gunung) ?></h3>
      <p style="color:#4b7055;font-size:.85rem;margin-bottom:20px;">
        <i class="fas fa-map-marker-alt" style="color:#22c55e;margin-right:4px;"></i><?= htmlspecialchars($sertifikat->lokasi) ?>
        &nbsp;·&nbsp;
        <i class="fas fa-mountain" style="color:#16a34a;margin-right:4px;"></i><?= number_format($sertifikat->ketinggian) ?> mdpl
      </p>

      <!-- Divider ornamen -->
      <div style="display:flex;align-items:center;gap:12px;margin:20px 0;">
        <div style="flex:1;height:1px;background:linear-gradient(90deg,transparent,#d97706);"></div>
        <i class="fas fa-certificate" style="color:#d97706;font-size:1rem;"></i>
        <div style="flex:1;height:1px;background:linear-gradient(90deg,#d97706,transparent);"></div>
      </div>

      <!-- Tanggal & Nomor -->
      <div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:16px;margin-top:20px;">
        <div style="text-align:center;">
          <p style="color:#78716c;font-size:.72rem;margin-bottom:4px;letter-spacing:.05em;">TANGGAL PENDAKIAN</p>
          <p style="color:#1c1917;font-weight:800;font-size:.95rem;"><?= date('d F Y', strtotime($sertifikat->tanggal_selesai)) ?></p>
        </div>

        <!-- Cap / Seal -->
        <div style="width:80px;height:80px;background:linear-gradient(135deg,#d97706,#92400e);border-radius:50%;display:flex;align-items:center;justify-content:center;border:3px solid #fbbf24;flex-shrink:0;">
          <div style="text-align:center;">
            <i class="fas fa-check" style="color:#fff;font-size:.9rem;display:block;margin-bottom:2px;"></i>
            <span style="color:#fef3c7;font-size:.5rem;font-weight:700;letter-spacing:.05em;">RESMI</span>
          </div>
        </div>

        <div style="text-align:center;">
          <p style="color:#78716c;font-size:.72rem;margin-bottom:4px;letter-spacing:.05em;">NOMOR SERTIFIKAT</p>
          <p style="color:#1c1917;font-weight:800;font-size:.85rem;"><?= htmlspecialchars($sertifikat->no_sertifikat) ?></p>
        </div>
      </div>

      <!-- Footer sertifikat -->
      <div style="margin-top:24px;padding-top:16px;border-top:1px dashed rgba(215,119,6,.3);">
        <p style="color:#a8a29e;font-size:.72rem;">
          Sertifikat ini diterbitkan oleh HikerBest — Platform Pendakian Indonesia<br>
          Dokumen resmi dapat diverifikasi di hikerbest.id
        </p>
      </div>
    </div>
  </div>
</div>

<style>
  @media print {
    #navbar, #navbar + div, a[href*="sertifikat"], button { display:none !important; }
    body { background:#fff !important; }
    #certificate-card { border-radius:0 !important; box-shadow:none !important; margin:0 !important; }
    * { -webkit-print-color-adjust:exact !important; print-color-adjust:exact !important; }
  }
</style>

<?php $this->load->view('home/_footer_script'); ?>

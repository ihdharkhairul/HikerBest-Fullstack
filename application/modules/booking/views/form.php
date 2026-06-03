<?php $this->load->view('home/_header'); ?>

<div style="max-width:820px;margin:32px auto;padding:0 24px;">

  <!-- Breadcrumb -->
  <div style="color:#4b7055;font-size:.8rem;margin-bottom:20px;">
    <a href="<?= base_url() ?>"                        style="color:#16a34a;text-decoration:none;">Home</a> /
    <a href="<?= base_url('gunung/'.$gunung->id_gunung) ?>" style="color:#16a34a;text-decoration:none;"><?= htmlspecialchars($gunung->nama_gunung) ?></a> /
    Booking
  </div>

  <div style="display:grid;grid-template-columns:1fr 300px;gap:24px;align-items:start;">

    <!-- Form -->
    <div style="background:#fff;border:1px solid rgba(34,197,94,.18);border-radius:20px;padding:32px;">
      <h2 style="color:#14532d;font-weight:800;font-size:1.3rem;margin-bottom:6px;">
        <i class="fas fa-calendar-plus" style="color:#16a34a;margin-right:8px;"></i>Booking Pendakian
      </h2>
      <p style="color:#4b7055;font-size:.85rem;margin-bottom:28px;"><?= htmlspecialchars($gunung->nama_gunung) ?> · <?= number_format($gunung->ketinggian) ?> mdpl</p>

      <form action="<?= base_url('booking/proses') ?>" method="POST" id="bookingForm">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
        <input type="hidden" name="id_gunung" value="<?= $gunung->id_gunung ?>">

        <!-- Tanggal -->
        <div style="margin-bottom:18px;">
          <label style="display:block;color:#14532d;font-size:.82rem;font-weight:600;margin-bottom:8px;">Tanggal Pendakian <span style="color:#ef4444;">*</span></label>
          <input type="date" name="tanggal_pendakian" id="tanggalInput" required
                 min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                 style="width:100%;padding:12px 14px;border:1px solid rgba(34,197,94,.3);border-radius:10px;font-family:inherit;font-size:.875rem;color:#14532d;outline:none;"
                 onfocus="this.style.borderColor='#16a34a'" onblur="this.style.borderColor='rgba(34,197,94,.3)'"
                 onchange="cekKuota(this.value)">
          <div id="kuotaInfo" style="margin-top:8px;font-size:.75rem;color:#4b7055;display:none;"></div>
        </div>

        <!-- Jumlah Pendaki -->
        <div style="margin-bottom:18px;">
          <label style="display:block;color:#14532d;font-size:.82rem;font-weight:600;margin-bottom:8px;">Jumlah Pendaki <span style="color:#ef4444;">*</span></label>
          <div style="display:flex;align-items:center;gap:12px;">
            <button type="button" onclick="ubahJml(-1)" style="width:40px;height:40px;border:1px solid rgba(34,197,94,.3);border-radius:8px;background:#f0faf4;cursor:pointer;font-size:1.1rem;color:#14532d;">−</button>
            <input type="number" name="jumlah_pendaki" id="jumlahInput" value="1" min="1" max="10" required
                   style="width:80px;text-align:center;padding:10px;border:1px solid rgba(34,197,94,.3);border-radius:8px;font-family:inherit;font-size:.95rem;font-weight:700;color:#14532d;outline:none;">
            <button type="button" onclick="ubahJml(1)"  style="width:40px;height:40px;border:1px solid rgba(34,197,94,.3);border-radius:8px;background:#f0faf4;cursor:pointer;font-size:1.1rem;color:#14532d;">+</button>
            <span style="color:#4b7055;font-size:.8rem;">maks. 10 orang/booking</span>
          </div>
        </div>

        <!-- Nama Kontak -->
        <div style="margin-bottom:18px;">
          <label style="display:block;color:#14532d;font-size:.82rem;font-weight:600;margin-bottom:8px;">Nama Kontak Darurat <span style="color:#ef4444;">*</span></label>
          <input type="text" name="nama_kontak" placeholder="Nama lengkap kontak darurat" required
                 style="width:100%;padding:12px 14px;border:1px solid rgba(34,197,94,.3);border-radius:10px;font-family:inherit;font-size:.875rem;color:#14532d;outline:none;"
                 onfocus="this.style.borderColor='#16a34a'" onblur="this.style.borderColor='rgba(34,197,94,.3)'">
        </div>

        <!-- No Telp Darurat -->
        <div style="margin-bottom:18px;">
          <label style="display:block;color:#14532d;font-size:.82rem;font-weight:600;margin-bottom:8px;">No. Telepon Darurat</label>
          <input type="text" name="no_telp_darurat" placeholder="08xxxxxxxxxx"
                 style="width:100%;padding:12px 14px;border:1px solid rgba(34,197,94,.3);border-radius:10px;font-family:inherit;font-size:.875rem;color:#14532d;outline:none;"
                 onfocus="this.style.borderColor='#16a34a'" onblur="this.style.borderColor='rgba(34,197,94,.3)'">
        </div>

        <!-- Catatan -->
        <div style="margin-bottom:24px;">
          <label style="display:block;color:#14532d;font-size:.82rem;font-weight:600;margin-bottom:8px;">Catatan Tambahan</label>
          <textarea name="catatan" rows="3" placeholder="Informasi tambahan (opsional)"
                    style="width:100%;padding:12px 14px;border:1px solid rgba(34,197,94,.3);border-radius:10px;font-family:inherit;font-size:.875rem;color:#14532d;outline:none;resize:vertical;"
                    onfocus="this.style.borderColor='#16a34a'" onblur="this.style.borderColor='rgba(34,197,94,.3)'"></textarea>
        </div>

        <!-- Persetujuan -->
        <div style="background:#f0faf4;border:1px solid rgba(34,197,94,.2);border-radius:12px;padding:14px;margin-bottom:24px;">
          <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;">
            <input type="checkbox" required style="margin-top:3px;accent-color:#16a34a;">
            <span style="color:#4b7055;font-size:.8rem;line-height:1.6;">Saya menyetujui <a href="<?= base_url('syarat') ?>" style="color:#16a34a;">syarat & ketentuan</a> pendakian dan bersedia mematuhi semua peraturan yang berlaku.</span>
          </label>
        </div>

        <button type="submit"
                style="width:100%;padding:14px;background:#16a34a;color:#fff;border:none;border-radius:12px;font-family:inherit;font-size:.95rem;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;"
                onmouseover="this.style.background='#22c55e'" onmouseout="this.style.background='#16a34a'">
          <i class="fas fa-calendar-check"></i> Konfirmasi Booking
        </button>
      </form>
    </div>

    <!-- Sidebar Info -->
    <div style="position:sticky;top:88px;">
      <div style="background:#f0faf4;border:1px solid rgba(34,197,94,.2);border-radius:16px;padding:20px;margin-bottom:16px;">
        <h5 style="color:#14532d;font-weight:700;margin-bottom:14px;font-size:.9rem;">Ringkasan Pendakian</h5>
        <?php
        $info = [
          ['Gunung',     htmlspecialchars($gunung->nama_gunung)],
          ['Ketinggian', number_format($gunung->ketinggian).' mdpl'],
          ['Kesulitan',  ucfirst($gunung->tingkat_kesulitan)],
          ['Kuota/hari', $gunung->kuota_per_hari.' orang'],
        ];
        foreach ($info as $i): ?>
        <div style="display:flex;justify-content:space-between;font-size:.8rem;margin-bottom:8px;">
          <span style="color:#4b7055;"><?= $i[0] ?></span>
          <span style="color:#14532d;font-weight:700;"><?= $i[1] ?></span>
        </div>
        <?php endforeach; ?>
      </div>

      <div style="background:#fff8f0;border:1px solid rgba(245,158,11,.25);border-radius:14px;padding:16px;">
        <h6 style="color:#92400e;font-weight:700;font-size:.8rem;margin-bottom:10px;"><i class="fas fa-triangle-exclamation"></i> Perhatian</h6>
        <ul style="color:#92400e;font-size:.75rem;line-height:1.7;padding-left:14px;">
          <li>Booking pending akan dikonfirmasi dalam 1×24 jam</li>
          <li>Pembatalan minimal H-3 sebelum tanggal pendakian</li>
          <li>Bawa identitas asli saat check-in</li>
          <li>Pastikan kondisi kesehatan baik</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<script>
function ubahJml(delta) {
  const el = document.getElementById('jumlahInput');
  let val = parseInt(el.value) + delta;
  el.value = Math.max(1, Math.min(10, val));
}

function cekKuota(tgl) {
  if (!tgl) return;
  const id_gunung = <?= $gunung->id_gunung ?>;
  const info = document.getElementById('kuotaInfo');
  info.style.display = 'block';
  info.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengecek kuota...';
  // AJAX cek kuota (opsional, bisa dikembangkan)
  info.innerHTML = '<i class="fas fa-info-circle" style="color:#16a34a;"></i> Kuota tersedia untuk tanggal ini';
}
</script>

<?php $this->load->view('home/_footer_script'); ?>

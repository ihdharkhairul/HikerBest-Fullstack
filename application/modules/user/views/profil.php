<?php $this->load->view('home/_header'); ?>

<div style="max-width:900px;margin:32px auto;padding:0 24px;">

  <div style="display:flex;align-items:center;gap:8px;margin-bottom:24px;">
    <a href="<?= base_url('user/dashboard') ?>" style="color:#16a34a;text-decoration:none;font-size:.875rem;">Dashboard</a>
    <span style="color:#4b7055;">›</span>
    <span style="color:#4b7055;font-size:.875rem;">Profil Saya</span>
  </div>

  <div style="display:grid;grid-template-columns:280px 1fr;gap:24px;align-items:start;">

    <!-- Kartu Profil Kiri -->
    <div style="background:#fff;border:1px solid rgba(34,197,94,.18);border-radius:20px;padding:28px;text-align:center;">
      <div style="width:88px;height:88px;background:#16a34a;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:2rem;font-weight:800;color:#fff;overflow:hidden;">
        <?php if ($user->foto): ?>
        <img src="<?= base_url('assets/uploads/foto/'.$user->foto) ?>" style="width:100%;height:100%;object-fit:cover;">
        <?php else: ?>
        <?= strtoupper(substr($user->nama, 0, 1)) ?>
        <?php endif; ?>
      </div>
      <h3 style="color:#14532d;font-weight:800;font-size:1.1rem;"><?= htmlspecialchars($user->nama) ?></h3>
      <p style="color:#4b7055;font-size:.8rem;margin-top:4px;"><?= htmlspecialchars($user->email) ?></p>
      <div style="margin-top:12px;padding:8px 16px;background:#f0faf4;border-radius:999px;display:inline-block;">
        <span style="color:#16a34a;font-size:.78rem;font-weight:700;">Pendaki</span>
      </div>
      <div style="margin-top:20px;border-top:1px solid rgba(34,197,94,.1);padding-top:16px;text-align:left;">
        <div style="font-size:.75rem;color:#4b7055;margin-bottom:6px;"><i class="fas fa-phone" style="width:16px;color:#22c55e;"></i> <?= htmlspecialchars($user->no_telp ?? '—') ?></div>
        <div style="font-size:.75rem;color:#4b7055;margin-bottom:6px;"><i class="fas fa-map-marker-alt" style="width:16px;color:#22c55e;"></i> <?= htmlspecialchars($user->alamat ?? '—') ?></div>
        <div style="font-size:.75rem;color:#4b7055;"><i class="fas fa-calendar" style="width:16px;color:#22c55e;"></i> Bergabung <?= date('M Y', strtotime($user->created_at)) ?></div>
      </div>
    </div>

    <!-- Form Edit -->
    <div style="background:#fff;border:1px solid rgba(34,197,94,.18);border-radius:20px;padding:28px;">
      <h3 style="color:#14532d;font-weight:700;font-size:1rem;margin-bottom:24px;"><i class="fas fa-pen" style="margin-right:8px;color:#16a34a;"></i>Edit Profil</h3>

      <form action="<?= base_url('user/profil/update') ?>" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

          <div style="grid-column:span 2;">
            <label style="display:block;color:#14532d;font-size:.8rem;font-weight:600;margin-bottom:8px;">Nama Lengkap</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($user->nama) ?>" required
                   style="width:100%;padding:12px 14px;border:1px solid rgba(34,197,94,.3);border-radius:10px;font-family:inherit;font-size:.875rem;color:#14532d;outline:none;"
                   onfocus="this.style.borderColor='#16a34a'" onblur="this.style.borderColor='rgba(34,197,94,.3)'">
          </div>

          <div>
            <label style="display:block;color:#14532d;font-size:.8rem;font-weight:600;margin-bottom:8px;">Email</label>
            <input type="email" value="<?= htmlspecialchars($user->email) ?>" disabled
                   style="width:100%;padding:12px 14px;border:1px solid rgba(34,197,94,.2);border-radius:10px;font-family:inherit;font-size:.875rem;color:#9ca3af;background:#f9fafb;">
            <p style="color:#9ca3af;font-size:.72rem;margin-top:4px;">Email tidak dapat diubah</p>
          </div>

          <div>
            <label style="display:block;color:#14532d;font-size:.8rem;font-weight:600;margin-bottom:8px;">No. Telepon</label>
            <input type="text" name="no_telp" value="<?= htmlspecialchars($user->no_telp ?? '') ?>"
                   style="width:100%;padding:12px 14px;border:1px solid rgba(34,197,94,.3);border-radius:10px;font-family:inherit;font-size:.875rem;color:#14532d;outline:none;"
                   onfocus="this.style.borderColor='#16a34a'" onblur="this.style.borderColor='rgba(34,197,94,.3)'">
          </div>

          <div style="grid-column:span 2;">
            <label style="display:block;color:#14532d;font-size:.8rem;font-weight:600;margin-bottom:8px;">Alamat</label>
            <textarea name="alamat" rows="3"
                      style="width:100%;padding:12px 14px;border:1px solid rgba(34,197,94,.3);border-radius:10px;font-family:inherit;font-size:.875rem;color:#14532d;outline:none;resize:vertical;"
                      onfocus="this.style.borderColor='#16a34a'" onblur="this.style.borderColor='rgba(34,197,94,.3)'"><?= htmlspecialchars($user->alamat ?? '') ?></textarea>
          </div>

          <div>
            <label style="display:block;color:#14532d;font-size:.8rem;font-weight:600;margin-bottom:8px;">Password Baru <span style="color:#9ca3af;font-weight:400;">(kosongkan jika tidak diubah)</span></label>
            <input type="password" name="password_baru" placeholder="Min. 8 karakter"
                   style="width:100%;padding:12px 14px;border:1px solid rgba(34,197,94,.3);border-radius:10px;font-family:inherit;font-size:.875rem;color:#14532d;outline:none;"
                   onfocus="this.style.borderColor='#16a34a'" onblur="this.style.borderColor='rgba(34,197,94,.3)'">
          </div>

          <div>
            <label style="display:block;color:#14532d;font-size:.8rem;font-weight:600;margin-bottom:8px;">Foto Profil</label>
            <input type="file" name="foto" accept="image/jpeg,image/png,image/webp"
                   style="width:100%;padding:10px 14px;border:1px solid rgba(34,197,94,.3);border-radius:10px;font-family:inherit;font-size:.8rem;color:#14532d;">
            <p style="color:#9ca3af;font-size:.72rem;margin-top:4px;">JPG, PNG, WEBP — maks. 2MB</p>
          </div>

        </div>

        <div style="display:flex;gap:12px;margin-top:24px;">
          <button type="submit"
                  style="padding:12px 28px;background:#16a34a;color:#fff;border:none;border-radius:10px;font-family:inherit;font-size:.875rem;font-weight:700;cursor:pointer;"
                  onmouseover="this.style.background='#22c55e'" onmouseout="this.style.background='#16a34a'">
            <i class="fas fa-save"></i> Simpan Perubahan
          </button>
          <a href="<?= base_url('user/dashboard') ?>"
             style="padding:12px 24px;background:#f0faf4;border:1px solid rgba(34,197,94,.2);color:#14532d;border-radius:10px;text-decoration:none;font-size:.875rem;font-weight:600;">
            Batal
          </a>
        </div>
      </form>
    </div>
  </div>
</div>

<?php $this->load->view('home/_footer_script'); ?>

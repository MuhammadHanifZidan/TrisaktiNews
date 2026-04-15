<?= $this->extend('layout/auth') ?>
<?= $this->section('content') ?>

<section class="auth-page">
  <div class="auth-card" style="max-width: 540px;">

    <!-- Header -->
    <div class="auth-card__header">
      <!-- Avatar -->
      <div class="auth-card__logo" style="width:80px; height:80px; font-size:32px; font-weight:700; color:#fff;">
        H
      </div>
      <h2 class="auth-card__title">Hanif</h2>
      <p class="auth-card__subtitle">Hanif@email.com</p>
      <span class="auth-badge">Member</span>
    </div>

    <!-- Body -->
    <div class="auth-card__body">

      <!-- Info: Nama -->
      <div class="auth-form-group">
        <label>Nama</label>
        <div class="auth-input-wrap">
          <input type="text" class="auth-input" value="Hanif" disabled>
          <svg class="auth-input-icon" width="16" height="16" viewBox="0 0 24 24"
               fill="none" stroke="currentColor" stroke-width="2">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
            <circle cx="12" cy="7" r="4"/>
          </svg>
        </div>
      </div>

      <!-- Info: Email -->
      <div class="auth-form-group">
        <label>Email</label>
        <div class="auth-input-wrap">
          <input type="email" class="auth-input" value="Hanif@email.com" disabled>
          <svg class="auth-input-icon" width="16" height="16" viewBox="0 0 24 24"
               fill="none" stroke="currentColor" stroke-width="2">
            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
            <polyline points="22,6 12,12 2,6"/>
          </svg>
        </div>
      </div>

      <!-- Info: Member Sejak -->
      <div class="auth-form-group">
        <label>Member Sejak</label>
        <div class="auth-input-wrap">
          <input type="text" class="auth-input" value="12 April 2026" disabled>
          <svg class="auth-input-icon" width="16" height="16" viewBox="0 0 24 24"
               fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
            <line x1="16" y1="2" x2="16" y2="6"/>
            <line x1="8" y1="2" x2="8" y2="6"/>
            <line x1="3" y1="10" x2="21" y2="10"/>
          </svg>
        </div>
      </div>

      <!-- Divider -->
      <div class="auth-divider">aksi</div>

      <!-- Tombol Kembali ke Home -->
<a href="<?= base_url('/') ?>" class="auth-btn auth-btn--home" style="text-decoration:none;">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
         stroke="currentColor" stroke-width="2">
        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
        <polyline points="9 22 9 12 15 12 15 22"/>
    </svg>
    Kembali ke Home
</a>

      <!-- Tombol Logout -->
      <a href="/logout" class="auth-btn auth-btn--outline" style="text-decoration:none;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2">
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
          <polyline points="16 17 21 12 16 7"/>
          <line x1="21" y1="12" x2="9" y2="12"/>
        </svg>
        Logout
      </a>

    </div><!-- /.auth-card__body -->

  </div><!-- /.auth-card -->
</section>

<?= $this->endSection() ?>
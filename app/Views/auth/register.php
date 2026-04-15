<?= $this->extend('layout/auth') ?>
<?= $this->section('content') ?>

<section class="auth-page">
  <div class="auth-card">
 
    <!-- Header -->
    <div class="auth-card__header">
      <div class="auth-card__logo">
        <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round" width="28" height="28">
          <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
          <circle cx="8.5" cy="7" r="4"/>
          <line x1="20" y1="8" x2="20" y2="14"/>
          <line x1="23" y1="11" x2="17" y2="11"/>
        </svg>
      </div>
      <h2 class="auth-card__title">Register</h2>
      <p class="auth-card__subtitle">Bergabung dengan komunitas Edu Meeting</p>
    </div>
 
    <!-- Body -->
    <div class="auth-card__body">
 
      <form action="/register" method="post">
 
        <!-- Nama -->
        <div class="auth-form-group">
          <label for="reg-name">Nama</label>
          <div class="auth-input-wrap">
            <input type="text" id="reg-name" name="name"
                   class="auth-input" placeholder="Nama lengkap Anda" required>
            <svg class="auth-input-icon" width="16" height="16" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2">
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
              <circle cx="12" cy="7" r="4"/>
            </svg>
          </div>
        </div>
 
        <!-- Email -->
        <div class="auth-form-group">
          <label for="reg-email">Email</label>
          <div class="auth-input-wrap">
            <input type="email" id="reg-email" name="email"
                   class="auth-input" placeholder="nama@email.com" required>
            <svg class="auth-input-icon" width="16" height="16" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
              <polyline points="22,6 12,12 2,6"/>
            </svg>
          </div>
        </div>
 
        <!-- Password -->
        <div class="auth-form-group">
          <label for="reg-password">Password</label>
          <div class="auth-input-wrap">
            <input type="password" id="reg-password" name="password"
                   class="auth-input auth-input--password" placeholder="Min. 8 karakter" required>
            <svg class="auth-input-icon" width="16" height="16" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
            <button type="button" class="auth-pwd-toggle"
                    onclick="this.previousElementSibling.previousElementSibling.type = this.previousElementSibling.previousElementSibling.type === 'password' ? 'text' : 'password'"
                    title="Tampilkan password">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                   stroke="currentColor" stroke-width="2">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
            </button>
          </div>
        </div>
 
        <!-- Tombol submit -->
        <button type="submit" class="auth-btn auth-btn--primary">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
               stroke="currentColor" stroke-width="2">
            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
            <circle cx="8.5" cy="7" r="4"/>
            <line x1="20" y1="8" x2="20" y2="14"/>
            <line x1="23" y1="11" x2="17" y2="11"/>
          </svg>
          Register
        </button>
 
      </form>
 
    </div><!-- /.auth-card__body -->
 
    <div class="auth-card__footer">
      Sudah punya akun? <a href="/login">Login di sini</a>
    </div>
 
  </div><!-- /.auth-card -->
</section>
<?= $this->endSection() ?> 
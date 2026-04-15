<?= $this->extend('layout/auth') ?>
<?= $this->section('content') ?>

<section class="auth-page">
  <div class="auth-card">
 
    <!-- Header -->
    <div class="auth-card__header">
      <div class="auth-card__logo">
        <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round" width="28" height="28">
          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
          <circle cx="12" cy="7" r="4"/>
        </svg>
      </div>
      <h2 class="auth-card__title">Login</h2>
      <p class="auth-card__subtitle">Masuk ke akun Edu Meeting Anda</p>
    </div>
 
    <!-- Body -->
    <div class="auth-card__body">
 
      <form action="/login" method="post">
 
        <!-- Email -->
        <div class="auth-form-group">
          <label for="login-email">Email</label>
          <div class="auth-input-wrap">
            <input type="email" id="login-email" name="email"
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
          <label for="login-password">Password</label>
          <div class="auth-input-wrap">
            <input type="password" id="login-password" name="password"
                   class="auth-input auth-input--password" placeholder="Masukkan password" required>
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
 
        <!-- Remember me & Lupa password -->
        <div class="auth-check-row">
          <label class="auth-checkbox">
            <input type="checkbox" name="remember"> Ingat saya
          </label>
          <a href="/forgot-password" class="auth-forgot-link">Lupa password?</a>
        </div>
 
        <!-- Tombol submit -->
        <button type="submit" class="auth-btn auth-btn--primary">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
               stroke="currentColor" stroke-width="2">
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
            <polyline points="10 17 15 12 10 7"/>
            <line x1="15" y1="12" x2="3" y2="12"/>
          </svg>
          Login
        </button>
 
      </form>
 
    </div><!-- /.auth-card__body -->
 
    <div class="auth-card__footer">
      Belum punya akun? <a href="/register">Daftar sekarang</a>
    </div>
 
  </div><!-- /.auth-card -->
</section>

<?= $this->endSection() ?>
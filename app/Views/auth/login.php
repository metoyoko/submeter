<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center my-4 animate-fade-in">
    <div class="col-md-5 col-lg-4">
        <div class="card card-custom shadow-sm border-0 overflow-hidden">
            <div class="p-4 text-white text-center" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
                <div class="d-inline-flex align-items-center justify-content-center bg-white bg-opacity-25 rounded-circle p-3 mb-2" style="width: 56px; height: 56px;">
                    <i class="bi bi-box-arrow-in-right fs-3"></i>
                </div>
                <h4 class="fw-bold mb-1">Welcome Back</h4>
                <p class="small text-white-50 mb-0">Sign in to your submeter account</p>
            </div>

            <div class="card-body p-4">
                <form action="<?= site_url('login') ?>" method="POST" autocomplete="off">
                    <?= csrf_field() ?>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?= old('email') ?>" placeholder="juan@example.com" required autofocus>
                        </div>
                    </div>

                    <!-- Password with Eye Toggle -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="password" class="form-label fw-semibold mb-0">Password</label>
                            <a href="<?= site_url('forgot-password') ?>" class="text-decoration-none small text-primary fw-medium">Forgot Password?</a>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="Enter your password" required>
                            <button class="btn btn-outline-secondary" type="button" id="toggleLoginPasswordBtn" title="Toggle password visibility">
                                <i class="bi bi-eye" id="toggleLoginPasswordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary-custom w-100 py-2 fs-6" data-loading-text="Signing In...">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
                    </button>
                </form>

                <div class="text-center mt-3 pt-3 border-top">
                    <span class="text-muted small">Don't have an account yet?</span>
                    <a href="<?= site_url('register') ?>" class="text-decoration-none fw-semibold ms-1 small">Sign Up</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Toggle Password Visibility Eye Logic
    const toggleBtn = document.getElementById('toggleLoginPasswordBtn');
    const inputField = document.getElementById('password');
    const icon = document.getElementById('toggleLoginPasswordIcon');

    if (toggleBtn && inputField && icon) {
        toggleBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const isPassword = inputField.getAttribute('type') === 'password';
            inputField.setAttribute('type', isPassword ? 'text' : 'password');
            if (isPassword) {
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash', 'text-primary');
            } else {
                icon.classList.remove('bi-eye-slash', 'text-primary');
                icon.classList.add('bi-eye');
            }
        });
    }
</script>
<?= $this->endSection() ?>

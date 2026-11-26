<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center my-4 animate-fade-in">
    <div class="col-md-6 col-lg-5">
        <div class="card card-custom shadow-sm border-0 overflow-hidden">
            <div class="p-4 text-white text-center" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
                <div class="d-inline-flex align-items-center justify-content-center bg-white bg-opacity-25 rounded-circle p-3 mb-2" style="width: 56px; height: 56px;">
                    <i class="bi bi-person-plus-fill fs-3"></i>
                </div>
                <h4 class="fw-bold mb-1">Create Account</h4>
                <p class="small text-white-50 mb-0">Start managing your electricity & water submeters</p>
            </div>

            <div class="card-body p-4">
                <form action="<?= site_url('register') ?>" method="POST" autocomplete="off" id="registerForm">
                    <?= csrf_field() ?>

                    <!-- Full Name -->
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?= old('name') ?>" placeholder="e.g. Juan Dela Cruz" required>
                        </div>
                    </div>

                    <!-- Email Address -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?= old('email') ?>" placeholder="juan@example.com" required>
                        </div>
                    </div>

                    <!-- Password with Eye Toggle -->
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="At least 6 characters" required minlength="6">
                            <button class="btn btn-outline-secondary" type="button" id="togglePasswordBtn" title="Toggle password visibility">
                                <i class="bi bi-eye" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                        <div class="form-text small text-muted">Click the eye icon to show/hide your password.</div>
                    </div>

                    <!-- Confirm Password with Eye Toggle -->
                    <div class="mb-4">
                        <label for="password_confirm" class="form-label fw-semibold">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-shield-check"></i></span>
                            <input type="password" class="form-control" id="password_confirm" name="password_confirm" 
                                   placeholder="Re-type your password" required minlength="6">
                            <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPasswordBtn" title="Toggle password visibility">
                                <i class="bi bi-eye" id="toggleConfirmPasswordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Security / Secret Questions for Password Recovery -->
                    <div class="p-3 bg-primary-subtle rounded-3 mb-4 border border-primary-subtle">
                        <div class="d-flex align-items-center gap-2 mb-2 text-primary fw-bold small">
                            <i class="bi bi-shield-lock-fill fs-5"></i>
                            <span>Security Questions (for Password Recovery)</span>
                        </div>
                        <p class="text-muted small mb-3" style="font-size: 0.78rem;">
                            These 2 secret questions will be required to verify your identity if you ever forget your password.
                        </p>

                        <!-- Question 1: Mother's First Name -->
                        <div class="mb-3">
                            <label for="mother_name" class="form-label fw-semibold small text-dark">
                                Secret Question 1: What is your Mother's First Name? <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-primary"><i class="bi bi-heart-fill"></i></span>
                                <input type="text" class="form-control" id="mother_name" name="mother_name" 
                                       value="<?= old('mother_name') ?>" placeholder="e.g. Maria" required minlength="2" maxlength="100">
                            </div>
                        </div>

                        <!-- Question 2: Your Birthday -->
                        <div class="mb-1">
                            <label for="birthday" class="form-label fw-semibold small text-dark">
                                Secret Question 2: What is your Birthday? <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-primary date-picker-trigger" title="Tap to open calendar"><i class="bi bi-cake2-fill"></i></span>
                                <input type="date" class="form-control" id="birthday" name="birthday" 
                                       value="<?= old('birthday') ?>" max="<?= date('Y-m-d') ?>" required>
                                <button type="button" class="btn btn-outline-light border border-start-0 text-muted bg-white px-2 date-picker-trigger" title="Open Calendar">
                                    <i class="bi bi-calendar3 text-primary"></i>
                                </button>
                            </div>
                            <div class="mt-2" id="birthdayPreviewWrap" style="<?= old('birthday') ? '' : 'display: none;' ?>">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 small fw-semibold" id="birthdayFriendly">
                                    <i class="bi bi-cake2 me-1"></i> <span id="birthdayFriendlyText"></span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Default Main Meter Notice -->
                    <div class="p-3 bg-light rounded-3 mb-4 border small">
                        <div class="fw-semibold text-secondary mb-1">
                            <i class="bi bi-info-circle-fill text-primary me-1"></i> Included by default:
                        </div>
                        <ul class="mb-0 ps-3 text-muted">
                            <li>1 Main <strong>Electricity Meter</strong> (kWh billing)</li>
                            <li>1 Main <strong>Water Meter</strong> (m³ billing)</li>
                        </ul>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary-custom w-100 py-2 fs-6" data-loading-text="Creating Account...">
                        <i class="bi bi-check-lg me-1"></i> Complete Registration
                    </button>
                </form>

                <div class="text-center mt-3 pt-3 border-top">
                    <span class="text-muted small">Already have an account?</span>
                    <a href="<?= site_url('login') ?>" class="text-decoration-none fw-semibold ms-1 small">Sign In</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Toggle Password Visibility Eye Logic
    function setupPasswordToggle(buttonId, inputId, iconId) {
        const toggleBtn = document.getElementById(buttonId);
        const inputField = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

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
    }

    setupPasswordToggle('togglePasswordBtn', 'password', 'togglePasswordIcon');
    setupPasswordToggle('toggleConfirmPasswordBtn', 'password_confirm', 'toggleConfirmPasswordIcon');

    // Interactive Birthday preview with formatted date & calculated age
    const bdayInput = document.getElementById('birthday');
    const bdayWrap = document.getElementById('birthdayPreviewWrap');
    const bdayText = document.getElementById('birthdayFriendlyText');

    function updateBirthdayDisplay() {
        if (!bdayInput || !bdayWrap || !bdayText) return;
        const val = bdayInput.value;
        if (!val) {
            bdayWrap.style.display = 'none';
            return;
        }
        const parts = val.split('-');
        if (parts.length !== 3) return;
        const birthDate = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
        if (isNaN(birthDate.getTime())) return;

        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        
        const today = new Date();
        let age = today.getFullYear() - birthDate.getFullYear();
        const m = today.getMonth() - birthDate.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }

        const ageStr = age >= 0 ? ` &bull; ${age} yrs old` : '';
        bdayText.innerHTML = `${months[birthDate.getMonth()]} ${birthDate.getDate()}, ${birthDate.getFullYear()} (${days[birthDate.getDay()]})${ageStr}`;
        bdayWrap.style.display = 'block';
    }

    if (bdayInput) {
        bdayInput.addEventListener('input', updateBirthdayDisplay);
        bdayInput.addEventListener('change', updateBirthdayDisplay);
        updateBirthdayDisplay();
    }
</script>
<?= $this->endSection() ?>

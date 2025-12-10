<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card border-0 shadow-lg rounded-4" style="width: 100%; max-width: 400px;">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <i class="bi bi-key-fill display-4 text-warning"></i>
                <h4 class="fw-bold mt-2">Forgot Password?</h4>
                <p class="text-muted small">Enter your email to receive a reset link.</p>
            </div>

            <?php Flasher::flash(); ?>

            <form action="<?= BASEURL; ?>/auth/processForgot" method="POST">
                <div class="mb-4">
                    <label class="form-label small fw-bold">Email Address</label>
                    <input type="email" name="email" class="form-control rounded-pill ps-3" placeholder="name@example.com" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold">
                    Send Reset Link
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="<?= BASEURL; ?>/home" class="text-decoration-none small text-muted">
                    <i class="bi bi-arrow-left"></i> Back to Login
                </a>
            </div>
        </div>
    </div>
</div>
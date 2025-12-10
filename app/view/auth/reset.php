<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card border-0 shadow-lg rounded-4" style="width: 100%; max-width: 400px;">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <h4 class="fw-bold">Set New Password</h4>
                <p class="text-muted small">Please create a strong password.</p>
            </div>

            <?php Flasher::flash(); ?>

            <form action="<?= BASEURL; ?>/auth/processReset" method="POST">
                <input type="hidden" name="token" value="<?= $data['token']; ?>">

                <div class="mb-3">
                    <label class="form-label small fw-bold">New Password</label>
                    <input type="password" name="password" class="form-control rounded-pill ps-3" required minlength="6">
                </div>
                
                <div class="mb-4">
                    <label class="form-label small fw-bold">Confirm Password</label>
                    <input type="password" name="conf_password" class="form-control rounded-pill ps-3" required>
                </div>

                <button type="submit" class="btn btn-success w-100 rounded-pill fw-bold">
                    Change Password
                </button>
            </form>
        </div>
    </div>
</div>
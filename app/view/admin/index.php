<?php $this->partial('navbar'); ?>

<div class="container" style="min-height: 80vh; margin-top: 6rem;">
    <h2 class="fw-bold mb-4">Admin Approval <span class="badge bg-danger">Admin Only</span></h2>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h5 class="card-title mb-4">Pending Deposits</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>User Info</th>
                            <th>Plan / Amount</th>
                            <th>Proof (TXID)</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['pending_deposits'] as $dep) : ?>
                            <tr>
                                <td><?= Sanitizer::escape($dep['created_at']); ?></td>
                                <td>
                                    <strong><?= Sanitizer::escape($dep['username']); ?></strong><br>
                                    <small class="text-muted"><?= Sanitizer::escape($dep['user_email']); ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark mb-1"><?= Sanitizer::escape($dep['plan_name']); ?></span><br>
                                    <span class="fw-bold text-success">$<?= Sanitizer::escape($dep['amount']); ?></span>
                                </td>

                                <td style="max-width: 200px; word-wrap: break-word;">
                                    <small class="d-block text-muted">Sender:</small>
                                    <span class="small"><?= Sanitizer::escape($dep['wallet_sender']); ?></span>

                                    <small class="d-block text-muted mt-1">TXID:</small>
                                    <a href="https://bscscan.com/tx/<?= Sanitizer::escape($dep['trx_hash']); ?>" target="_blank" class="small text-primary text-decoration-underline">
                                        <?= substr($dep['trx_hash'], 0, 10) . '...'; ?>
                                    </a>
                                </td>

                                <td><span class="badge bg-warning"><?= Sanitizer::escape($dep['status']); ?></span></td>

                                <td>
                                    <a href="<?= BASEURL; ?>/admin/approve/<?= $dep['id']; ?>"
                                        class="btn btn-sm btn-success fw-bold mb-1"
                                        onclick="return confirm('TXID Valid? Uang sudah masuk?');">
                                        <i class="bi bi-check-lg"></i> Approve
                                    </a>
                                    <br>
                                    <a href="<?= BASEURL; ?>/admin/reject/<?= $dep['id']; ?>"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Tolak deposit ini?');">
                                        <i class="bi bi-x-lg"></i> Reject
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <tbody>

                        <?php if (empty($data['pending_deposits'])): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No pending deposits.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
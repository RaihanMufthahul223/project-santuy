<?php $this->partial('navbar'); ?>

<div class="container mt-5 pt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-shield-lock-fill text-danger"></i> Manage Withdrawals</h2>
        <a href="<?= BASEURL; ?>/admin" class="btn btn-outline-secondary btn-sm">Back to Dashboard</a>
    </div>

    <div class="row">
        <div class="col-12">
            <?php Flasher::flash(); ?>
        </div>
    </div>

    <div class="card border-0 shadow-lg rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="p-3">Date</th>
                            <th>User</th>
                            <th>Amount</th>
                            <th>Address</th>
                            <th>Status</th>
                            <th class="text-end p-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['transactions'] as $trx) : ?>
                            <tr>
                                <td class="p-3"><?= date('d M Y H:i', strtotime(Sanitizer::escape($trx['created_at']))); ?></td>
                                <td>
                                    <strong><?= $trx['username']; ?></strong><br>
                                    <small class="text-muted"><?= Sanitizer::escape($trx['email']); ?></small>
                                </td>
                                <td class="fw-bold text-danger">- <?= Sanitizer::escape($trx['amount']); ?> USDT</td>
                                <td>
                                    <span class="badge bg-light text-dark border font-monospace">
                                        <?= substr(Sanitizer::escape($trx['wallet_address']), 0, 6) . '...' . substr(Sanitizer::escape($trx['wallet_address']), -4); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($trx['status'] == 'Paid'): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Paid</span>
                                    <?php elseif ($trx['status'] == 'Pending'): ?>
                                        <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3">Pending</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3"><?= Sanitizer::escape($trx['status']); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end p-3">
                                    <?php if ($trx['status'] == 'Pending'): ?>
                                        <a href="<?= BASEURL; ?>/AdminPayouts/approve/<?= $trx['id']; ?>"
                                            class="btn btn-sm btn-success fw-bold"
                                            onclick="return confirm('Have you transferred to the user? Change the status to Paid?');">
                                            <i class="bi bi-check-lg"></i> Pay
                                        </a>
                                        <a href="<?= BASEURL; ?>/AdminPayouts/reject/<?= $trx['id']; ?>"
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Reject this withdrawal?');">
                                            <i class="bi bi-x"></i>
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-light text-muted" disabled><i class="bi bi-check2-all"></i> Done</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


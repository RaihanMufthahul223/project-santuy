<?php
$this->partial('navbar');
?>

<!-- Header Section -->
<header class="page-header gs-fade-in">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Real-time Payouts</h1>
        <p class="lead opacity-75">Transparent transactions directly from our staking pools to user wallets.</p>
    </div>
</header>

<!-- Payouts Table -->
<section class="payouts-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Main Table -->
                <div class="table-card gs-scale-up">
                    <div class="table-header-custom">
                        <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-list-check me-2 text-muted"></i> Latest Transactions</h5>
                        <div class="live-badge">
                            <span class="live-dot"></span> Live Updates
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-custom">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>USDT Balance</th>
                                    <th>Address</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($data['transactions'] as $trx) : ?>
                                    <?php
                                    $wallet = Sanitizer::escape($trx['wallet_address']);
                                    $masked_wallet = substr($wallet, 0, 5) . '...' . substr($wallet, -4);
                                    
                                    $date = date('Y-m-d H:i', strtotime($trx['created_at']));
                                    ?>

                                    <tr>
                                        <td data-label="Date"><?= $date; ?></td>
                                        <td data-label="USDT Balance" class="amount-text text-success">
                                            + <?= Sanitizer::escape($trx['amount']); ?> USDT
                                        </td>
                                        <td data-label="Address">
                                            <?= $masked_wallet; ?>
                                            <i class="bi bi-check-circle-fill text-success ms-1 small" title="Verified"></i>
                                        </td>
                                        <td data-label="Status">
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3">
                                                <i class="bi bi-check2 me-1"></i> <?= Sanitizer::escape($trx['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                                <?php if (empty($data['transactions'])): ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            <i class="bi bi-inbox fs-1 d-block mb-3 opacity-25"></i>
                                            No transactions found yet. Be the first!
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $this->partial('navbar'); ?>

<div class="info-bar gs-fade-down">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <p>
          You can invite your friends or share your referral link on social
          networks, blogs or forums online. For massive results we recommend
          you to advertise your referral link. You can also
          <a
            href="index.html#plans"
            class="text-white fw-bold text-decoration-underline">Upgrade Tether Stack</a>
          to increase affiliate rate up to 20%.
        </p>
      </div>
    </div>
  </div>
</div>

<!-- Main Content -->
<div class="container dashboard-container mb-5">
  <!-- Top Cards Row -->
  <div class="row g-4">
    <!-- Account Info Card (Left) -->
    <div class="col-lg-8 gs-reveal-left">
      <div class="account-card p-4">
        <div class="row align-items-center">
          <div
            class="col-md-4 text-center mb-3 mb-md-0 border-end border-light">
            <div class="coin-icon-wrapper mx-auto mb-2">
              <img
                src="img/logo1.png"
                alt="logo"
                width="36"
                height="34" />
            </div>
            <span class="d-block text-muted small mb-1">Account ID</span>
            <h2 class="account-id"><?= $_SESSION['account_id']; ?></h2>
            <p class="small text-muted mb-0"><?= $_SESSION['user_email']; ?></p>
          </div>
          <div class="col-md-8 ps-md-5">
            <div class="row g-3">
              <div class="col-6">
                <span class="info-label">Tether Stack Version</span>
                <span class="info-value"><?= $data['user_plan']; ?></span>
              </div>
              <div class="col-6">
                <span class="info-label">Maximum Withdrawal</span>
                <span class="info-value">1 per day</span>
              </div>
              <div class="col-6">
                <span class="info-label">Active Plan</span>
                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">
                  <?= $data['user_plan']; ?>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Referral Card (Right) -->
    <div class="col-lg-4 gs-reveal-right">
      <div class="account-card referral-card p-4 text-center">
        <i class="bi bi-people-fill display-4 mb-3 opacity-50"></i>
        <h5 class="fw-bold">Affiliate Program</h5>
        <p class="small opacity-75 mb-4">
          Share your link and earn 10% affiliate bonus.
        </p>

        <div class="input-group">
          <input
            type="text"
            class="form-control referral-input"
            value="<?= BASEURL; ?>?ref=<?= $data['user']['account_id']; ?>"
            readonly
            id="myRefLink" />
          <button class="btn btn-light" type="button" onclick="copyRef()">
            <i class="bi bi-copy"></i>
          </button>
        </div>
      </div>
    </div>

    <div class="mt-5 mb-4 gs-fade-up">
      <div class="custom-tabs">
        <button class="tab-btn active" onclick="openTab(event, 'financesTab')">Finances</button>
        <button class="tab-btn" onclick="openTab(event, 'referralsTab')">Referrals</button>
      </div>
    </div>

    <div id="financesTab" class="table-container gs-fade-up tab-content">
      <div class="table-responsive">
        <table class="table custom-table mb-0">
          <thead>
            <tr>
              <th>Date</th>
              <th>Amount</th>
              <th>Status</th>
              <th class="text-end">Wallet / TXID</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($data['finances'] as $trx) : ?>
              <tr>
                <td><?= date('d M Y', strtotime($trx['created_at'])); ?></td>
                <td class="fw-bold text-success">- $<?= floatval($trx['amount']); ?></td>
                <td>
                  <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3">
                    <?= $trx['status']; ?>
                  </span>
                </td>
                <td class="text-end text-muted small">
                  <?= substr($trx['wallet_address'], 0, 6) . '...' . substr($trx['wallet_address'], -4); ?>
                  <br>
                  <span style="font-size: 0.7rem;"><?= $trx['trx_id']; ?></span>
                </td>
              </tr>
            <?php endforeach; ?>

            <?php if (empty($data['finances'])): ?>
              <tr>
                <td colspan="4" class="text-center py-5 text-muted">
                  <i class="bi bi-inbox fs-1 d-block mb-3 opacity-25"></i>
                  No transactions found.
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div id="referralsTab" class="table-container gs-fade-up tab-content" style="display: none;">
      <div class="table-responsive">
        <table class="table custom-table mb-0">
          <thead>
            <tr>
              <th>Join Date</th>
              <th>User Name</th>
              <th>Status</th>
              <th class="text-end">Bonus</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($data['referrals'] as $ref) : ?>
              <tr>
                <td><?= date('d M Y', strtotime($ref['created_at'])); ?></td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; font-size: 0.8rem; font-weight: bold;">
                      <?= strtoupper(substr($ref[''], 0, 1)); ?>
                    </div>
                    <?= $ref['']; ?>
                  </div>
                </td>
                <td>
                  <?php if ($ref['plan_id'] > 1): ?>
                    <span class="badge bg-success-subtle text-success border border-success-subtle">Active Investor</span>
                  <?php else: ?>
                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Free Member</span>
                  <?php endif; ?>
                </td>
                <td class="text-end text-success fw-bold">
                  <?php if ($ref['plan_id'] > 1) echo "+ 10%";
                  else echo "-"; ?>
                </td>
              </tr>
            <?php endforeach; ?>

            <?php if (empty($data['referrals'])): ?>
              <tr>
                <td colspan="4" class="text-center py-5 text-muted">
                  <i class="bi bi-people fs-1 d-block mb-3 opacity-25"></i>
                  You haven't invited anyone yet. <br>Share your link above!
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<!-- Footer -->
<footer class="bg-dark text-white py-4 text-center mt-auto">
  <div class="container">
    <p class="mb-0 text-secondary small">
      &copy; 2025 Tether Stake. Secure User Area.
    </p>
  </div>
</footer>
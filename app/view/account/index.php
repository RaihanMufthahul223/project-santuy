  <nav class="navbar navbar-expand-lg fixed-top">
      <div class="container">
        <a
          class="navbar-brand fw-bold d-flex align-items-center gap-2 text-white"
          href="index.html"
        >
          <img src="img/logo1.png" alt="Bootstrap" width="36" height="34" />
          <span class="d-none d-sm-block tracking-widest"><?= $data['judul']; ?></span>
        </a>
        <button
          class="navbar-toggler navbar-dark border-0"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav mx-auto">
            <li class="nav-item">
              <a class="nav-link active" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#plans">Affiliate Program</a>
            </li>
            <li class="nav-item"></li>
            <li class="nav-item">
              <a class="nav-link active account-link" href="#"
                ><i class="bi bi-person-circle me-1"></i> Account</a
              >
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#plans">Payouts</a>
            </li>
            <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
            <li class="nav-item">
              <a class="nav-link" href="#contact">Contact</a>
            </li>
          </ul>
          <div class="d-flex gap-2 mt-3 mt-lg-0 align-items-center">
            <span class="text-white-50 small me-2 d-none d-lg-block"
              >User ID: 1379804</span
            >
            <a
              href="index.html"
              class="btn btn-sm btn-outline-light rounded-pill px-4 py-2 fw-semibold"
              >Log Out</a
            >
          </div>
        </div>
      </div>
    </nav>

    <!-- Info Bar (Mirip referensi bagian biru atas) -->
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
                class="text-white fw-bold text-decoration-underline"
                >Upgrade Tether Stack</a
              >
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
                class="col-md-4 text-center mb-3 mb-md-0 border-end border-light"
              >
                <div class="coin-icon-wrapper mx-auto mb-2">
                  <img
                    src="img/logo1.png"
                    alt="Bootstrap"
                    width="36"
                    height="34"
                  />
                </div>
                <span class="d-block text-muted small mb-1">Account ID</span>
                <h2 class="account-id">1379804</h2>
                <p class="small text-muted mb-0">email@example.com</p>
              </div>
              <div class="col-md-8 ps-md-5">
                <div class="row g-3">
                  <div class="col-6">
                    <span class="info-label">Tether Stack Version</span>
                    <span class="info-value">1.0 (Free)</span>
                  </div>
                  <div class="col-6">
                    <span class="info-label">Maximum Withdrawal</span>
                    <span class="info-value">1 per day</span>
                  </div>
                  <div class="col-6">
                    <span class="info-label">Email Verified?</span>
                    <span
                      class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill"
                      >No</span
                    >
                  </div>
                  <div class="col-6">
                    <span class="info-label">Active Plan</span>
                    <span
                      class="badge bg-success-subtle text-success border border-success-subtle rounded-pill"
                      >Free Tier</span
                    >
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
              Share your link and earn 5% to 20% affiliate bonus.
            </p>

            <div class="input-group">
              <input
                type="text"
                class="form-control referral-input"
                value="https://tetherstack.com/ref/1379804"
                readonly
              />
              <button class="btn btn-light" type="button">
                <i class="bi bi-copy"></i>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Tabs Navigation (Mirip referensi tombol hitam/abu) -->
      <div class="mt-5 mb-4 gs-fade-up">
        <div class="custom-tabs">
          <button class="tab-btn">Upgrade</button>
          <button class="tab-btn active">Finances</button>
          <button class="tab-btn">Referrals</button>
          <button class="tab-btn">Visits</button>
        </div>
      </div>

      <!-- Table Section -->
      <div class="table-container gs-fade-up">
        <div class="table-responsive">
          <table class="table custom-table mb-0">
            <thead>
              <tr>
                <th>Date</th>
                <th>ID</th>
                <th>Amount</th>
                <th>Source</th>
                <th>Status</th>
                <th class="text-end">Action / TXID</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td colspan="6">
                  <div class="empty-state">
                    <i class="bi bi-inbox fs-1 mb-3 d-block opacity-25"></i>
                    You have not yet requested withdrawals.
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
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

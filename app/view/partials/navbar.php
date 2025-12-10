<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2 text-white" href="<?= BASEURL; ?>">
      <img src="<?= BASEURL; ?>/img/logo1.png" alt="Logo" width="36" height="34" />
      <span class="d-none d-sm-block tracking-widest">TETHER STAKE</span>
    </a>

    <button class="navbar-toggler navbar-dark border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item">
          <a class="nav-link" href="<?= BASEURL; ?>/home">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= BASEURL; ?>/home#plans">Affiliate Program</a>
        </li>

        <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 0): ?>
          <li class="nav-item">
            <a class="nav-link text-warning fw-bold" href="<?= BASEURL; ?>/account">My Account</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= BASEURL; ?>/payouts">Payouts</a>
          </li>
        <?php endif; ?>

        <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle nav-admin" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Admin Panel
            </a>
            <ul class="dropdown-menu" aria-labelledby="adminDropdown">
              <li><a class="dropdown-item" href="<?= BASEURL; ?>/admin">Deposits</a></li>
              <li><a class="dropdown-item" href="<?= BASEURL; ?>/AdminPayouts">Withdrawals</a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item" href="<?= BASEURL; ?>/admin/users">Manage Users</a></li>
            </ul>
          </li>
        <?php endif; ?>


        <li class="nav-item"><a class="nav-link" href="<?= BASEURL; ?>/home#faq">FAQ</a></li>
        <li class="nav-item">
          <a class="nav-link" href="<?= BASEURL; ?>/home#contact">Contact</a>
        </li>
      </ul>

      <div class="d-flex gap-2 mt-3 mt-lg-0">
        <?php if (isset($_SESSION['user_id'])): ?>
          <a href="<?= BASEURL; ?>/auth/logout" class="btn btn-sm btn-outline-light rounded-pill px-4 py-2 fw-semibold">Logout</a>
        <?php else: ?>
          <button type="button" class="btn btn-sm btn-light text-success rounded-pill px-4 py-2 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#loginModal">
            Log In
          </button>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
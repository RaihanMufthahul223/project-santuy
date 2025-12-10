 <!-- Navbar -->
 <?php $this->partial('navbar'); ?>

 <!-- flasher -->
 <div class="container position-absolute start-50 translate-middle-x" style="z-index: 9999; top: 100px;">
   <div class="row">
     <div class="col-md-6 mx-auto">
       <?php Flasher::flash(); ?>
     </div>
   </div>
 </div>

 <!-- Hero section -->
 <?php $this->partial('navbar'); ?>
 <div class="container position-absolute start-50 translate-middle-x" style="z-index: 9999; top: 100px;">
   <div class="row">
     <div class="col-md-6 mx-auto">
       <?php Flasher::flash(); ?>
     </div>
   </div>
 </div>

 <header class="hero-section text-white">
   <i class="bi bi-currency-dollar hero-shape shape-1"></i>
   <i class="bi bi-wallet2 hero-shape shape-2"></i>
   <i class="bi bi-graph-up-arrow hero-shape shape-3"></i>
   <i class="bi bi-safe2-fill hero-shape shape-4"></i>

   <div class="container hero-content">
     <div class="row align-items-center">

       <div class="col-lg-6 text-center text-lg-start">
         <div class="hero-element">
           <span class="badge hero-badge mb-4 px-4 py-2 rounded-pill fw-bold text-uppercase tracking-wider">
             <i class="bi bi-check-circle-fill me-2"></i> #1 USDT Stacking Platform
           </span>
         </div>
         <div class="hero-element">
           <h1 class="display-3 fw-bold mb-4 hero-title">
             Secure Your Future with <br />
             <span class="text-gradient">TETHER STAKE</span>
           </h1>
         </div>
         <div class="hero-element">
           <p class="lead mb-5 opacity-75 fs-5">
             Experience the stability of Tether (USDT). Earn guaranteed daily
             returns through our advanced automated crypto stacking infrastructure.
           </p>
         </div>

         <div class="d-flex gap-3 justify-content-center justify-content-lg-start flex-wrap mb-5 hero-element">
           <?php if (!isset($_SESSION['user_id'])): ?>
             <button class="btn btn-glow btn-light text-light btn-lg rounded-pill px-5 py-3 fw-bold" data-bs-toggle="modal" data-bs-target="#loginModal">
               Log In <i class="bi bi-arrow-right ms-2"></i>
             </button>
           <?php else: ?>
             <a href="<?= BASEURL; ?>/account" class="btn btn-glow btn-light text-light btn-lg rounded-pill px-5 py-3 fw-bold">
               Account <i class="bi bi-speedometer2 ms-2"></i>
             </a>
           <?php endif; ?>

           <a href="#plans" class="btn btn-outline-light btn-lg rounded-pill px-5 py-3 fw-bold">
             Plans
           </a>
         </div>

         <div class="hero-element">
           <div class="trust-badges d-flex justify-content-center justify-content-lg-start gap-4 align-items-center mt-4">
             <span class="text-white-50 small text-uppercase fw-bold letter-spacing-1">Verified By:</span>
             <div class="d-flex gap-3 opacity-75">
               <i class="bi bi-shield-lock fs-4" title="Secure"></i>
               <i class="bi bi-bank fs-4" title="Instant Payouts"></i>
               <i class="bi bi-globe fs-4" title="Global Access"></i>
             </div>
           </div>
         </div>
       </div>

       <div class="col-lg-5 offset-lg-1 hero-element">

         <?php if (isset($_SESSION['user_id'])): ?>
           <div class="card hero-login-card p-4 p-md-4">
             <div class="card-body text-center">
               <div class="mb-4">
                 <img src="<?= BASEURL; ?>/img/logo1.png" width="60" class="mb-3 animate-pulse">
                 <h3 class="fw-bold text-white">Welcome Back!</h3>
                 <p class="text-white-50"><?= $_SESSION['username']; ?></p>
               </div>

               <div class="bg-white bg-opacity-10 rounded-3 p-3 mb-4 border border-white border-opacity-10">
                 <h1 class="fw-bold mb-0 text-light">
                   <span class="fw-bold text-light">
                     <?= isset($data['user_balance']) ? number_format($data['user_balance'], 4) : '0.0000'; ?> USDT
                   </span>
                 </h1>


                 <small class="text-white-50">
                   Rate: <span id="earningRate"><?= Sanitizer::escape($data['active_plan']['earning_rate']); ?></span> USDT / day
                 </small>
                 <span class="badge bg-success bg-opacity-75 rounded-pill px-3"> <?= Sanitizer::escape($data['active_plan']['name']); ?></span>
               </div>

               <?php if ($data['pending_deposit']): ?>
                 <span class="badge bg-warning text-dark border border-warning px-2 py-2 mb-4 rounded-pill animate-pulse">
                   <i class="bi bi-hourglass-split small me-1"></i>
                   Verifying $<?= floatval(Sanitizer::escape($data['pending_deposit']['amount'])); ?>
                 </span>
               <?php endif; ?>

               <?php if ($data['pending_deposit']): ?>
                 <div class="alert alert-warning small d-flex align-items-center mb-3 border-0 shadow-sm justify-content-center" role="alert">

                   <div>
                     <i class="bi bi-info-circle-fill fs-5 me-2"></i>
                     <strong>Deposit Pending!</strong><br>
                     Wait for admin approval to upgrade plan.
                   </div>
                 </div>
               <?php endif; ?>

               <div class="d-grid gap-2">
                 <a href="<?= BASEURL; ?>/account" class="btn btn-primary py-3 rounded-pill fw-bold shadow-lg" style="background: var(--primary-color); border: none">
                   <i class="bi bi-wallet2 me-2"></i> Go to Account
                 </a>
                 <a href="<?= BASEURL; ?>/auth/logout" class="btn btn-outline-light py-2 rounded-pill fw-bold">
                   Sign Out
                 </a>
               </div>
             </div>
           </div>

         <?php else: ?>
           <div class="card hero-login-card p-4 p-md-4">
             <div class="card-body">
               <h3 class="fw-bold mb-1 text-light">Create Account</h3>
               <p class="text-white-50 mb-4">Join Tether Stake and start earning today</p>

               <form action="<?= BASEURL; ?>/auth/processingRegist" method="POST">
                 <?php if (!empty($data['ref_code'])): ?>
                   <div class="mb-3">
                     <label class="form-label small text-uppercase fw-bold text-warning">Referral Code Applied</label>
                     <div class="input-group">
                       <span class="input-group-text border-0 bg-warning text-dark"><i class="bi bi-gift-fill"></i></span>
                       <input type="text" name="ref_code" class="form-control hero-form-control text-warning fw-bold"
                         value="<?= Sanitizer::escape($data['ref_code']); ?>" readonly
                         style="background: rgba(255,193,7,0.1); border-color: #ffc107;">
                     </div>
                   </div>
                 <?php else: ?>
                   <input type="hidden" name="ref_code" value="">
                 <?php endif; ?>
                 <div class="mb-3">
                   <label class="form-label small text-uppercase fw-bold text-white-50">Username</label>
                   <div class="input-group">
                     <span class="input-group-text border-0" style="background: rgba(255, 255, 255, 0.1); color: white;"><i class="bi bi-person"></i></span>
                     <input type="text" name="username" class="form-control hero-form-control" placeholder="Username" required />
                   </div>
                 </div>
                 <div class="mb-3">
                   <label class="form-label small text-uppercase fw-bold text-white-50">Email Address</label>
                   <div class="input-group">
                     <span class="input-group-text border-0" style="background: rgba(255, 255, 255, 0.1); color: white;"><i class="bi bi-envelope"></i></span>
                     <input type="email" name="email" class="form-control hero-form-control" placeholder="name@example.com" required />
                   </div>
                 </div>
                 <div class="mb-4">
                   <label class="form-label small text-uppercase fw-bold text-white-50">Password</label>
                   <div class="input-group">
                     <span class="input-group-text border-0" style="background: rgba(255, 255, 255, 0.1); color: white;"><i class="bi bi-key"></i></span>
                     <input type="password" name="password" class="form-control hero-form-control" placeholder="Create password" required minlength="6"/>
                   </div>
                 </div>
                 <div class="mb-4">
                   <label class="form-label small text-uppercase fw-bold text-white-50">Referral Code</label>
                   <div class="input-group">
                     <span class="input-group-text border-0" style="background: rgba(255, 255, 255, 0.1); color: white;"><i class="bi bi-link"></i></span>
                     <input type="text" name="ref_code" class="form-control hero-form-control" value="<?= isset($data['ref_code']) ? $data['ref_code'] : ''; ?>" placeholder="Enter Uplink ID" id="myRefLink" />
                   </div>
                 </div>

                 <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-lg" style="background: var(--primary-color); border: none">
                   Create Free Account
                 </button>
               </form>

               <div class="text-center mt-4">
                 <p class="text-white-50 small mb-0">
                   Already have an account?
                   <a href="#" class="text-white fw-bold text-decoration-none" data-bs-toggle="modal" data-bs-target="#loginModal">Log In</a>
                 </p>
               </div>
             </div>
           </div>
         <?php endif; ?>

       </div>
     </div>
   </div>
 </header>

 <?php if (isset($_SESSION['user_id'])): ?>

   <div class="container position-relative z-2" style="margin-top: 3rem;">
     <div class="card border-0 shadow-lg rounded-pill overflow-hidden bg-white">
       <div class="card-body p-1 p-md-2">
         <form id="withdrawForm" action="<?= BASEURL; ?>/payouts/process" method="POST">
           <input type="hidden" id="realDatabaseBalance" name="withdraw_amount" value="<?= $data['user_balance']; ?>">
           <div class="row align-items-center g-0">

             <div class="col-md-4 border-end">
               <div class="d-flex align-items-center justify-content-center justify-content-md-start px-4 py-2">
                 <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                   <i class="bi bi-wallet2 text-success fs-5"></i>
                 </div>
                 <div>
                   <span class="text-muted small text-uppercase fw-bold d-block" style="font-size: 0.7rem;">Available Balance</span>
                   <span class="fw-bold text-dark">Balance USDT</span>
                 </div>
               </div>
             </div>

             <div class="col-md-8">
               <div class="p-2">
                 <div class="input-group">
                   <span class="input-group-text bg-transparent border-0 ps-3">
                     <i class="bi bi-qr-code-scan text-muted"></i>
                   </span>
                   <input
                     type="text"
                     name="wallet_address"
                     class="form-control border-0 shadow-none"
                     placeholder="Addres USDT BEP20"
                     aria-label="Address USDT">
                   <button class="btn btn-success rounded-pill px-4 fw-bold m-1" type="submit">
                     Send <i class="bi bi-send-fill ms-2"></i>
                   </button>
                 </div>
               </div>
             </div>

           </div>
         </form>
       </div>
     </div>
   </div>

 <?php endif; ?>

 <section
   class="py-5 position-relative overflow-hidden"
   style="background-color: #fff">
   <div class="container">
     <div class="row align-items-center">
       <!-- Left Column: Image -->
       <div class="col-lg-6 gs-reveal-right">
         <div class="status-img-container position-relative ps-lg-5">
           <img
             src="<?= BASEURL; ?>/img/t.jpg"
             alt="Tether Stake Dashboard"
             class="img-fluid rounded-4 shadow-lg status-img-main"
             style="width: 100%; height: auto" />
         </div>
       </div>

       <!-- Right Column: Card -->
       <div class="col-lg-6 mb-5 mb-lg-0 gs-reveal-left">
         <div class="current-status-wrapper h-100">

           <?php if (isset($_SESSION['user_id'])): ?>
             <div class="d-flex align-items-center justify-content-between mb-4">
               <div>
                 <h5 class="fw-bold mb-1 text-dark">Your Stacking Status</h5>
                 <p class="text-muted small mb-0">Active Plan Overview</p>
               </div>
               <span class="badge bg-light text-success border border-success px-3 py-2 rounded-pill">
                 <i class="bi bi-circle-fill small me-1 animate-pulse"></i>
                 Live
               </span>
             </div>

             <div class="d-flex align-items-center gap-3 mb-4 p-3 rounded-3" style="background: #f8f9fa">
               <div class="rounded-circle bg-white p-2 shadow-sm">
                 <i class="bi bi-box-seam text-success fs-4"></i>
               </div>
               <div>
                 <span class="d-block text-muted small">Current Plan</span>

                 <span class="fs-5 fw-bold text-dark">
                   <?= Sanitizer::escape($data['active_plan']['name']); ?>
                 </span>

               </div>
             </div>

             <div class="current-status-box">
               <div class="row position-relative z-2">
                 <div class="col-6 border-end border-white border-opacity-25">
                   <span class="opacity-75 small text-uppercase d-block mb-1">Earning Rate</span>
                   <h3 class="fw-bold mb-0">$<?= floatval(Sanitizer::escape($data['active_plan']['earning_rate'])); ?>
                     <span class="fs-6 fw-normal">/day</span>

                   </h3>
                   <small class="opacity-50">USDT</small>
                 </div>
                 <div class="col-6 ps-4">
                   <span class="opacity-75 small text-uppercase d-block mb-1">Profit/Day</span>
                   <h3 class="fw-bold mb-0"> $<?= floatval(Sanitizer::escape($data['active_plan']['earning_rate'])); ?>

                   </h3>
                   <small class="opacity-50">USDT</small>
                 </div>
               </div>
             </div>

             <p class="text-muted small mt-3 mb-0">
               <i class="bi bi-info-circle me-1"></i> Upgrade plan to increase your daily stacking limit.
             </p>

           <?php else: ?>

             <div class="d-flex align-items-center justify-content-between mb-4">
               <div>
                 <h5 class="fw-bold mb-1 text-dark">Potential Earnings</h5>
                 <p class="text-muted small mb-0">Estimated Daily Return</p>
               </div>
               <span class="badge bg-light text-primary border border-primary px-3 py-2 rounded-pill">
                 <i class="bi bi-graph-up-arrow small me-1"></i> High Yield
               </span>
             </div>

             <div class="current-status-box py-4 mb-4" style="background: linear-gradient(135deg, #345d9d 0%, #2c4f8a 100%);">
               <div class="row position-relative z-2 text-center">
                 <div class="col-12">
                   <span class="opacity-75 small text-uppercase d-block mb-2 letter-spacing-1">Earning Rate Per Day</span>
                   <h1 class="display-4 fw-bold mb-0 text-white">
                     0.5% - 3.0%
                   </h1>
                   <span class="badge bg-white bg-opacity-25 text-white border border-white border-opacity-25 rounded-pill mt-3 px-3">
                     <i class="bi bi-lightning-fill text-warning me-1"></i> Guaranteed Profit
                   </span>
                 </div>
               </div>
             </div>

             <div class="row g-2 mb-4">
               <div class="col-6">
                 <div class="d-flex align-items-center gap-2 p-2 rounded bg-light">
                   <i class="bi bi-check-circle-fill text-success"></i>
                   <span class="small fw-bold text-muted">Daily Payouts</span>
                 </div>
               </div>
               <div class="col-6">
                 <div class="d-flex align-items-center gap-2 p-2 rounded bg-light">
                   <i class="bi bi-check-circle-fill text-success"></i>
                   <span class="small fw-bold text-muted">No Hardware</span>
                 </div>
               </div>
             </div>

             <div class="text-center">
               <button class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-lg animate-pulse" data-bs-toggle="modal" data-bs-target="#loginModal" style="background: var(--primary-color); border: none;">
                 Start Earning Now <i class="bi bi-arrow-right ms-2"></i>
               </button>
               <p class="text-muted small mt-3 mb-0">Join 85,000+ active stackers today.</p>
             </div>

           <?php endif; ?>
         </div>
       </div>
     </div>
   </div>
 </section>

 <!-- Untuk bagian pricing -->
 <section id="plans" class="pricing-section">
   <div class="container">
     <div class="text-center mb-5 gs-fade-up">
       <h6 class="text-success fw-bold text-uppercase">
         Investment Portfolios
       </h6>
       <h2 class="display-5 fw-bold text-dark">Choose Your Stack</h2>
       <p class="text-muted w-75 mx-auto">
         Flexible USDT stacking plans. Stable returns, no hardware required.
       </p>
     </div>

     <div class="row g-4 justify-content-center">
       <!-- Plan 1 ($10) -->
       <div class="col-lg-3 col-md-6">
         <div class="pricing-card">
           <div class="pricing-header">
             <span class="pricing-version">STARTER</span>
             <div class="pricing-price">$10</div>
             <small class="opacity-75">Contract: 30 Days</small>
           </div>
           <div class="pricing-features">
             <ul>
               <li>
                 <span class="text-muted">Daily Return</span>
                 <span class="value">$0.05</span>
               </li>
               <li>
                 <span class="text-muted">Profit Rate</span>
                 <span class="value">0.5% / Day</span>
               </li>
             </ul>
           </div>
           <div class="p-4 pt-0 mt-3">
             <button class="btn btn-plan rounded-pill w-100 py-2"
               data-bs-toggle="modal"
               <?php if (isset($_SESSION['user_id'])): ?> data-bs-target="#depositModal" <?php else: ?> data-bs-target="#loginModal" <?php endif; ?>
               data-id="2"
               data-price="10"
               data-name="STARTER">
               Select Plan
             </button>
           </div>
         </div>
       </div>

       <!-- Plan 2 ($100) -->
       <div class="col-lg-3 col-md-6">
         <div class="pricing-card popular">
           <div class="popular-badge">
             <i class="bi bi-star-fill me-1"></i> POPULAR
           </div>
           <div class="pricing-header">
             <span class="pricing-version">PRO STACK</span>
             <div class="pricing-price">$100</div>
             <small class="opacity-75">Contract: 30 Days</small>
           </div>
           <div class="pricing-features">
             <ul>
               <li>
                 <span class="text-muted">Daily Return</span>
                 <span class="value">$1.00</span>
               </li>
               <li>
                 <span class="text-muted">Profit Rate</span>
                 <span class="value">1% / Day</span>
               </li>
             </ul>
           </div>
           <div class="p-4 pt-0 mt-3">
             <button class="btn btn-primary bg-success border-success rounded-pill w-100 py-2 shadow"
               data-bs-toggle="modal"
               <?php if (isset($_SESSION['user_id'])): ?> data-bs-target="#depositModal" <?php else: ?> data-bs-target="#loginModal" <?php endif; ?>
               data-id="3"
               data-price="100"
               data-name="PRO STACK">
               Select Plan
             </button>
           </div>
         </div>
       </div>

       <!-- Plan 3 ($1,000) -->
       <div class="col-lg-3 col-md-6">
         <div class="pricing-card">
           <div class="pricing-header">
             <span class="pricing-version">ELITE</span>
             <div class="pricing-price">$1,000</div>
             <small class="opacity-75">Contract: 30 Days</small>
           </div>
           <div class="pricing-features">
             <ul>
               <li>
                 <span class="text-muted">Daily Return</span>
                 <span class="value">$20.00</span>
               </li>
               <li>
                 <span class="text-muted">Profit Rate</span>
                 <span class="value">2% / Day</span>
               </li>
             </ul>
           </div>
           <div class="p-4 pt-0 mt-3">
             <button
               class="btn btn-plan rounded-pill w-100 py-2"
               data-bs-toggle="modal"
               <?php if (isset($_SESSION['user_id'])): ?> data-bs-target="#depositModal" <?php else: ?> data-bs-target="#loginModal" <?php endif; ?>
               data-id="4"
               data-price="1000">
               Select Plan
             </button>
           </div>
         </div>
       </div>

       <!-- Plan 4 ($3,000) -->
       <div class="col-lg-3 col-md-6">
         <div class="pricing-card">
           <div class="pricing-header">
             <span class="pricing-version">WHALE</span>
             <div class="pricing-price">$3,000</div>
             <small class="opacity-75">Contract: 30 Days</small>
           </div>
           <div class="pricing-features">
             <ul>
               <li>
                 <span class="text-muted">Daily Return</span>
                 <span class="value">$90.00</span>
               </li>
               <li>
                 <span class="text-muted">Profit Rate</span>
                 <span class="value">3% / Day</span>
               </li>
             </ul>
           </div>
           <div class="p-4 pt-0 mt-3">
             <button
               class="btn btn-plan rounded-pill w-100 py-2"
               data-bs-toggle="modal"
               <?php if (isset($_SESSION['user_id'])): ?> data-bs-target="#depositModal" <?php else: ?> data-bs-target="#loginModal" <?php endif; ?>
               data-id="5"
               data-price="3000">
               Select Plan
             </button>
           </div>
         </div>
       </div>
     </div>
   </div>
 </section>

 <!-- Bagian untuk FAQ -->
 <section id="faq" class="faq-section">
   <div class="container">
     <div class="text-center mb-5 gs-fade-up">
       <h6 class="text-success fw-bold text-uppercase">Have Questions?</h6>
       <h2 class="display-5 fw-bold">Frequently Asked Questions</h2>
       <p class="text-muted w-75 mx-auto">
         Everything you need to know about Tether Stack services.
       </p>
     </div>

     <div class="row justify-content-center">
       <div class="col-lg-8">
         <div class="accordion" id="faqAccordion">
           <div class="accordion-item gs-faq-item">
             <h2 class="accordion-header" id="headingOne">
               <button
                 class="accordion-button"
                 type="button"
                 data-bs-toggle="collapse"
                 data-bs-target="#collapseOne"
                 aria-expanded="true"
                 aria-controls="collapseOne">
                 What is Tether Stake
               </button>
             </h2>
             <div
               id="collapseOne"
               class="accordion-collapse collapse show"
               aria-labelledby="headingOne"
               data-bs-parent="#faqAccordion">
               <div class="accordion-body">
                 Tether Stake premier cloud stacking platform. We use
                 investor funds to provide liquidity in high-yield DeFi
                 protocols, sharing the daily profits with you in USDT
                 (BEP20).
               </div>
             </div>
           </div>

           <div class="accordion-item gs-faq-item">
             <h2 class="accordion-header" id="headingTwo">
               <button
                 class="accordion-button collapsed"
                 type="button"
                 data-bs-toggle="collapse"
                 data-bs-target="#collapseTwo"
                 aria-expanded="false"
                 aria-controls="collapseTwo">
                 How do I deposit funds?
               </button>
             </h2>
             <div
               id="collapseTwo"
               class="accordion-collapse collapse"
               aria-labelledby="headingTwo"
               data-bs-parent="#faqAccordion">
               <div class="accordion-body">
                 We accept Tether (USDT) on the BEP20 network. Simply choose
                 a plan, and send the exact amount to the generated deposit
                 address. Your plan activates automatically after 1 network
                 confirmation.
               </div>
             </div>
           </div>

           <div class="accordion-item gs-faq-item">
             <h2 class="accordion-header" id="headingThree">
               <button
                 class="accordion-button collapsed"
                 type="button"
                 data-bs-toggle="collapse"
                 data-bs-target="#collapseThree"
                 aria-expanded="false"
                 aria-controls="collapseThree">
                 When can I withdraw?
               </button>
             </h2>
             <div
               id="collapseThree"
               class="accordion-collapse collapse"
               aria-labelledby="headingThree"
               data-bs-parent="#faqAccordion">
               <div class="accordion-body">
                 Profits are credited to your dashboard daily. The minimum
                 withdrawal is just $5 USDT. Withdrawals are processed
                 instantly by our automated system.
               </div>
             </div>
           </div>

           <div class="accordion-item gs-faq-item">
             <h2 class="accordion-header" id="headingFour">
               <button
                 class="accordion-button collapsed"
                 type="button"
                 data-bs-toggle="collapse"
                 data-bs-target="#collapseFour"
                 aria-expanded="false"
                 aria-controls="collapseFour">
                 Is my capital safe?
               </button>
             </h2>
             <div
               id="collapseFour"
               class="accordion-collapse collapse"
               aria-labelledby="headingFour"
               data-bs-parent="#faqAccordion">
               <div class="accordion-body">
                 Yes. We utilize stablecoins (USDT) to avoid market
                 volatility associated with other cryptocurrencies like
                 Bitcoin. Your principal is secured in cold storage wallets.
               </div>
             </div>
           </div>
         </div>
       </div>
     </div>
   </div>
 </section>

 <!-- Contact Section -->
 <section id="contact" class="contact-section">
   <div class="container">
     <div class="row g-5">
       <div class="col-lg-7 gs-reveal-left">
         <div class="contact-card h-100">
           <h3 class="fw-bold mb-4">Contact Support</h3>
           <form id="contactForm">
             <div class="row g-3">
               <div class="col-md-6">
                 <label for="name" class="form-label">Full Name</label>
                 <input type="text" class="form-control" id="name" placeholder="Your Name" required />
               </div>
               <div class="col-md-6">
                 <label for="email" class="form-label">Email Address</label>
                 <input type="email" class="form-control" id="email" placeholder="name@example.com" required />
               </div>
               <div class="col-12">
                 <label for="subject" class="form-label">Subject</label>
                 <input type="text" class="form-control" id="subject" placeholder="Deposit Issue / General Inquiry" required />
               </div>
               <div class="col-12">
                 <label for="message" class="form-label">Message</label>
                 <textarea class="form-control" id="message" rows="5" placeholder="How can we assist you?" required></textarea>
               </div>
               <div class="col-12">
                 <button type="submit" id="btnContactSubmit" class="btn btn-dark btn-lg rounded-pill px-5 w-100">
                   Send Message <i class="bi bi-send ms-2"></i>
                 </button>
               </div>
             </div>
           </form>
         </div>
       </div>

       <div class="col-lg-5 gs-reveal-right">
         <div class="ps-lg-4">
           <h6 class="text-success fw-bold text-uppercase mb-3">
             24/7 Assistance
           </h6>
           <h2 class="fw-bold mb-4">We are here to help</h2>
           <p class="text-muted mb-5">
             Our dedicated team is ready to answer your questions regarding
             USDT stacking, withdrawals, or account management.
           </p>

           <div class="contact-info-item">
             <div class="contact-icon">
               <i class="bi bi-envelope-fill"></i>
             </div>
             <div>
               <h5 class="fw-bold mb-1">Email</h5>
               <p class="text-muted mb-0">barbarstake.office@gmail.com</p>
             </div>
           </div>

           <div class="contact-info-item">
             <div class="contact-icon">
               <i class="bi bi-geo-alt-fill"></i>
             </div>
             <div>
               <h5 class="fw-bold mb-1">Headquarters</h5>
               <p class="text-muted mb-0">Financial District, Singapore</p>
             </div>
           </div>

           <div class="contact-info-item">
             <div class="contact-icon">
               <i class="bi bi-telegram"></i>
             </div>
             <div>
               <h5 class="fw-bold mb-1">Community</h5>
               <p class="text-muted mb-0">Join our official channel</p>
               <a href="#" class="text-decoration-none fw-bold text-success">t.me/tetherstake &rarr;</a>
             </div>
           </div>
         </div>
       </div>
     </div>
   </div>
 </section>

 <!-- Section close -->

 <!-- Footer -->
 <footer class="bg-dark text-white py-5 text-center">
   <div class="container">
     <div class="row justify-content-center mb-4">
       <div class="col-md-6">
         <h4 class="fw-bold mb-3">
           <img src="img/logo1.png" alt="Bootstrap" width="36" height="34" />
           TETHER STAKE
         </h4>
         <p class="text-secondary">
           The world's leading USDT stacking platform. Secure, transparent,
           and profitable.
         </p>
         <div class="d-flex gap-3 justify-content-center mt-4">
           <a href="#" class="text-white fs-4 opacity-75 hover-opacity-100"><i class="bi bi-twitter-x"></i></a>
           <a href="#" class="text-white fs-4 opacity-75 hover-opacity-100"><i class="bi bi-telegram"></i></a>
           <a href="#" class="text-white fs-4 opacity-75 hover-opacity-100"><i class="bi bi-discord"></i></a>
         </div>
       </div>
     </div>
     <hr class="border-secondary" />
     <p class="mb-0 text-secondary small">
       &copy; 2025 Tether Stake. All rights reserved.
     </p>
   </div>
 </footer>
 <!-- Footer close -->

 <!-- Payment Modal -->
 <div class="modal fade" id="depositModal" tabindex="-1" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered">
     <div class="modal-content border-0 shadow-lg rounded-4">

       <div class="modal-header border-0 bg-light rounded-top-4">
         <h5 class="modal-title fw-bold text-dark">Complete Deposit</h5>
         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
       </div>

       <form id="depositForm" action="" method="POST">

         <div class="modal-body text-center p-4">
           <p class="text-muted mb-2">
             Please transfer exactly
             <span id="modalAmountDisplay" class="fw-bold text-success display-6 d-block my-2">$0</span>
             USDT.BEP20
           </p>

           <div class="bg-white p-3 rounded-3 d-inline-block shadow-sm mb-3 border">
             <img src="<?= BASEURL; ?>/img/qr.png" alt="QR Code" class="img-fluid" width="180" />
           </div>

           <div class="input-group mb-3">
             <input type="text" class="form-control text-center small" value="0x5552c143095af51dd7ce2064f303e305feaa13a4" readonly id="adminWallet">
             <button class="btn btn-outline-secondary" type="button" onclick="copyWallet()">
               <i class="bi bi-files"></i>
             </button>
           </div>

           <div class="text-start bg-light p-3 rounded-3 mt-3 border">
             <h6 class="fw-bold text-dark mb-3">Payment Verification</h6>

             <div class="mb-3">
               <label class="form-label small fw-bold text-muted">Sender Wallet Address</label>
               <input type="text" name="wallet_sender" class="form-control form-control-sm" placeholder="Ex: 0x123..." required>
             </div>
             <div class="mb-0">
               <label class="form-label small fw-bold text-muted">Transaction Hash (TXID)</label>
               <input type="text" name="trx_hash" class="form-control form-control-sm" placeholder="Paste TXID here..." required>
             </div>
           </div>
         </div>

         <div class="modal-footer border-0 justify-content-center pb-4 pt-0">
           <button type="submit" class="btn btn-primary rounded-pill px-5 w-100 py-2 fw-bold shadow">
             I Have Paid & Confirm
           </button>
         </div>

       </form>
     </div>
   </div>
 </div>

 <!-- Login Modal -->
 <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered">
     <div
       class="modal-content border-0 shadow-lg rounded-4"
       style="
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
          ">
       <div class="modal-header border-0 rounded-top-4 pb-0">
         <h5 class="modal-title fw-bold text-dark ps-2 pt-2">Log In</h5>
         <button
           type="button"
           class="btn-close"
           data-bs-dismiss="modal"
           aria-label="Close"></button>
       </div>
       <div class="modal-body p-4">
         <form action="<?= BASEURL ?>/auth/login" method="POST">
           <div class="mb-3">
             <label
               for="loginEmail"
               class="form-label small text-uppercase fw-bold text-muted">Email Address</label>
             <div class="input-group">
               <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
               <input
                 type="email"
                 class="form-control border-start-0 bg-light"
                 id="loginEmail"
                 placeholder="name@example.com" name="email" required />
             </div>
           </div>
           <div class="mb-3">
             <label
               for="loginPassword"
               class="form-label small text-uppercase fw-bold text-muted">Password</label>
             <div class="input-group">
               <span class="input-group-text bg-light border-end-0"><i class="bi bi-key text-muted"></i></span>
               <input
                 type="password"
                 class="form-control border-start-0 bg-light"
                 id="loginPassword"
                 placeholder="Enter password" name="password" required minlength="6"/>
             </div>
           </div>
           <div class="mb-3">
             <a href="<?= BASEURL; ?>/auth/forgot" class="text-decoration-none small fw-bold text-success">Forgot Password?</a>
           </div>
           <button
             type="submit"
             class="btn btn-primary w-100 py-2 rounded-pill fw-bold shadow-sm"
             style="background: var(--primary-color); border: none">
             Log In
           </button>
         </form>
       </div>
     </div>
   </div>
 </div>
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

                <!-- Stats Cards -->
                <div class="row g-4 mb-4 gs-fade-up">
                    <div class="col-md-4">
                        <div class="bg-white p-3 rounded-4 shadow-sm border border-light d-flex align-items-center">
                            <div class="bg-success bg-opacity-10 p-3 rounded-3 me-3">
                                <i class="bi bi-cash-stack text-success fs-4"></i>
                            </div>
                            <div>
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Total Paid Out</small>
                                <h5 class="fw-bold mb-0 text-dark">$12,450,200</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="bg-white p-3 rounded-4 shadow-sm border border-light d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3" style="background-color: rgba(0, 147, 147, 0.1)!important;">
                                <i class="bi bi-people-fill text-primary fs-4" style="color: var(--primary-color)!important;"></i>
                            </div>
                            <div>
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Active Stackers</small>
                                <h5 class="fw-bold mb-0 text-dark">85,240</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="bg-white p-3 rounded-4 shadow-sm border border-light d-flex align-items-center">
                            <div class="bg-warning bg-opacity-10 p-3 rounded-3 me-3">
                                <i class="bi bi-clock-history text-warning fs-4"></i>
                            </div>
                            <div>
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Last Payout</small>
                                <h5 class="fw-bold mb-0 text-dark">1 min ago</h5>
                            </div>
                        </div>
                    </div>
                </div>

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
                                <!-- Updated Columns as requested -->
                                <tr>
                                    <th>Date</th>
                                    <th>USDT Balance</th>
                                    <th>Address</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Row 1 -->
                                <tr>
                                    <td data-label="Date">2025-11-26 14:32</td>
                                    <td data-label="USDT Balance" class="amount-text">+ 150.00 USDT</td>
                                    <td data-label="Address">TPz...jK9 <i class="bi bi-check-circle-fill text-success ms-1 small" title="Verified"></i></td>
                                    <td data-label="Status"><span class="status-badge-paid"><i class="bi bi-check2"></i> Paid</span></td>
                                </tr>
                                <!-- Row 2 -->
                                <tr>
                                    <td data-label="Date">2025-11-26 14:30</td>
                                    <td data-label="USDT Balance" class="amount-text">+ 50.00 USDT</td>
                                    <td data-label="Address">TQx...m4L <i class="bi bi-check-circle-fill text-success ms-1 small" title="Verified"></i></td>
                                    <td data-label="Status"><span class="status-badge-paid"><i class="bi bi-check2"></i> Paid</span></td>
                                </tr>
                                <!-- Row 3 -->
                                <tr>
                                    <td data-label="Date">2025-11-26 14:28</td>
                                    <td data-label="USDT Balance" class="amount-text">+ 1,200.00 USDT</td>
                                    <td data-label="Address">TWy...p8N <i class="bi bi-check-circle-fill text-success ms-1 small" title="Verified"></i></td>
                                    <td data-label="Status"><span class="status-badge-paid"><i class="bi bi-check2"></i> Paid</span></td>
                                </tr>
                                <!-- Row 4 -->
                                <tr>
                                    <td data-label="Date">2025-11-26 14:25</td>
                                    <td data-label="USDT Balance" class="amount-text">+ 10.00 USDT</td>
                                    <td data-label="Address">TRs...v2X <i class="bi bi-check-circle-fill text-success ms-1 small" title="Verified"></i></td>
                                    <td data-label="Status"><span class="status-badge-paid"><i class="bi bi-check2"></i> Paid</span></td>
                                </tr>
                                <!-- Row 5 -->
                                <tr>
                                    <td data-label="Date">2025-11-26 14:20</td>
                                    <td data-label="USDT Balance" class="amount-text">+ 350.00 USDT</td>
                                    <td data-label="Address">TMn...k6H <i class="bi bi-check-circle-fill text-success ms-1 small" title="Verified"></i></td>
                                    <td data-label="Status"><span class="status-badge-paid"><i class="bi bi-check2"></i> Paid</span></td>
                                </tr>
                                <!-- Row 6 -->
                                <tr>
                                    <td data-label="Date">2025-11-26 14:15</td>
                                    <td data-label="USDT Balance" class="amount-text">+ 90.00 USDT</td>
                                    <td data-label="Address">TLk...j9P <i class="bi bi-check-circle-fill text-success ms-1 small" title="Verified"></i></td>
                                    <td data-label="Status"><span class="status-badge-paid"><i class="bi bi-check2"></i> Paid</span></td>
                                </tr>
                                <!-- Row 7 -->
                                <tr>
                                    <td data-label="Date">2025-11-26 14:10</td>
                                    <td data-label="USDT Balance" class="amount-text">+ 25.50 USDT</td>
                                    <td data-label="Address">TXz...m3Q <i class="bi bi-check-circle-fill text-success ms-1 small" title="Verified"></i></td>
                                    <td data-label="Status"><span class="status-badge-paid"><i class="bi bi-check2"></i> Paid</span></td>
                                </tr>
                                <!-- Row 8 -->
                                <tr>
                                    <td data-label="Date">2025-11-26 14:05</td>
                                    <td data-label="USDT Balance" class="amount-text">+ 500.00 USDT</td>
                                    <td data-label="Address">TYu...n5R <i class="bi bi-check-circle-fill text-success ms-1 small" title="Verified"></i></td>
                                    <td data-label="Status"><span class="status-badge-paid"><i class="bi bi-check2"></i> Paid</span></td>
                                </tr>
                                <!-- Row 9 -->
                                <tr>
                                    <td data-label="Date">2025-11-26 14:00</td>
                                    <td data-label="USDT Balance" class="amount-text">+ 12.00 USDT</td>
                                    <td data-label="Address">TVw...o7S <i class="bi bi-check-circle-fill text-success ms-1 small" title="Verified"></i></td>
                                    <td data-label="Status"><span class="status-badge-paid"><i class="bi bi-check2"></i> Paid</span></td>
                                </tr>
                                <!-- Row 10 -->
                                <tr>
                                    <td data-label="Date">2025-11-26 13:55</td>
                                    <td data-label="USDT Balance" class="amount-text">+ 10.00 USDT</td>
                                    <td data-label="Address">TPq...r9T <i class="bi bi-check-circle-fill text-success ms-1 small" title="Verified"></i></td>
                                    <td data-label="Status"><span class="status-badge-paid"><i class="bi bi-check2"></i> Paid</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button class="btn btn-outline-secondary rounded-pill px-4">Load More <i class="bi bi-arrow-down-short"></i></button>
                </div>

            </div>
        </div>
    </div>
</section>
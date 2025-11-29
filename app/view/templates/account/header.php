<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Account Dashboard - <?= $data['judul']; ?></title>
    <!-- Bootstrap CSS -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      xintegrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
      crossorigin="anonymous"
    />
    <link rel="shortcut icon" href="<?= BASEURL; ?>/img/logo1.png" type="image/x-icon" />
    <!-- Bootstrap Icons -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"
    />

    <style>
      /* --- GLOBAL VARIABLES (Sama seperti index.html) --- */
      :root {
        --primary-color: #345d9d;
        --primary-dark: #2c4f8a;
        --accent-color: #ffc107;
        --bg-light: #f8f9fa;
        --success-color: #10b981;
      }

      body {
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f0f4f8; /* Sedikit lebih gelap dari putih agar card menonjol */
        overflow-x: hidden;
      }

      /* --- NAVBAR --- */
      .navbar {
        background: rgba(15, 23, 42, 0.95);
        backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        padding-top: 15px;
        padding-bottom: 15px;
      }

      .navbar-brand {
        font-size: 1.5rem;
        letter-spacing: 1px;
      }

      .nav-link {
        font-weight: 500;
        margin: 0 10px;
        color: rgba(255, 255, 255, 0.8) !important;
        transition: color 0.3s;
      }

      .nav-link:hover,
      .nav-link.active {
        color: #fff !important;
      }

      .nav-link.account-link {
        color: var(--accent-color) !important;
        font-weight: 700;
      }

      /* --- NOTIFICATION BAR --- */
      .info-bar {
        background: linear-gradient(
          135deg,
          var(--primary-color) 0%,
          var(--primary-dark) 100%
        );
        color: white;
        padding: 40px 0;
        margin-top: 70px; /* Space for navbar */
        text-align: center;
        position: relative;
      }

      .info-bar p {
        font-size: 0.95rem;
        opacity: 0.9;
        max-width: 800px;
        margin: 0 auto;
        line-height: 1.6;
      }

      /* --- DASHBOARD CARDS --- */
      .dashboard-container {
        margin-top: -30px; /* Overlap effect */
        position: relative;
        z-index: 10;
      }

      .account-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        border: none;
        height: 100%;
        overflow: hidden;
      }

      .coin-icon-wrapper {
        width: 80px;
        height: 80px;
        background: #e6fcfc;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 4px solid #fff;
        box-shadow: 0 5px 15px rgba(0, 147, 147, 0.15);
      }

      .account-id {
        color: var(--primary-color);
        font-weight: 800;
        font-size: 1.8rem;
        letter-spacing: 1px;
      }

      .info-label {
        font-size: 0.8rem;
        text-transform: uppercase;
        color: #64748b;
        font-weight: 600;
        margin-bottom: 5px;
        display: block;
      }

      .info-value {
        font-weight: 600;
        color: var(--text-dark);
      }

      /* Referral Card */
      .referral-card {
        background: var(--primary-dark);
        color: white;
      }

      .referral-input {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        font-size: 0.9rem;
      }

      .referral-input:focus {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        box-shadow: none;
        border-color: white;
      }

      /* --- TABS & TABLE --- */
      .custom-tabs {
        background: white;
        border-radius: 12px;
        padding: 10px;
        display: inline-flex;
        gap: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
        flex-wrap: wrap;
      }

      .tab-btn {
        border: none;
        background: transparent;
        padding: 10px 25px;
        border-radius: 8px;
        font-weight: 600;
        color: #64748b;
        transition: all 0.3s;
      }

      .tab-btn:hover {
        background: #f1f5f9;
        color: var(--primary-color);
      }

      .tab-btn.active {
        background: var(--primary-dark); /* Hitam seperti di gambar referensi */
        color: white;
      }

      .table-container {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.03);
        overflow: hidden;
      }

      .custom-table thead th {
        background-color: #f8f9fa;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
        padding: 15px 20px;
        border-bottom: 2px solid #eef0f3;
      }

      .custom-table tbody td {
        padding: 15px 20px;
        vertical-align: middle;
        color: #333;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.9rem;
      }

      .empty-state {
        padding: 40px;
        text-align: center;
        color: #94a3b8;
      }

      @media (max-width: 768px) {
        .info-bar {
          margin-top: 60px;
        }
        .account-id {
          font-size: 1.4rem;
        }
        .custom-tabs {
          width: 100%;
          justify-content: center;
        }
        .tab-btn {
          flex-grow: 1;
        }
      }
    </style>
  </head>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Real-time Payouts - <?= $data['judul']; ?></title>
    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        xintegrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
        crossorigin="anonymous" />

    <link rel="shortcut icon" href="<?= BASEURL; ?>/img/logo1.png" type="image/x-icon" />
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        /* --- GLOBAL VARIABLES --- */
        :root {
            --primary-color: #345d9d;
            --primary-dark: #2c4f8a;
            --accent-color: #ffc107;
            --bg-light: #f8f9fa;
            --success-color: #10b981;
        }


        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fff;
            overflow-x: hidden;
        }

        /* --- NAVBAR --- */
        .navbar {
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding-top: 15px;
            padding-bottom: 15px;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-size: 1.5rem;
            letter-spacing: 1px;
        }

        .nav-link {
            font-weight: 500;
            margin: 0 5px;
            color: rgba(255, 255, 255, 0.8) !important;
            transition: color 0.3s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #fff !important;
        }


        .btn-nav-login {
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            transition: all 0.3s;
        }

        .btn-nav-login:hover {
            background: white;
            color: var(--primary-color);
            border-color: white;
        }

        /* --- HERO / HEADER SECTION --- */
        .page-header {
            background: linear-gradient(135deg, #1a2a40, #0f172a 100%);
            background-position: center;
            padding: 120px 0 80px 0;
            color: white;
            text-align: center;
            position: relative;
        }

        .page-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 50px;
            background: linear-gradient(to top, #fff, transparent);
        }

        /* --- PAYOUTS TABLE SECTION --- */
        .payouts-container {
            margin-top: -40px;
            position: relative;
            z-index: 10;
            padding-bottom: 80px;
        }

        .table-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            border: none;
            overflow: hidden;
        }

        .table-header-custom {
            background: #f8fafc;
            padding: 20px 30px;
            border-bottom: 1px solid #eef0f3;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .live-badge {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success-color);
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .live-dot {
            width: 8px;
            height: 8px;
            background-color: var(--success-color);
            border-radius: 50%;
            display: inline-block;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            }

            70% {
                box-shadow: 0 0 0 6px rgba(16, 185, 129, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }

        .table-custom {
            margin-bottom: 0;
            width: 100%;
        }

        .table-custom thead th {
            background-color: #fff;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            border-bottom: 2px solid #f1f5f9;
            padding: 20px 30px;
        }

        .table-custom tbody tr {
            transition: all 0.2s ease;
            border-bottom: 1px solid #f8f9fa;
        }

        .table-custom tbody tr:hover {
            background-color: #fcfcfc;
        }

        .table-custom td {
            padding: 20px 30px;
            vertical-align: middle;
            font-size: 0.95rem;
            color: #334155;
        }

        .tx-link {
            color: var(--primary-color);
            text-decoration: none;
            font-family: monospace;
            background: rgba(0, 147, 147, 0.05);
            padding: 4px 8px;
            border-radius: 4px;
            transition: all 0.2s;
        }

        .tx-link:hover {
            background: rgba(0, 147, 147, 0.15);
            color: var(--primary-dark);
        }

        .amount-text {
            font-weight: 700;
            color: var(--success-color);
        }

        /* Responsive Table */
        @media (max-width: 768px) {
            .page-header {
                padding: 100px 0 60px 0;
            }

            .table-custom thead {
                display: none;
            }

            .table-custom tbody tr {
                display: block;
                margin: 15px;
                border: 1px solid #eee;
                border-radius: 12px;
                padding: 10px;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.02);
            }

            .table-custom td {
                display: flex;
                justify-content: space-between;
                padding: 10px 15px;
                text-align: right;
                border-bottom: 1px solid #f8f9fa;
            }

            .table-custom td:last-child {
                border-bottom: none;
            }

            .table-custom td::before {
                content: attr(data-label);
                font-weight: 600;
                text-transform: uppercase;
                font-size: 0.75rem;
                color: #94a3b8;
                margin-right: 15px;
            }
        }
    </style>
</head>
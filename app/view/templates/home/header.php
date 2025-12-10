<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= $data['judul']; ?></title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
    crossorigin="anonymous" />
  <link rel="shortcut icon" href="<?= BASEURL; ?>/img/logo1.png" type="image/x-icon" />
  <link rel="stylesheet" href="<?= BASEURL; ?>/css/style.css" />
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />

  <style>
    .hero-section {
      position: relative;
      background: linear-gradient(135deg,
          rgba(13, 20, 36, 0.9) 0%,
          rgba(52, 93, 157, 0.7) 100%),
        url("<?= BASEURL; ?>/img/bghero.png") no-repeat center center;
      background-size: cover;
      background-attachment: fixed;
      height: 100vh;
      min-height: 850px;
      display: flex;
      align-items: center;
      overflow: hidden;
      padding-top: 80px;
    }

    .navbar .dropdown-toggle::after {
      display: none !important;
      content: none !important;
      border: none !important;
    }
  </style>
</head>

<body>
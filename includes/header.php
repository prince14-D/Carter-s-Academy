<?php
$siteName = "Carter's Academy for Remarkable Excellence (CARE Academy)";
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?php echo $siteName; ?></title>
    <meta name="description" content="Carter's Academy for Remarkable Excellence (CARE Academy) — Faith-based primary and secondary school in Liberia offering quality, affordable and inclusive education.">
    <meta name="keywords" content="CARE Academy, Carter's Academy, school, Liberia, primary school, secondary school, education, faith-based, admission">
    <meta name="author" content="CARE Academy">
    <meta name="robots" content="index,follow">

    <!-- Open Graph / Social -->
    <meta property="og:title" content="<?php echo $siteName; ?>">
    <meta property="og:description" content="Light Beyond Darkness — Empowering learners for life at CARE Academy.">
    <meta property="og:image" content="assets/images/carter-logo.jpeg">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="assets/images/carter-logo.jpeg" type="image/jpeg">
    <link rel="alternate icon" href="assets/images/carter-logo.jpeg" sizes="32x32">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="index.php">
                <img src="assets/images/carter-logo.jpeg" alt="CARE Academy logo" class="logo">
                <div class="brand-text">
                    <strong>CARE Academy</strong>
                    <small>Light Beyond Darkness</small>
                </div>
            </a>
            <nav class="navbar">
                <button class="nav-toggle" aria-label="toggle navigation">☰</button>
                <ul class="nav">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="admission.php">Admission</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="donation.php">Donate</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a class="btn btn-care eportal" href="eportal.php">E-Portal</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>

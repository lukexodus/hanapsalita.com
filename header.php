<?php
require_once "model/search_stats_db.php";
$totalVisits = SearchStatsDB::getTotalVisits();
if (!isset($phrasePure)) {$phrasePure = "Find Words In A Breeze With HanapSalita.com";}
$requestUriEscaped = str_replace("'", "&#39;", $_SERVER['REQUEST_URI']); 
$canonical = "https://$_SERVER[SERVER_NAME]$SERVER_NAME$requestUriEscaped";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-HQ4YS89QCN"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-HQ4YS89QCN');
</script>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="canonical" href='<?php echo $canonical; ?>'>
    <link rel="apple-touch-icon" sizes="180x180" href="/pics/apple-touch-icon.png?v=2.0">
    <link rel="icon" type="image/png" sizes="32x32" href="/pics/favicon-32x32.png?v=2.0">
    <link rel="icon" type="image/png" sizes="16x16" href="/pics/favicon-16x16.png?v=2.0">
    <link rel="manifest" href="/pics/site.webmanifest?v=2.0">
    <link rel="mask-icon" href="/pics/safari-pinned-tab.svg?v=2.0" color="#5bbad5">
    <link rel="shortcut icon" href="/pics/favicon.ico?v=2.0">
    <meta name="msapplication-TileColor" content="#edefee">
    <meta name="msapplication-config" content="/pics/browserconfig.xml?v=2.0">
    <meta name="theme-color" content="#ffffff">
    <title><?php echo $phrasePure; ?></title>
    <link rel="stylesheet" href="css/main.css?v=2.2" />
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6163324097421709"
     crossorigin="anonymous"></script>
</head>

<body>
<div class="all-container" id="all-container">
    <header class="main-header">
        <div class="header-container">
            <span class="logo-group">
                <a href="/" class="logo-link">
                    <span class="logo-img-span">
                        <picture class="logo-img-picture">
                            <source type="image/svg+xml" srcset="pics/logo-img.svg" width="60">
                            <source type="image/webp" srcset="pics/logo-img.webp" width="60">
                            <img class="logo-main" srcset="logo-img.png" width="60">
                        </picture>
                    </span>
                </a>
                
                <a href="/" class="logo-link">
                    <picture class="logo-txt-picture">
                        <source type="image/svg+xml" srcset="pics/logo-txt.svg" width="220">
                        <source type="image/webp" srcset="pics/logo-txt.webp" width="220">
                        <img class="logo-main" srcset="logo-txt.png" width="220">
                    </picture>
                </a>
                <small class="visits-num"><?php echo $totalVisits; ?> visits served</small>
            </span>
            <input type="checkbox" class="nav-toggle" id="nav-toggle">
            <nav class="main-nav">
                <ul>
                    <li><a href="/">Tools</a></li>
                    <li><a href="/wordlists">Word&nbsp;Lists</a></li>
                    <li><a href="/help">Help</a></li>
                    <li><a href="/about">About</a></li>
                </ul>
            </nav>
            <label for="nav-toggle" class="nav-toggle-label"><span></span></label>
        </div>
    </header>

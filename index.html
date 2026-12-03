<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/data/market.php';

// <!--  ===============   IDG - 17.11 / 22.23 - 12    ===============   -->
// 1. Emit RFC 8288 Link headers for AI & Search Agents
header('Link: <https://streetfolio.net/llms.txt>; rel="alternate"; type="text/plain"; title="LLMs.txt", <https://streetfolio.net/sitemap.xml>; rel="sitemap"; type="application/xml"');

// 2. Serve clean Markdown if requested via Accept: text/markdown
$acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
if (str_contains($acceptHeader, 'text/markdown')) {
    header('Content-Type: text/markdown; charset=utf-8');
    echo "# Streetfolio — Live Indian IPO & GMP Tracker\n\n";
    echo "Updated: " . date('Y-m-d') . "\n\n";
    echo "| Company | Category | Status | Price Band | GMP | Open | Close | Listing |\n";
    echo "|---|---|---|---|---|---|---|---|\n";
    foreach ($ipos as $i) {
        $gmpPrefix = $i['gmp'] >= 0 ? '+' : '';
        echo "| {$i['name']} | {$i['category']} | {$i['status']} | ₹{$i['priceLow']}–₹{$i['priceHigh']} | {$gmpPrefix}₹{$i['gmp']} | {$i['openDate']} | {$i['closeDate']} | {$i['listingDate']} |\n";
    }
    echo "\n*Disclaimer: Educational and tracking purposes only. Not SEBI-registered investment advice.*\n";
    exit;
}
// <!--  ===============   IDG - 17.11 / 22.23 - 12    ===============   -->

$page = $_GET['page'] ?? 'home';
// $allowed = ['home','ipo','gmp','allotment','news','about'];
$allowed = ['home','ipo','gmp','allotment','news','about','contact','terms'];
if (!in_array($page, $allowed, true)) $page = 'home';
$selectedId = preg_replace('/[^A-Za-z0-9\-]/', '', (string)($_GET['id'] ?? ''));
$selectedIpo = null;
foreach ($ipos as $ipo) {
    if ($ipo['id'] === $selectedId) { $selectedIpo = $ipo; break; }
}
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function money($n, int $decimals = 0): string { 
    $floatVal = (float)$n;
    if ($decimals === 0 && floor($floatVal) != $floatVal) {
        $decimals = 2; 
    }
    return '₹' . number_format($floatVal, $decimals); 
}

function navActive(string $p, string $current): string { return $p === $current ? 'active' : ''; }
function statusClass(string $s): string {
    return match (strtolower($s)) {
        'open' => 'status-open', 'upcoming' => 'status-upcoming',
        'closed' => 'status-closed', 'listed' => 'status-listed', default => ''
    };
}
$openIpos = array_values(array_filter($ipos, fn($i) => $i['status'] === 'Open'));
$upcomingIpos = array_values(array_filter($ipos, fn($i) => $i['status'] === 'Upcoming'));
$listedIpos = array_values(array_filter($ipos, fn($i) => $i['status'] === 'Listed'));
$avgGmp = count($ipos) ? round(array_sum(array_column($ipos, 'gmp')) / count($ipos)) : 0;
?>

<!doctype html>
<html lang="en">
<head>
    <!--  ===============   IDG - 17.11 / 22.23 - 12    ===============   -->
    <script type="application/ld+json">
    // {
    //   "@context": "https://streetfolio.net",
    //   "@type": "Organization",
    //   "name": "Street",
    //   "url": "https://streetfolio.in",
    //   "sameAs": [
    //     "https://github.com/@002pal",
    //   ]
    // }
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "WebSite",
          "@id": "https://streetfolio.net/#website",
          "name": "Streetfolio",
          "url": "https://streetfolio.net/",
          "publisher": { "@id": "https://streetfolio.net/#organization" }
        },
        {
          "@type": "Organization",
          "@id": "https://streetfolio.net/#organization",
          "name": "Streetfolio",
          "url": "https://streetfolio.net/",
          "logo": "https://streetfolio.net/favicon.png",
          "email": "contact@streetfolio.net",
          "description": "Indian IPO tracker, live Grey Market Premium (GMP) monitor, and registrar allotment resource.",
          "sameAs": [
            "https://github.com/002pal",
            "https://x.com/streetfolio",
            "https://www.linkedin.com/company/streetfolio"
          ]
        }
      ]
    }
    </script>
    <!--  ===============   IDG - 17.11 / 22.23 - 12    ===============   -->

    <base href="/">
    <?php
    $seoTitles = [
        'home'      => 'Streetfolio — Live IPO Tracker, GMP & Allotment Status India',
        'ipo'       => 'Upcoming & Open IPOs in India — Streetfolio IPO Tracker',
        'gmp'       => 'IPO GMP Live — Grey Market Premium & Estimated Listing Price',
        'allotment' => 'IPO Allotment Status — Check Registrar Links Online',
        'news'      => 'IPO Market News, Guides & Explainers — Streetfolio',
        'about'     => 'About Streetfolio — Indian IPO & Primary Market Tracker',
    ];
    $seoDescriptions = [
        'home'      => 'Track upcoming and open IPOs in India, live Grey Market Premium (GMP) estimates, subscription numbers, and official allotment status on Streetfolio\.',
        'ipo'       => 'Complete list of open, upcoming, and recently listed Mainboard and SME IPOs with price bands, lot sizes, and issue dates.',
        'gmp'       => 'GMP or Grey Market Premium added to issue price gives the estimated listing price of the IPO share. Check indicative IPO GMP trends.',
        'allotment' => 'Check your Indian IPO allotment status directly via official registrar links including KFinTech, Link Intime, NSE, and BSE.',
        'news'      => 'Learn how IPO subscriptions, Grey Market Premium (GMP), and allotment processes work with simple market guides.',
        'about'     => 'Streetfolio brings Indian IPO schedules, GMP estimates, and allotment resources into one clean dashboard.',
    ];

    $pageTitle = $selectedIpo ? e($selectedIpo['name']) . ' IPO GMP, Price Band & Allotment | Streetfolio' : ($seoTitles[$page] ?? $seoTitles['home']);

    $pageDesc = $selectedIpo ? 'Check ' . e($selectedIpo['name']) . ' IPO price band (' . money($selectedIpo['priceLow']) . '–' . money($selectedIpo['priceHigh']) . '), GMP estimate, lot size, and allotment dates.' : ($seoDescriptions[$page] ?? $seoDescriptions['home']);
    ?>

    <meta charset="utf-8">
    <meta name="author" content="Mr_Pal">
    <meta name="author" content="github.com/002pal">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= $pageDesc ?>">
    <meta property="og:site_name" content="Streetfolio">
    <meta name="theme-color" content="#080d18">
    <title><?= $pageTitle ?></title>
    <?php
        $canonicalPath = $selectedIpo ? '/ipo/' . e($selectedIpo['id']) : ($page === 'home' ? '/' : '/' . e($page));
    ?>
    <link rel="canonical" href="https://streetfolio.net<?= $canonicalPath ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css?v=1">

<!--  ===============   IDG - 17.11 / 19.39 - 10A    ===============   -->
    <!-- Google Search Favicon -->
    <link rel="icon" type="image/png" sizes="192x192" href="https://streetfolio.net/favicon.png">
    <link rel="apple-touch-icon" href="https://streetfolio.net/favicon.png">

<!-- Google Search Site Name (Shows "Streetfolio" instead of "streetfolio.net") -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "name": "Streetfolio",
      "alternateName": ["Streetfolio India", "streetfolio.net"],
      "url": "https://streetfolio.net/"
    }
    </script>
<!--  ===============   IDG - 17.11 / 19.39 - 10A    ===============   -->

    <?php if ($page !== 'home'): ?>
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "BreadcrumbList",
          "itemListElement": [
            {
              "@type": "ListItem",
              "position": 1,
              "name": "Streetfolio",
              "item": "https://streetfolio.net/"
            },
            {
              "@type": "ListItem",
              "position": 2,
              "name": "<?= e(ucfirst($page)) ?>",
              "item": "https://streetfolio.net/<?= e($page) ?>"
            }
            <?php if ($selectedIpo): ?>,
            {
              "@type": "ListItem",
              "position": 3,
              "name": "<?= e($selectedIpo['name']) ?>",
              "item": "https://streetfolio.net/ipo/<?= e($selectedIpo['id']) ?>"
            }
            <?php endif; ?>
          ]
        }
        </script>
    <?php endif; ?>
</head>

<body>
<div class="top-strip"><div class="container strip-inner"><span><i class="live-dot"></i> Market desk</span><span class="strip-note">IPO information for learning and tracking · Not investment advice</span></div></div>
<header class="site-header">
  <div class="container nav-wrap">
    <a class="brand" href="/" aria-label="Streetfolio home">
    <!--  ===============   IDG - 17.11 / 19.07 - 09B    ===============   -->
      <img src="assets/logo.svg" alt="Streetfolio" style="width: 30px; height: 30px;">
      <span>street<span class="brand-dot">folio</span></span>
    </a>
    <!--  ===============   IDG - 17.11 / 19.07 - 09B    ===============   -->

    <button class="menu-toggle" id="menuToggle" aria-label="Open navigation" aria-expanded="false"><span></span><span></span><span></span></button>
    <nav class="main-nav" id="mainNav">
      <a class="<?= navActive('home',$page) ?>" href="/">Overview</a>
      <a class="<?= navActive('ipo',$page) ?>" href="ipo">IPO</a>
      <a class="<?= navActive('gmp',$page) ?>" href="gmp">GMP Live</a>
      <a class="<?= navActive('allotment',$page) ?>" href="allotment">Allotment</a>
      <a class="<?= navActive('news',$page) ?>" href="news">News</a>
    </nav>
    <a class="nav-cta" href="ipo">Explore IPOs <span>↗</span></a>
  </div>
</header>

<main>
  <?php if ($selectedIpo): ?>
    <section class="page-hero compact-hero"><div class="container"><div class="eyebrow">IPO DETAILS <span>•</span> ISSUE OVERVIEW</div><h1><?= e($selectedIpo['name']) ?></h1><p><?= e($selectedIpo['exchange']) ?> · <?= e($selectedIpo['category']) ?></p></div></section>
    <section class="section"><div class="container">
      <a class="back-link" href="ipo">← Back to IPO tracker</a>
      <div class="detail-grid">
        <article class="panel detail-main">
          <div class="detail-head">
              <div>
                  <span class="eyebrow">ISSUE OVERVIEW</span>
                  <h2><?= e($selectedIpo['name']) ?></h2>
               </div>
               <span class="status <?= statusClass($selectedIpo['status']) ?>"><?= e($selectedIpo['status']) ?></span>
          </div>
          <div class="metric-grid">
            <div class="metric"><span>Price band</span><strong><?= money($selectedIpo['priceLow']) ?> – <?= money($selectedIpo['priceHigh']) ?></strong></div>
            <div class="metric"><span>Issue size</span><strong><?= e($selectedIpo['issueSize']) ?></strong></div>
            <div class="metric"><span>Lot size</span><strong><?= e($selectedIpo['lot']) ?> shares</strong></div>
            <div class="metric">
                <span>GMP estimate</span>
                <strong class="<?= $selectedIpo['gmp'] >= 0 ? 'positive' : 'negative' ?>">
                                <?= $selectedIpo['gmp'] >= 0 ? '+' : '' ?>
                                <?= money($selectedIpo['gmp']) ?>
                </strong>
            </div>
            <div class="metric"><span>Open date</span><strong><?= e($selectedIpo['openDate']) ?></strong></div>
            <div class="metric"><span>Close date</span><strong><?= e($selectedIpo['closeDate']) ?></strong></div>
            <div class="metric"><span>Listing date</span><strong><?= e($selectedIpo['listingDate']) ?></strong></div>
            <div class="metric"><span>Subscription</span><strong><?= e($selectedIpo['subscription']) ?>×</strong></div>
          </div>
          <div class="notice"><b>Note:</b> Grey market premium (GMP) and subscription numbers are indicative market estimates. Verify all issue details against the official RHP/exchange circulars.</div>
        </article>
        <aside class="panel side-panel"><span class="eyebrow">QUICK LINKS</span><h3>Useful IPO resources</h3><a class="resource-link" href="allotment">How to check allotment <span>↗</span></a><a class="resource-link" href="gmp">View GMP tracker <span>↗</span></a><a class="resource-link" href="news">Read market updates <span>↗</span></a><p class="muted small">Official allotment status is published directly by the registrar and exchange.</p></aside>
      </div>
    </div></section>
    
    <!-- home page -->
    <?php elseif ($page === 'home'): ?>
    
    <!-- IPO WATCHLIST MOVED TO TOP -->
    <section class="section section-soft" style="padding-top: 40px; padding-bottom: 52px;">
      <div class="container">
        <div class="section-heading">
          <div><span class="eyebrow">DON’T MISS AN ISSUE</span><h2>IPO <span>watchlist.</span></h2><p>Browse upcoming, open and recently listed public issues.</p></div>
          <a class="text-link" href="ipo">View all IPOs <span>↗</span></a>
        </div>
        <?php include __DIR__ . '/partials/ipo-table.php'; ?>
      </div>
    </section>
    <!-- section-soft -->
    
    <section class="hero">
      <div class="container hero-grid">
        <div class="hero-copy">
          <div class="eyebrow"><span class="eyebrow-line"></span> INDIA IPO MARKET TRACKER</div>
          <h1>IPO's GMP<br><span>& Market Updates</span><br>In One Place</h1>
          <p class="hero-sub">A clear view of upcoming IPOs, grey market trends, allotment updates and market stories — all in one place.</p>
          <div class="hero-actions">
            <a class="btn btn-primary" href="ipo">Explore IPO tracker <span>↗</span></a>
            <a class="btn btn-ghost" href="gmp">View live GMP <span>→</span></a>
          </div>
          <div class="hero-footnote">
            <span class="avatar-stack"><i>₹</i><i>IPO</i><i>↗</i></span>
            <span>Track issues, dates and listing estimates</span>
          </div>
        </div>
        <!-- hero-copy -->
         
        <div class="hero-visual">
          <div class="visual-glow"></div>
          <div class="market-card main-market-card">
            <div class="card-top">
              <span>IPO MARKET SNAPSHOT</span>
              <span class="live-label"><i></i> LIVE</span>
            </div>
            <div class="market-total">
              <strong><?= count($ipos) ?></strong>
              <span>Tracked IPOs</span>
            </div>
            <div class="market-stats"><div>
            <span>Open now</span><b><?= count($openIpos) ?></b>
          </div>
          <div><span>Upcoming</span><b><?= count($upcomingIpos) ?></b></div>
          <div><span>Listed</span><b><?= count($listedIpos) ?></b></div>
        </div>
        <!-- hero-visual -->
    
          <div class="chart-wrap">
            <div class="chart-label"><span>Indicative market activity</span><b>+<?= $avgGmp ?> avg. GMP</b></div>
            <svg viewBox="0 0 440 120" role="img" aria-label="Illustrative rising market chart">
              <defs>
                <linearGradient id="area" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#4de0b2" stop-opacity=".28"/><stop offset="1" stop-color="#4de0b2" stop-opacity="0"/></linearGradient>
              </defs>
              <path d="M0 92 C25 85 36 96 58 77 S95 83 116 64 S150 78 175 55 S213 66 235 47 S269 61 292 36 S327 52 350 30 S390 38 440 8 L440 120 L0 120Z" fill="url(#area)"/>
              <path d="M0 92 C25 85 36 96 58 77 S95 83 116 64 S150 78 175 55 S213 66 235 47 S269 61 292 36 S327 52 350 30 S390 38 440 8" fill="none" stroke="#4de0b2" stroke-width="3" stroke-linecap="round"/>
            </svg>
          </div>
        </div>
          <div class="floating-chip chip-one">
            <span class="chip-icon">↗</span>
          </div>
          <span><b>IPO insights</b><small>All in one view</small></span>
          <div class="floating-chip chip-two">
            <span class="chip-icon gold">₹</span>
            <span><b>GMP tracker</b><small>Indicative estimates</small></span>
          </div>
        </div>
      </div>
    </section>
    <!-- section hero end -->
    
    <section class="section stats-section">
      <div class="container stat-row">
        <div class="stat-intro"><span class="eyebrow">MARKET AT A GLANCE</span><h2>Know what’s<br>happening.</h2></div>
        <div class="stat-box"><span class="stat-icon">▤</span><strong><?= count($ipos) ?></strong><small>IPOs tracked</small></div>
        <div class="stat-box"><span class="stat-icon green">↗</span><strong><?= count($openIpos) ?></strong><small>Currently open</small></div>
        <div class="stat-box"><span class="stat-icon gold">◷</span><strong><?= count($upcomingIpos) ?></strong><small>Coming soon</small></div>
        <div class="stat-box"><span class="stat-icon purple">✓</span><strong><?= count($listedIpos) ?></strong><small>Recently listed</small></div>
      </div>
    </section>
    <!-- stats-section -->
    
    <section class="section section-dark">
      <div class="container two-feature">
        <div><span class="eyebrow">GREY MARKET PREMIUM</span><h2>Track the buzz<br>before the bell.</h2><p class="muted">Follow indicative grey market premium figures and estimated listing prices. GMP is unofficial, volatile and not a guarantee of listing performance.</p><a class="btn btn-dark" href="gmp">Explore GMP tracker ↗</a></div>
        <div class="panel gmp-preview">
          <div class="panel-head">
            <div><span class="eyebrow">GMP WATCH</span><h3>Recent estimates</h3></div><span class="pill">LIVE</span></div>
            <?php foreach (array_slice($ipos,0,3) as $i): ?>
            <div class="gmp-row"><div><b><?= e($i['name']) ?></b><small><?= e($i['listingDate']) ?> listing</small></div>
            <strong class="<?= $i['gmp']>=0?'positive':'negative' ?>"><?= $i['gmp']>=0?'+':'' ?><?= money($i['gmp']) ?></strong>
          </div>
          <?php endforeach; ?><a class="text-link" href="gmp">See all estimates →</a>
        </div>
      </div>
      <!-- container two-feature -->
    </section>
    <!-- section dark -->
        
    <!-- ipo page -->
    <?php elseif ($page === 'ipo'): ?>
    <section class="page-hero">
      <div class="container">
        <div class="eyebrow">THE IPO DESK</div><h1>IPO <span>tracker.</span></h1><p>Explore upcoming, open, closed and listed IPOs in one place.</p>
      </div>
    </section>
    
    <section class="section">
      <div class="container">
        <div class="toolbar"><div class="tabs" id="ipoTabs"><button class="tab active" data-filter="All">All IPOs</button><button class="tab" data-filter="Open">Open</button><button class="tab" data-filter="Upcoming">Upcoming</button><button class="tab" data-filter="Listed">Listed</button></div><label class="search-box"><span>⌕</span><input id="ipoSearch" type="search" placeholder="Search IPO name..."></label></div><?php include __DIR__ . '/partials/ipo-table.php'; ?>
      </div>
    </section>
    
    <!-- gmp page -->
    <?php elseif ($page === 'gmp'): ?>
    <section class="page-hero">
      <div class="container">
        <div class="eyebrow">GREY MARKET TRACKER</div><h1>GMP <span>live.</span></h1><p>Indicative grey market premium and estimated listing values.</p>
      </div>
    </section>
    
    <section class="section">
      <div class="container">
        <div class="notice notice-wide"><b>Important:</b> GMP is an unofficial market indication, not an exchange-published price or a reliable prediction.</div>
        <div class="panel table-panel"><div class="table-heading"><div><h2>IPO grey market watch</h2><p>Indicative grey market estimates</p></div><span class="pill">LIVE</span></div>
        <div class="table-scroll">
          <table>
            <thead>
              <tr>
                <th>IPO name</th>
                <th>Issue price</th>
                <th>GMP</th>
                <th>Estimated listing</th>
                <th>Est. gain</th>
                <th>Issue status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($ipos as $i): $est=$i['priceHigh']+$i['gmp']; $gain=$i['priceHigh']?($i['gmp']/$i['priceHigh'])*100:0; ?>
                <tr>
                  <td>
                    <a class="ipo-name" href="ipo/<?= e($i['id']) ?>"><?= e($i['name']) ?><small><?= e($i['category']) ?></small></a>
                  </td>
                  <td><?= money($i['priceHigh']) ?></td>
                  <td class="<?= $i['gmp']>=0?'positive':'negative' ?>"><?= $i['gmp']>=0?'+':'' ?><?= money($i['gmp']) ?></td>
                  <td><?= money($est) ?></td>
                  <td class="<?= $gain>=0?'positive':'negative' ?>"><?= $gain>=0?'+':'' ?><?= number_format($gain,1) ?>%</td>
                  <td><span class="status <?= statusClass($i['status']) ?>"><?= e($i['status']) ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          </div>
        </div>
      </div>
    </section>
    
    <!-- allotment page -->
    <?php elseif ($page === 'allotment'): ?>
    <section class="page-hero">
      <div class="container">
        <div class="eyebrow">ALLOTMENT CENTRE</div><h1>Check your <span>allotment.</span></h1><p>Find the official route to check IPO allotment status.</p>
      </div>
    </section>
    
    <section class="section">
      <div class="container allotment-layout">
        <div class="panel allotment-panel"><span class="eyebrow">HOW TO CHECK</span><h2>IPO allotment status</h2><p class="muted">Select an IPO below to visit its registrar or exchange website when the official allotment link is available.</p><label class="field-label" for="allotmentSelect">Choose an IPO</label><select id="allotmentSelect"><option value="">Select IPO</option><?php foreach ($ipos as $i): ?><option value="<?= e($i['registrarUrl']) ?>"><?= e($i['name']) ?></option><?php endforeach; ?></select><button class="btn btn-primary full-btn" id="allotmentGo">Continue to official website ↗</button><p class="small muted">This page does not collect PAN, application number, DP ID or other personal information.</p></div>
        <div class="steps-card"><span class="eyebrow">THREE SIMPLE STEPS</span><div class="step"><b>01</b><div><h3>Select the IPO</h3><p>Choose the issue for which you applied.</p></div></div>
        <div class="step"><b>02</b><div><h3>Open the registrar page</h3><p>Use the official registrar/exchange link.</p></div></div>
        <div class="step"><b>03</b><div><h3>Enter your details there</h3><p>Follow the registrar's instructions to view your status.</p></div></div>
      </div>
    </section>
        
    <!-- news page -->
    <?php elseif ($page === 'news'): ?>
    <section class="page-hero">
      <div class="container">
        <div class="eyebrow">THE MARKET DESK</div><h1>IPO & market <span>stories.</span></h1><p>Guides and explainers for understanding public issues.</p>
      </div>
    </section>
    
    <section class="section">
      <div class="container news-grid"><?php foreach ($news as $n): ?><article class="panel news-card"><div class="news-art"><span><?= e($n['category']) ?></span><b><?= e($n['art']) ?></b><i>SF.</i></div>
        <div class="news-content"><div class="news-meta"><?= e($n['date']) ?> <span>·</span> <?= e($n['read']) ?> min read</div><h2><?= e($n['title']) ?></h2><p><?= e($n['summary']) ?></p><span class="read-more">Market explainer <span>↗</span></span></div></article><?php endforeach; ?></div>
      </div>
    </section>
      
    <!-- about page -->
    <?php elseif ($page === 'about'): ?>
    <section class="page-hero">
      <div class="container">
        <div class="eyebrow">ABOUT THIS PROJECT</div><h1>Clarity for the <span>IPO journey.</span></h1><p>Streetfolio brings IPO tracking information into a clean, easy-to-read dashboard.</p>
      </div>
    </section>
    <section class="section"><div class="container about-copy"><h2>Built to make market information easier to follow.</h2><p>Streetfolio is an independent primary market tracking dashboard. Verify all financial information from official exchange and registrar sources before making investment decisions.</p>
      </div>
    </section>
    
    <?php elseif ($page === 'terms'): ?>
    <section class="page-hero">
        <div class="container">
            <div class="eyebrow">LEGAL & COMPLIANCE</div>
            <h1>Terms & <span>Disclaimer.</span></h1><p>Please read carefully before using Streetfolio.</p>
        </div>
    </section>
    <section class="section">
        <div class="container about-copy">
            <h2>Educational Use Only</h2>
            <p>Streetfolio is not a SEBI-registered investment advisor. All IPO schedules, subscription numbers, and Grey Market Premium (GMP) figures are provided for informational and educational purposes only.</p>
        </div>
    </section>
  <?php endif; ?>
</main>

<footer class="site-footer" data-nosnippet>
    <!-- Disclaimer Box -->
    <div class="container">
        <div class="notice" style="margin-top: 0; margin-bottom: 30px; padding: 18px 20px;">
            <p style="margin: 0 0 8px;">
                <b style="color: #f4c66a; letter-spacing: .04em;">DISCLAIMER:</b> Investments in securities are subject to market risks. Please read all related documents carefully before investing and consult your financial advisor.
            </p>
            <p style="margin: 0 0 8px;">
                We are not SEBI-registered investment advisors and do not provide investment advice, recommendations, or guarantees of returns. All information presented on this website is for educational and informational purposes only.
            </p>
            <p style="margin: 0;">
                Users are solely responsible for their investment decisions and should conduct their own independent research before making any financial decisions. <b style="color: #f4c66a;">Invest Wisely. Do Your Own Research (DYOR).</b>
            </p>
        </div>
    </div>

    <div class="container footer-main">
        <!-- Brand section -->
        <div class="footer-about">
            <a class="brand footer-brand" href="/">
                <!--  ===============   IDG - 17.11 / 19.07 - 09B    ===============   -->
                <img src="assets/logo.svg" alt="Streetfolio" style="width: 30px; height: 30px;">
                <!--  ===============   IDG - 17.11 / 19.07 - 09B    ===============   -->
                <span>street<span class="brand-dot">folio</span></span>
            </a>
            <p>
                IPO tracking, market context and clear information.
            </p>
        </div>

        <!-- Footer links -->
        <div class="footer-links">
            <div class="footer-column">
                <b>Explore</b>
                <a href="ipo">IPO Tracker</a>
                <a href="gmp">GMP Live</a>
                <a href="allotment">Allotment</a>
            </div>
            
            <div class="footer-column">
                <b>Company</b>
                <a href="about">About Us</a>
                <a href="contact">Contact</a>
                <a href="terms">Terms &amp; Disclaimer</a>
            </div>

            <div class="footer-column">
                <b>Market Desk</b>
                <a href="mailto:contact@streetfolio.net">contact@streetfolio.net</a>
                <a>NSE &amp; BSE data tracking</a>
                <a>Market hours: 09:15 - 15:30 IST</a>
            </div>
        </div>
    </div>

    <!-- Copyright section -->
    <div class="container footer-bottom">
        <span>
            &copy; <?= date('Y') ?> Streetfolio. Live market data,
            registrar allotments, and unlisted tracking across Indian bourses.
        </span>
        <span>Real-Time Primary Market Intelligence</span>
    </div>
</footer>

<script src="assets/app.js"></script>
</body></html>

<?php
/** @var string $content  @var string $title */
$u   = current_user();
$tab = $tab ?? '';
$focus = !empty($focus); // forma: bez tabova
$nav = $focus ? [] : [
    ['projekti', 'Projekti', 'projekti'],
    ['montaze',  'Montaže',  'plan'],
    ['izvestaj', 'Izveštaj', 'izvestaj'],
];
$activeCount = $u ? (int) q_val("SELECT COUNT(*) FROM projects WHERE status = 'aktivan'") : 0;
$tabsHtml = '';
if ($nav) {
    $tabsHtml = '<nav class="tabs" aria-label="Glavni meni">';
    foreach ($nav as [$key, $label, $ic]) {
        $tabsHtml .= '<a href="' . e(url($key)) . '" class="' . ($tab === $key ? 'on' : '') . '"' . ($tab === $key ? ' aria-current="page"' : '') . '>' . icon($ic, 18) . e($label) . '</a>';
    }
    $tabsHtml .= '</nav>';
}
// Strana sa svojim „hero" delom stavlja <!--tabs--> gde tabovi idu (ispod hero-a); ostale dobijaju tabove na vrhu.
$hasMarker = str_contains($content, '<!--tabs-->');
?>
<!doctype html>
<html lang="sr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0F172A">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/icons/favicon-32.png">
    <link rel="apple-touch-icon" href="/assets/icons/apple-touch-icon.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Montaža">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="robots" content="noindex">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <?php if (push_supported()): ?><meta name="vapid-key" content="<?= e(push_vapid()[0]) ?>"><?php endif; ?>
    <title><?= e($title ?? 'Montaža') ?> — AG GROUP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/montaza.css')) ?>">
</head>
<body>
<header class="appbar">
    <div class="wrap appbar-in">
        <a class="brand" href="<?= e(url()) ?>">
            <span class="brand-ic"><img src="/assets/icons/icon-192.png" alt=""></span>
            <span><strong>Montaža</strong><small>AG GROUP · projekti i montaže</small></span>
        </a>
        <div class="appbar-right">
            <?php if ($u): ?><span class="appbar-pill"><i></i><?= $activeCount ?> <?= $activeCount === 1 ? 'aktivan' : 'aktivnih' ?></span><?php endif; ?>
            <?= $focus ? ($topExtra ?? '') : '' ?>
            <?php if (!$focus && $u): ?>
            <details class="menu" data-menu>
                <summary class="icon-btn avatar" aria-label="Meni — <?= e($u['name']) ?>"><span><?= e(mb_strtoupper(mb_substr($u['name'], 0, 1))) ?></span><i class="push-dot" data-push-dot hidden></i></summary>
                <div class="menu-panel" role="menu">
                    <div class="menu-who"><strong><?= e($u['name']) ?></strong><span><?= e(ROLE_LABELS[$u['role']] ?? $u['role']) ?></span></div>
                    <button class="menu-row" type="button" data-push-toggle hidden><?= icon('bell', 20) ?><span>Obaveštenja</span><em data-push-state>isključena</em></button>
                    <?php if ($u['role'] === 'vlasnik'): ?>
                        <a class="menu-row<?= $tab === 'podesavanja' ? ' on' : '' ?>" href="<?= e(url('podesavanja')) ?>"><?= icon('podesavanja', 20) ?><span>Podešavanja</span></a>
                    <?php endif; ?>
                    <form method="post" action="<?= e(url() . 'api/logout.php') ?>">
                        <?= csrf_field() ?>
                        <button class="menu-row" type="submit"><?= icon('logout', 20) ?><span>Odjava</span></button>
                    </form>
                </div>
            </details>
            <?php endif; ?>
        </div>
    </div>
</header>

<div class="wrap">
<main class="page">
    <?php if (!$focus): ?>
    <div class="push-banner" data-install-banner hidden>
        <div><strong>Instaliraj Montažu kao aplikaciju</strong><span class="small muted" data-install-text>Ikonica na telefonu, otvara se bez adresne trake.</span></div>
        <div class="btn-row">
            <button class="btn primary sm" type="button" data-install-go><?= icon('download', 18) ?>Instaliraj</button>
            <button class="btn ghost sm" type="button" data-install-dismiss>Ne sada</button>
        </div>
    </div>
    <div class="push-banner" data-push-banner hidden>
        <div><strong>Obaveštenja na ovom telefonu</strong><span class="small muted" data-push-banner-text>Nove montaže, zastoji i komentari — odmah na ekranu.</span></div>
        <div class="btn-row">
            <button class="btn primary sm" type="button" data-push-enable><?= icon('bell', 18) ?>Uključi</button>
            <button class="btn ghost sm" type="button" data-push-dismiss>Ne sada</button>
        </div>
    </div>
    <?php endif; ?>

    <?php foreach (flashes() as $fl): ?>
        <div class="alert <?= e($fl['type']) ?>"><?= e($fl['msg']) ?></div>
    <?php endforeach; ?>

    <?php if (empty($hero)): ?>
        <?php if (!$hasMarker && $tabsHtml): ?><?= $tabsHtml ?><?php endif; ?>
        <div class="page-head">
            <div><?php if (!empty($eyebrow)): ?><div class="eyebrow"><?= e($eyebrow) ?></div><?php endif; ?><h1 class="h1"><?= e($title ?? '') ?></h1></div>
            <?php if (!$focus && !empty($topExtra)): ?><div class="page-head-actions"><?= $topExtra ?></div><?php endif; ?>
        </div>
    <?php endif; ?>

    <?= $hasMarker ? str_replace('<!--tabs-->', $tabsHtml, $content) : $content ?>
</main>
</div>
<script src="<?= e(asset('js/montaza.js')) ?>" defer></script>
</body>
</html>

<?php /** @var string $monthLabel @var string $nextLabel @var bool $isCurrent @var array $completed @var array $byType @var int $opened @var int $montaze @var mixed $avgDays @var int $stops @var int $lostDays @var array $byReason @var array $itemSpeed @var array $carry @var string $prevM @var string $nextM @var string $m */
$maxReason = $byReason ? max($byReason) : 1;
$canNext = $nextM <= date('Y-m');
?>
<section class="hero">
    <div class="hero-top">
        <div>
            <div class="hero-label">Završeno · <?= e($monthLabel) ?></div>
            <div class="hero-big"><?= count($completed) ?><small><?= count($completed) === 1 ? 'projekat' : 'projekata' ?></small></div>
            <div class="hero-sub"><?= !empty($byType['reklamacija']) ? (int) $byType['reklamacija'] . ' reklamacija · ' : '' ?>otvoreno novih: <?= $opened ?></div>
        </div>
        <div class="hero-side">
            <div class="hero-nav">
                <a href="<?= e(url('izvestaj', ['m' => $prevM])) ?>" aria-label="Prethodni mesec"><?= icon('back', 18) ?></a>
                <strong><?= e($monthLabel) ?></strong>
                <?php if ($canNext): ?><a href="<?= e(url('izvestaj', ['m' => $nextM])) ?>" aria-label="Sledeći mesec"><?= icon('chevron', 18) ?></a><?php else: ?><span class="ph"></span><?php endif; ?>
            </div>
            <a class="btn sm on-dark" href="<?= e(url('izvestaj', ['m' => $m, 'print' => 1])) ?>" target="_blank" rel="noopener"><?= icon('download', 16) ?>PDF sa slikama</a>
        </div>
    </div>
    <div class="hero-row">
        <div class="hero-stat"><div class="hero-label">Montaža urađeno</div><strong><?= $montaze ?></strong><span>u ovom mesecu</span></div>
        <div class="hero-stat"><div class="hero-label">Prosečno trajanje</div><strong><?= $avgDays !== null ? (int) round((float) $avgDays) . ' dana' : '—' ?></strong><span>od otvaranja do kraja</span></div>
        <div class="hero-stat right"><div class="hero-label">Prelazi u <?= e($nextLabel) ?></div><strong><?= count($carry) ?></strong><span>projekata u toku</span></div>
    </div>
</section>

<div class="stats">
    <div class="stat green"><div class="label">Završeno</div><strong><?= count($completed) ?></strong><span>projekata</span></div>
    <div class="stat blue"><div class="label">Montaže</div><strong><?= $montaze ?></strong><span>urađeno</span></div>
    <div class="stat red"><div class="label">Zastoji</div><strong><?= $stops ?></strong><span><?= $lostDays ?> izgubljenih dana</span></div>
    <div class="stat orange"><div class="label">Otvoreno</div><strong><?= $opened ?></strong><span>novih projekata</span></div>
</div>

<!--tabs-->

<div class="grid-2">
    <div class="stack" style="gap:16px">
        <div class="list-head"><h2>Završeni projekti <small>(<?= count($completed) ?>)</small></h2></div>
        <?php if ($completed): ?>
            <div class="list">
                <?php foreach ($completed as $p): ?><a class="list-row" href="<?= e(url('projekat', ['id' => $p['id']])) ?>"><span><strong><?= e($p['customer_name']) ?></strong> <span class="muted"><?= e($p['city']) ?></span></span><span class="chip green"><?= e(fmt_dm(substr($p['completed_at'], 0, 10))) ?></span></a><?php endforeach; ?>
            </div>
        <?php else: ?><div class="empty"><p>Nema završenih projekata u ovom mesecu.</p></div><?php endif; ?>
    </div>
    <div class="stack" style="gap:16px">
        <section class="card stack">
            <div class="card-title">Zastoji po razlogu</div>
            <?php if (!$byReason): ?><p class="muted">Bez zastoja ovog meseca.</p><?php endif; ?>
            <?php foreach ($byReason as $r => $n): ?>
                <div class="bar-row"><div class="row-between"><span><?= e(REASON_LABELS[$r] ?? $r) ?></span><strong><?= $n ?></strong></div><div class="bar"><i style="width: <?= round($n / $maxReason * 100) ?>%"></i></div></div>
            <?php endforeach; ?>
        </section>
        <section class="card stack">
            <div class="card-title">Koliko traje (prosek dana)</div>
            <?php if (!$itemSpeed): ?><p class="muted">Nema merenih stavki.</p><?php endif; ?>
            <?php foreach ($itemSpeed as $s): ?><div class="row-between"><span><?= e(item_label($s)) ?> <span class="muted small">(<?= (int) $s['n'] ?>)</span></span><strong><?= e(fmt_days($s['days'])) ?></strong></div><?php endforeach; ?>
        </section>
        <details class="card">
            <summary><span><?= $isCurrent ? 'Prelazi u ' . e($nextLabel) : 'Prešlo u ' . e($nextLabel) ?> (<?= count($carry) ?>)</span><?= icon('chevron') ?></summary>
            <div class="stack" style="margin-top:12px"><?php foreach ($carry as $p): ?><a class="row-between" href="<?= e(url('projekat', ['id' => $p['id']])) ?>"><span><?= e($p['customer_name']) ?> <span class="muted small"><?= e($p['city']) ?></span></span><span class="small muted"><?= $p['install_date'] ? 'montaža ' . e(fmt_dm($p['install_date'])) : '' ?></span></a><?php endforeach; ?></div>
        </details>
    </div>
</div>

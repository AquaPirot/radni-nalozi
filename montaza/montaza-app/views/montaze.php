<?php /** @var array $user @var array $days @var array $noDate @var array $n */
$isOwner = $user['role'] === 'vlasnik';
$todayS = today()->format('Y-m-d');
$tomorrowS = today()->modify('+1 day')->format('Y-m-d');
$dayTitle = function (string $key) use ($todayS, $tomorrowS): array {
    if ($key === '0000') {
        return ['Kasni — datum je prošao', 'red'];
    }
    $d = new DateTimeImmutable($key);
    $name = ucfirst(DAYS_FULL[(int) $d->format('w')]) . ', ' . $d->format('j') . '. ' . mb_strtolower(MONTHS_FULL[(int) $d->format('n')]);
    return $key === $todayS ? ['Danas · ' . $name, 'green'] : ($key === $tomorrowS ? ['Sutra · ' . $name, 'blue'] : [$name, '']);
};
$first = $days ? reset($days)[0] : null;
?>
<section class="hero">
    <div class="hero-top">
        <div>
            <div class="hero-label">Montaže · ove nedelje</div>
            <div class="hero-big"><?= (int) $n['nedelja'] ?><small><?= $n['nedelja'] === 1 ? 'montaža' : 'montaža' ?></small></div>
            <div class="hero-sub"><?= e(week_label(week_monday(today()))) ?> · zakazano ukupno <?= (int) $n['ukupno'] ?></div>
        </div>
    </div>
    <div class="hero-row">
        <div class="hero-stat green"><div class="hero-label">Danas</div><strong><?= (int) $n['danas'] ?></strong><span><?= e(date('j.n.')) ?></span></div>
        <div class="hero-stat blue"><div class="hero-label">Sutra</div><strong><?= (int) $n['sutra'] ?></strong><span><?= e(today()->modify('+1 day')->format('j.n.')) ?></span></div>
        <div class="hero-stat red"><div class="hero-label">Kasni</div><strong><?= (int) $n['kasni'] ?></strong><span>datum prošao</span></div>
        <div class="hero-stat"><div class="hero-label">Bez datuma</div><strong><?= count($noDate) ?></strong><span>čeka raspored</span></div>
    </div>
</section>

<!--tabs-->

<?php if (!$days && !$noDate): ?>
    <div class="empty"><?= icon('plan', 32) ?><p>Nema zakazanih montaža.</p></div>
<?php endif; ?>

<?php foreach ($days as $key => $list): [$title, $cls] = $dayTitle($key); ?>
    <div class="list-head"><h2 class="<?= $cls ?>"><?= e($title) ?> <small>(<?= count($list) ?>)</small></h2></div>
    <div class="rows">
        <?php foreach ($list as $b): $p = $b['p']; [$line, $scls] = status_line($b); $tel = tel_url($p); $map = maps_url($p); ?>
            <div class="row-card b-<?= project_color($b) ?>">
                <div class="row-main">
                    <a class="name row-link" href="<?= e(url('projekat', ['id' => $p['id']])) ?>"><?= e($p['customer_name']) ?><?= $p['type'] === 'reklamacija' ? '<span class="chip violet">Reklamacija</span>' : '' ?></a>
                    <div class="sub"><?= e(address_text($p) ?: 'adresa nije upisana') ?><?= $p['phone'] ? ' · ' . e($p['phone']) : '' ?></div>
                    <div class="chips"><span class="status <?= e($scls) ?>"><i></i><?= e($line) ?></span></div>
                    <div class="row-actions">
                        <?php if ($tel): ?><a class="btn sm call" href="<?= e($tel) ?>"><?= icon('phone', 16) ?>Pozovi</a><?php endif; ?>
                        <?php if ($map): ?><a class="btn sm nav" href="<?= e($map) ?>" target="_blank" rel="noopener"><?= icon('nav', 16) ?>Navigacija</a><?php endif; ?>
                        <?php if ($b['nalog']): ?><a class="btn sm" href="<?= e(file_url($b['nalog'])) ?>" target="_blank" rel="noopener"><?= icon('file', 16) ?>Nalog</a><?php endif; ?>
                    </div>
                </div>
                <div class="row-side"><?= when_block($b) ?></div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>

<?php if ($noDate): ?>
    <div class="list-head"><h2>Bez datuma <small>(<?= count($noDate) ?>)</small></h2></div>
    <div class="list">
        <?php foreach ($noDate as $b): $p = $b['p']; [$line, $scls] = status_line($b); ?>
            <a class="list-row" href="<?= e(url('projekat', ['id' => $p['id']])) ?>#montaza">
                <span><strong><?= e($p['customer_name']) ?></strong> <span class="muted"><?= e($p['city']) ?></span><br><span class="status <?= e($scls) ?>" style="margin-top:6px"><i></i><?= e($line) ?></span></span>
                <?php if ($isOwner): ?><span class="btn sm">Odredi dan</span><?php else: ?><?= icon('chevron') ?><?php endif; ?>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

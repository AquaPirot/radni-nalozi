<?php /** @var array $user @var string $f @var array $filters @var array $counts @var string $search @var array $list @var ?array $next @var int $noDate @var string $monthLabel */
$isOwner = $user['role'] === 'vlasnik';
?>
<section class="hero">
    <div class="hero-top">
        <div>
            <div class="hero-label">Aktivni projekti · <?= e($monthLabel) ?></div>
            <div class="hero-big"><?= (int) $counts['aktivni'] ?><small><?= $counts['aktivni'] === 1 ? 'projekat' : 'projekata' ?></small></div>
            <div class="hero-sub"><?= (int) $counts['reklamacije'] ?> reklamacija · <?= (int) $counts['zavrseni'] ?> završeno ukupno</div>
        </div>
        <?php if ($isOwner): ?>
            <div class="hero-side"><a class="btn on-dark green" href="<?= e(url('novi')) ?>"><?= icon('plus', 18) ?>Novi projekat</a></div>
        <?php endif; ?>
    </div>
    <div class="hero-row">
        <div class="hero-stat"><div class="hero-label">Montaže ove nedelje</div><strong><?= (int) $counts['nedelja'] ?></strong><span><?= e(week_label(week_monday(today()))) ?></span></div>
        <div class="hero-stat green"><div class="hero-label">Spremno za montažu</div><strong><?= (int) $counts['spremno'] ?></strong><span>proizvod gotov</span></div>
        <div class="hero-stat"><div class="hero-label">Bez datuma</div><strong><?= $noDate ?></strong><span>čeka raspored</span></div>
        <?php if ($next): ?>
            <a class="hero-stat right" href="<?= e(url('projekat', ['id' => $next['p']['id']])) ?>"><div class="hero-label">Sledeća montaža</div><strong><?= e(ucfirst(install_when($next['p']))) ?></strong><span><?= e($next['p']['customer_name']) ?><?= $next['p']['city'] ? ' · ' . e($next['p']['city']) : '' ?></span></a>
        <?php endif; ?>
    </div>
</section>

<div class="stats">
    <a class="stat green" href="<?= e(url('projekti', ['f' => 'spremno'])) ?>"><div class="label">Spremno</div><strong><?= (int) $counts['spremno'] ?></strong><span>za montažu</span></a>
    <a class="stat red" href="<?= e(url('projekti', ['f' => 'problem'])) ?>"><div class="label">Zastoj / kasni</div><strong><?= (int) $counts['problem'] ?></strong><span>traži reakciju</span></a>
    <a class="stat orange" href="<?= e(url('projekti', ['f' => 'proizvodnja'])) ?>"><div class="label">U proizvodnji</div><strong><?= (int) $counts['proizvodnja'] ?></strong><span>hala radi</span></a>
    <a class="stat blue" href="<?= e(url('projekti', ['f' => 'nedelja'])) ?>"><div class="label">Ove nedelje</div><strong><?= (int) $counts['nedelja'] ?></strong><span>montaža zakazano</span></a>
</div>

<!--tabs-->

<form id="search-row" class="search-row" method="get" action="<?= e(url()) ?>"<?= $search === '' ? ' hidden' : '' ?>>
    <input type="hidden" name="p" value="projekti">
    <input class="input" type="search" name="q" value="<?= e($search) ?>" placeholder="Kupac, mesto, adresa, telefon" enterkeyhint="search">
    <?php if ($search !== ''): ?><a class="btn" href="<?= e(url('projekti')) ?>">Poništi</a><?php endif; ?>
</form>

<?php if ($search === ''): ?>
<nav class="tabs sub" aria-label="Filter">
    <?php foreach ($filters as $key => $label): ?>
        <a class="<?= $f === $key ? 'on' : '' ?>" href="<?= e(url('projekti', ['f' => $key])) ?>"><?= e($label) ?> <span class="count"><?= (int) $counts[$key] ?></span></a>
    <?php endforeach; ?>
</nav>
<?php endif; ?>

<div class="list-head">
    <h2><?= $search !== '' ? 'Pretraga „' . e($search) . '"' : e($filters[$f]) ?> <small>(<?= count($list) ?>)</small></h2>
    <button class="btn sm" type="button" data-toggle="#search-row"><?= icon('search', 16) ?>Pretraga</button>
</div>

<?php if (!$list): ?>
    <div class="empty"><?= icon('projekti', 32) ?><p><?= $search !== '' ? 'Nema rezultata.' : 'Ovde trenutno nema projekata.' ?></p></div>
<?php else: ?>
    <div class="rows"><?php foreach ($list as $b) { echo project_card($b); } ?></div>
<?php endif; ?>


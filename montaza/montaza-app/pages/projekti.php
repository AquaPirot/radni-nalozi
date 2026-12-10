<?php
declare(strict_types=1);

// Projekti: glavna kartica (aktivni, montaže ove nedelje), 4 kartice sa brojkama, filter, lista.

$f = (string) ($_GET['f'] ?? 'aktivni');
$search = trim((string) ($_GET['q'] ?? ''));
$todayS = today()->format('Y-m-d');
$mon = week_monday(today());
$sunS = $mon->modify('+6 days')->format('Y-m-d');

$active = bundle(q_all("SELECT p.* FROM projects p WHERE p.status = 'aktivan' ORDER BY p.install_date IS NULL, p.install_date, p.install_time IS NULL, p.install_time, p.id"));
$isReady = fn($b) => !$b['stop'] && !install_late($b) && $b['p']['type'] !== 'reklamacija' && ready_for_field($b['items']) && current_item($b['items']);
$isProblem = fn($b) => (bool) $b['stop'] || install_late($b) > 0;
$isWeek = fn($b) => $b['p']['install_date'] && $b['p']['install_date'] >= $todayS && $b['p']['install_date'] <= $sunS;
$isProd = fn($b) => !$isReady($b) && !$isProblem($b) && $b['p']['type'] !== 'reklamacija';

$groups = [
    'aktivni'     => $active,
    'spremno'     => array_filter($active, $isReady),
    'problem'     => array_filter($active, $isProblem),
    'proizvodnja' => array_filter($active, $isProd),
    'nedelja'     => array_filter($active, $isWeek),
    'reklamacije' => array_filter($active, fn($b) => $b['p']['type'] === 'reklamacija'),
];
$filters = ['aktivni' => 'Aktivni', 'spremno' => 'Spremno', 'problem' => 'Zastoj / kasni', 'proizvodnja' => 'U proizvodnji', 'nedelja' => 'Ove nedelje', 'reklamacije' => 'Reklamacije', 'zavrseni' => 'Završeni'];
if (!isset($filters[$f])) {
    $f = 'aktivni';
}

if ($search !== '') {
    $like = '%' . addcslashes($search, '%_\\') . '%';
    $list = bundle(q_all("SELECT p.* FROM projects p WHERE p.status <> 'otkazan' AND (p.customer_name LIKE ? OR p.city LIKE ? OR p.code LIKE ? OR p.address LIKE ? OR p.phone LIKE ?)
                          ORDER BY p.status = 'aktivan' DESC, p.install_date IS NULL, p.install_date LIMIT 200", array_fill(0, 5, $like)));
} elseif ($f === 'zavrseni') {
    $list = bundle(q_all("SELECT p.* FROM projects p WHERE p.status = 'zavrsen' ORDER BY p.completed_at DESC LIMIT 200"));
} else {
    $list = $groups[$f];
}
// Kasne montaže na vrh
if ($f !== 'zavrseni' && $search === '') {
    uasort($list, fn($a, $b) => (install_late($b) <=> install_late($a)) ?: 0);
}

$next = null;
foreach ($active as $b) {
    if ($b['p']['install_date'] && $b['p']['install_date'] >= $todayS && array_filter($b['items'], fn($i) => item_is_field($i['kind']) && $i['status'] !== 'zavrseno')) {
        $next = $b;
        break;
    }
}

view('projekti', [
    'title'    => 'Projekti',
    'tab'      => 'projekti',
    'hero'     => true,
    'user'     => $user,
    'f'        => $f,
    'filters'  => $filters,
    'counts'   => array_map('count', $groups) + ['zavrseni' => (int) q_val("SELECT COUNT(*) FROM projects WHERE status = 'zavrsen'")],
    'search'   => $search,
    'list'     => $list,
    'next'     => $next,
    'noDate'   => count(array_filter($active, fn($b) => !$b['p']['install_date'])),
    'monthLabel' => MONTHS_FULL[(int) date('n')] . ' ' . date('Y'),
]);

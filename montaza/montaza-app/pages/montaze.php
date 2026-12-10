<?php
declare(strict_types=1);

// Montaže: gde i kad — po danima, sa telefonom, adresom, navigacijom i nalogom.

$rows = q_all("SELECT p.* FROM projects p WHERE p.status = 'aktivan'
               AND EXISTS (SELECT 1 FROM project_items i WHERE i.project_id = p.id AND i.kind IN ('montaza','servis','dijagnoza') AND i.status <> 'zavrseno')
               ORDER BY p.install_date IS NULL, p.install_date, p.install_time IS NULL, p.install_time, p.customer_name");
$days = [];
$noDate = [];
$todayS = today()->format('Y-m-d');
$tomorrowS = today()->modify('+1 day')->format('Y-m-d');
$sunS = week_monday(today())->modify('+6 days')->format('Y-m-d');
$n = ['danas' => 0, 'sutra' => 0, 'nedelja' => 0, 'kasni' => 0, 'ukupno' => 0];
foreach (bundle($rows) as $b) {
    $d = $b['p']['install_date'];
    if (!$d) {
        $noDate[] = $b;
        continue;
    }
    $n['ukupno']++;
    $n['kasni'] += $d < $todayS ? 1 : 0;
    $n['danas'] += $d === $todayS ? 1 : 0;
    $n['sutra'] += $d === $tomorrowS ? 1 : 0;
    $n['nedelja'] += $d >= $todayS && $d <= $sunS ? 1 : 0;
    $days[$d < $todayS ? '0000' : $d][] = $b;
}

view('montaze', [
    'title'  => 'Montaže',
    'tab'    => 'montaze',
    'hero'   => true,
    'user'   => $user,
    'days'   => $days,
    'noDate' => $noDate,
    'n'      => $n,
]);

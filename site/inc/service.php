<?php
/** Service detail page. The including file sets $slug. */
require_once __DIR__ . '/layout.php';
if (!isset($slug, SERVICES[$slug])) { http_response_code(404); exit; }
$s = SERVICES[$slug];
page_start($s['name'], $s['intro'], "/services/$slug/");
?>
<section class="wrap split detail">
  <div>
    <p class="crumb"><a href="/services/">Services</a></p>
    <h1><?= e($s['name']) ?></h1>
    <p class="lead"><?= e($s['intro']) ?></p>
    <a class="btn" href="/contact/?service=<?= $slug ?>">Discuss your project <?= icon('arrow-right') ?></a>
  </div>
  <?= photo($s['photo'], '(max-width: 860px) 92vw, 580px', .75, true) ?>
</section>
<section class="tint"><div class="wrap">
  <h2>What we do</h2>
  <div class="parts"><?php foreach ($s['parts'] as [$t, $d]): ?><div><h3><?= e($t) ?></h3><p><?= e($d) ?></p></div><?php endforeach ?></div>
</div></section>
<section class="wrap band">
  <h2>Tools and technologies</h2>
  <dl class="tech"><?php foreach ($s['tech'] as $group => $items): ?><div><dt><?= e($group) ?></dt><dd><?php foreach ($items as $i) echo '<span>', e($i), '</span>' ?></dd></div><?php endforeach ?></dl>
</section>
<section class="wrap band others">
  <h2>Other services</h2>
  <ul><?php foreach (SERVICES as $k => $o): if ($k === $slug) continue; ?><li><a href="/services/<?= $k ?>/"><?= icon($o['icon']) ?><?= e($o['name']) ?></a></li><?php endforeach ?></ul>
</section>
<?php page_end();

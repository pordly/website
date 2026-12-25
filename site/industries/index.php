<?php
require dirname(__DIR__) . '/inc/layout.php';
page_start('Industries', 'Software for education, travel and booking, retail and services, and healthcare from Prodly Softwares.', '/industries/');
page_head('Industries we build for', 'The daily problems differ, so the software should too. These are the fields we focus on. If yours is not here, ask us.');
?>
<div class="wrap band tight rows">
<?php foreach (INDUSTRIES as [$name, $photo, $text, $examples]): ?>
  <section class="split"><?= photo($photo, '(max-width: 860px) 92vw, 580px', .62) ?>
    <div><h2><?= e($name) ?></h2><p><?= e($text) ?></p><p class="eg"><b>For example:</b> <?= e(lcfirst($examples)) ?>.</p></div></section>
<?php endforeach ?>
</div>
<?php page_end();

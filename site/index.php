<?php
require __DIR__ . '/inc/layout.php';
page_start('Custom software, web and mobile apps', 'Prodly Softwares designs, builds and looks after web apps, mobile apps, AI features and integrations, and makes Prodly LMS for tuition classes.', '/');
?>
<section class="hero">
  <?= photo('team', '100vw', .5625, true) ?>
  <div class="wrap"><div class="hero-text">
    <h1>Software that takes work off your desk</h1>
    <p>We design, build and look after web apps, mobile apps and integrations for businesses, from the first sketch to the years after launch.</p>
    <p class="actions"><a class="btn sun" href="/contact/">Start a project</a><a class="btn ghost" href="/services/">See our services</a></p>
  </div></div>
</section>
<section class="wrap split band">
  <?= photo('sketch', '(max-width: 860px) 92vw, 580px', .7) ?>
  <div>
    <h2>We build products, for you and for ourselves</h2>
    <p>Some of our work is made to order. Some of it is our own. Running a product ourselves keeps us honest about what matters: it has to be easy to use, quick to fix and worth its cost.</p>
    <a class="more" href="/about/">How we work <?= icon('arrow-right') ?></a>
  </div>
</section>
<section class="deep"><div class="wrap"><?php product_blocks() ?></div></section>
<section class="tint"><div class="wrap">
  <div class="mid"><h2>Our work</h2><p>Websites we have built for clients. Open one and look around.</p></div>
  <?php work_cards('h3') ?>
  <p class="work-more"><a class="more" href="/portfolio/">See our portfolio <?= icon('arrow-right') ?></a></p>
</div></section>
<section class="wrap band">
  <div class="mid"><h2>Turn your idea into working software</h2><p>Take one service or the whole job, from design to support.</p></div>
  <?php service_cards() ?>
</section>
<section class="tint"><div class="wrap">
  <div class="mid"><h2>From first call to launch</h2><p>Four steps, and you know where you are in each one.</p></div>
  <?php steps() ?>
</div></section>
<section class="wrap band">
  <div class="mid"><h2>Industries we build for</h2></div>
  <ul class="tiles"><?php foreach (INDUSTRIES as [$name, $photo]): ?>
    <li><a href="/industries/"><?= photo($photo, '(max-width: 600px) 92vw, 290px', 1.1) ?><span><?= e($name) ?></span></a></li>
  <?php endforeach ?></ul>
</section>
<?php page_end();

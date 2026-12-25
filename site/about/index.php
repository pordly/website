<?php
require dirname(__DIR__) . '/inc/layout.php';
page_start('About us', 'Prodly Softwares builds custom software for businesses and runs its own products, including Prodly LMS.', '/about/');
?>
<section class="wrap split detail">
  <div>
    <h1>We make software people are glad to use</h1>
    <p class="lead">Prodly Softwares builds custom web and mobile applications, and runs products of its own.</p>
    <p>Our product Prodly LMS helps tuition classes take fees, mark attendance and hold exams from a phone. We bring what we learn from it to every client project.</p>
  </div>
  <?= photo('team', '(max-width: 860px) 92vw, 580px', .75, true) ?>
</section>
<section class="tint"><div class="wrap">
  <h2>What you can expect from us</h2>
  <div class="parts">
    <div><h3>Plain language</h3><p>We explain choices and costs without jargon, and put what we agreed in writing.</p></div>
    <div><h3>Working software early</h3><p>You use the real thing while it is being built, so surprises come early and small.</p></div>
    <div><h3>Your work stays yours</h3><p>When a custom project is paid for, you get the code, the designs and the accounts.</p></div>
    <div><h3>Care after launch</h3><p>We stay available for fixes, updates and the next idea.</p></div>
  </div>
</div></section>
<section class="wrap band"><div class="mid"><h2>From first call to launch</h2></div><?php steps() ?></section>
<?php page_end();

<?php
require dirname(__DIR__) . '/inc/layout.php';
page_start('Portfolio', 'Websites built by Prodly Softwares for clients, including Sri Lanka Tour Gate, CIGS GemLab and Wonderway Travels.', '/portfolio/');
page_head('Our work', 'Websites we have built for clients. Open one and look around.');
?>
<section class="wrap band tight"><?php work_cards() ?></section>
<?php page_end();

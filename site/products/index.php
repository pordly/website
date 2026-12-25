<?php
require dirname(__DIR__) . '/inc/layout.php';
page_start('Products', 'Software made and run by Prodly Softwares, including Prodly LMS for tuition classes and institutes.', '/products/');
page_head('Our products', 'Software we make and run ourselves. Sign up and start using it today.');
?>
<section class="deep"><div class="wrap"><?php product_blocks() ?></div></section>
<?php page_end();

<?php
require dirname(__DIR__) . '/inc/layout.php';
page_start('Services', 'AI-powered apps, API integrations, UX design, full stack and mobile development, cloud, testing and support from Prodly Softwares.', '/services/');
page_head('Turn your idea into working software', 'Eight services that cover a product from the first sketch to daily support. Take one, or let us handle all of it.');
?>
<section class="wrap band tight"><h2 class="sr">Our services</h2><?php service_cards() ?></section>
<section class="tint"><div class="wrap"><div class="mid"><h2>How a project runs</h2></div><?php steps() ?></div></section>
<section class="deep"><div class="wrap"><?php product_blocks() ?></div></section>
<?php page_end();

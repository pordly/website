<?php
require_once __DIR__ . '/data.php';

function cfg(string $key)
{
    static $c;
    $c ??= require __DIR__ . '/config.php';
    return $c[$key] ?? '';
}

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

/** Link to a file in /assets, with its change time so browsers pick up new versions. */
function asset(string $path): string
{
    $t = @filemtime(dirname(__DIR__) . '/assets/' . $path);
    return '/assets/' . $path . ($t ? '?v=' . $t : '');
}

function icon(string $name): string
{
    return '<svg class="icon" aria-hidden="true"><use href="' . asset('img/icons.svg') . '#' . $name . '"/></svg>';
}

/** Phone numbers as links. The one on WhatsApp also gets a chat link. */
function phone_links(): array
{
    $out = [];
    foreach (cfg('phones') ?: [] as $shown => $dial) {
        $link = '<a href="tel:' . e($dial) . '">' . e($shown) . '</a>';
        if ($dial === cfg('whatsapp')) {
            $link .= ' <a class="wa" href="https://wa.me/' . preg_replace('/\D/', '', $dial) . '" target="_blank" rel="noopener">'
                . icon('message-circle') . 'WhatsApp<span class="sr"> (opens in a new tab)</span></a>';
        }
        $out[] = $link;
    }
    return $out;
}

/** Responsive Unsplash photo. $ratio is height divided by width. */
function photo(string $key, string $sizes, float $ratio = .75, bool $first = false): string
{
    [$id, $alt] = PHOTOS[$key];
    $src = fn(int $w) => "https://images.unsplash.com/photo-$id?auto=format&fit=crop&q=70&w=$w&h=" . round($w * $ratio);
    $set = implode(', ', array_map(fn($w) => $src($w) . " {$w}w", [480, 800, 1200, 1800]));
    return '<img src="' . e($src(800)) . '" srcset="' . e($set) . '" sizes="' . $sizes . '" width="800" height="' . round(800 * $ratio)
        . '" style="aspect-ratio:' . round(1 / $ratio, 4) . ';object-fit:cover" alt="' . e($alt) . '" ' . ($first ? 'fetchpriority="high"' : 'loading="lazy"') . '>';
}

function page_start(string $title, string $description, string $path): void
{
    $name = cfg('name');
    $full = $path === '/' ? "$name | $title" : "$title | $name";
    $nav = [['/industries/', 'Industries'], ['/portfolio/', 'Portfolio'], ['/about/', 'About us']];
    $on = fn(string $p) => str_starts_with($path, $p) ? ' aria-current="' . ($path === $p ? 'page' : 'true') . '"' : '';
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($full) ?></title>
<meta name="description" content="<?= e($description) ?>">
<link rel="canonical" href="<?= e(cfg('url') . $path) ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($full) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:url" content="<?= e(cfg('url') . $path) ?>">
<meta name="theme-color" content="#0b6b68">
<link rel="icon" href="/assets/img/logo.svg" type="image/svg+xml">
<link rel="preconnect" href="https://images.unsplash.com">
<link rel="preload" href="/assets/fonts/figtree.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= asset('css/site.css') ?>">
<script src="<?= asset('js/site.js') ?>" defer></script>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="top">
  <div class="wrap bar">
    <a class="logo" href="/" aria-label="<?= e($name) ?>, home"><img src="/assets/img/logo.svg" width="36" height="36" alt=""><span>Prodly <b>Softwares</b></span></a>
    <button class="burger" type="button" aria-expanded="false" aria-controls="nav"><?= icon('menu') ?><span class="sr">Menu</span></button>
    <nav id="nav" aria-label="Main">
      <a href="/services/"<?= $on('/services/') ?>>Services</a>
      <div class="drop">
        <button type="button" aria-expanded="false" aria-controls="products-menu">Products <?= icon('chevron-down') ?></button>
        <div class="menu" id="products-menu">
          <?php foreach (PRODUCTS as $p): ?>
          <a href="<?= e($p['url']) ?>" target="_blank" rel="noopener"><?= e($p['name']) ?> <?= icon('arrow-up-right') ?><span class="sr">(opens in a new tab)</span></a>
          <?php endforeach ?>
          <a href="/products/"<?= $on('/products/') ?>>All products</a>
        </div>
      </div>
      <?php foreach ($nav as [$href, $label]): ?>
      <a href="<?= $href ?>"<?= $on($href) ?>><?= $label ?></a>
      <?php endforeach ?>
      <a class="btn line" href="/contact/"<?= $on('/contact/') ?>>Let’s talk</a>
    </nav>
  </div>
</header>
<main id="main">
<?php
}

function page_head(string $title, string $text): void
{
    echo '<section class="head"><div class="wrap"><h1>', e($title), '</h1><p>', e($text), '</p></div></section>';
}

function service_cards(): void
{
    echo '<ul class="cards">';
    foreach (SERVICES as $slug => $s) {
        echo '<li class="card">', icon($s['icon']), '<h3><a href="/services/', $slug, '/">', e($s['name']), '</a></h3><p>', e($s['tags']), '</p></li>';
    }
    echo '</ul>';
}

function product_blocks(string $h = 'h2'): void
{
    foreach (PRODUCTS as $p): ?>
<article class="product">
  <div class="product-text">
    <p class="label"><?= e($p['name']) ?></p>
    <<?= $h ?>><?= e($p['title']) ?></<?= $h ?>>
    <p><?= e($p['text']) ?></p>
    <ul class="ticks"><?php foreach ($p['points'] as $t) echo '<li>', icon('check'), e($t), '</li>' ?></ul>
    <p><a class="btn sun" href="<?= e($p['url']) ?>" target="_blank" rel="noopener">Open <?= e($p['name']) ?> <?= icon('arrow-up-right') ?><span class="sr">(opens in a new tab)</span></a></p>
    <p class="small"><?= e($p['note']) ?></p>
  </div>
  <div class="shots">
    <img class="desk" src="<?= asset('img/' . $p['desktop']) ?>" width="1280" height="860" loading="lazy" alt="<?= e($p['name']) ?> on a computer: students, fees, attendance and the next classes">
    <img class="phone" src="<?= asset('img/' . $p['phone']) ?>" width="546" height="1092" loading="lazy" alt="<?= e($p['name']) ?> on a student’s phone: the fee to pay and the next classes">
  </div>
</article>
<?php endforeach;
}

function work_cards(string $h = 'h2'): void
{
    echo '<ul class="work">';
    foreach (WORK as $w): ?>
<li class="card">
  <img src="<?= asset('img/' . $w['image']) ?>" width="1200" height="648" loading="lazy" alt="Home page of the <?= e($w['name']) ?> website">
  <div>
    <p class="label"><?= e($w['label']) ?></p>
    <<?= $h ?>><a href="<?= e($w['url']) ?>" target="_blank" rel="noopener"><?= e($w['name']) ?> <?= icon('arrow-up-right') ?><span class="sr">(opens in a new tab)</span></a></<?= $h ?>>
    <p><?= e($w['text']) ?></p>
  </div>
</li>
<?php endforeach;
    echo '</ul>';
}

function steps(): void
{
    echo '<ol class="steps">';
    foreach (STEPS as [$t, $d]) echo '<li><h3>', e($t), '</h3><p>', e($d), '</p></li>';
    echo '</ol>';
}

function page_end(bool $cta = true): void
{
    $email = cfg('email'); $address = cfg('address');
    $social = array_filter(cfg('social'));
    if ($cta): ?>
<section class="cta">
  <div class="wrap">
    <div><h2>Have you got an idea?</h2><p>Tell us what you want to build or fix. We will reply with questions, a plan and a price.</p></div>
    <a class="btn dark" href="/contact/">Talk to us <?= icon('arrow-right') ?></a>
  </div>
</section>
<?php endif ?>
</main>
<footer class="foot">
  <div class="wrap cols">
    <div>
      <p class="logo"><img src="/assets/img/logo.svg" width="36" height="36" alt=""><span>Prodly <b>Softwares</b></span></p>
      <p>Custom software, and products of our own.</p>
      <?php if ($email): ?><p><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p><?php endif ?>
      <?php foreach (phone_links() as $link): ?><p><?= $link ?></p><?php endforeach ?>
      <?php if ($address): ?><p><?= e($address) ?></p><?php endif ?>
      <?php if ($social): ?><p class="social"><?php foreach ($social as $n => $u): ?><a href="<?= e($u) ?>" target="_blank" rel="noopener"><?= e($n) ?></a><?php endforeach ?></p><?php endif ?>
    </div>
    <nav class="wide" aria-label="Services"><h2>Our services</h2><ul>
      <?php foreach (SERVICES as $slug => $s): ?><li><a href="/services/<?= $slug ?>/"><?= e($s['name']) ?></a></li><?php endforeach ?>
    </ul></nav>
    <nav aria-label="Products"><h2>Products</h2><ul>
      <?php foreach (PRODUCTS as $p): ?><li><a href="<?= e($p['url']) ?>" target="_blank" rel="noopener"><?= e($p['name']) ?> <?= icon('arrow-up-right') ?><span class="sr">(opens in a new tab)</span></a></li><?php endforeach ?>
    </ul></nav>
    <nav aria-label="Company"><h2>Company</h2><ul>
      <li><a href="/services/">Services</a></li><li><a href="/industries/">Industries</a></li><li><a href="/portfolio/">Portfolio</a></li><li><a href="/about/">About us</a></li><li><a href="/contact/">Contact</a></li>
    </ul></nav>
  </div>
  <p class="wrap legal">© <?= date('Y') ?> <?= e(cfg('name')) ?></p>
</footer>
</body>
</html>
<?php
}

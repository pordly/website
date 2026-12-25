<?php
require dirname(__DIR__) . '/inc/layout.php';

$in = ['name' => '', 'email' => '', 'phone' => '', 'service' => '', 'message' => ''];
$errors = [];
$failed = '';
$sent = isset($_GET['sent']);

$asked = $_GET['service'] ?? '';
if (is_string($asked) && isset(SERVICES[$asked])) $in['service'] = $asked;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($in as $k => $_) {
        $v = $_POST[$k] ?? '';
        $v = is_string($v) ? trim($v) : '';
        // One-line fields must stay on one line, so they cannot add mail headers.
        $in[$k] = $k === 'message' ? $v : trim(preg_replace('/[\x00-\x1F\x7F]+/', ' ', $v));
    }
    if ($in['name'] === '' || strlen($in['name']) > 200) $errors['name'] = 'Enter your name.';
    if (!filter_var($in['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter an email address we can reply to, like name@example.com.';
    if (strlen($in['phone']) > 40) $errors['phone'] = 'Enter a shorter phone number.';
    if ($in['message'] === '') $errors['message'] = 'Tell us a little about your project.';
    elseif (strlen($in['message']) > 10000) $errors['message'] = 'Shorten your message. You can send the details later by email.';
    if ($in['service'] !== '' && !isset(SERVICES[$in['service']])) $in['service'] = '';

    if (!$errors) {
        // "website" is hidden from people. Only bots fill it in, so their message is dropped.
        $bot = !empty($_POST['website']);
        $body = "Name: {$in['name']}\nEmail: {$in['email']}\nPhone: " . ($in['phone'] ?: '-')
            . "\nService: " . (SERVICES[$in['service']]['name'] ?? '-') . "\n\n{$in['message']}\n";
        $ok = $bot || (cfg('email') && mail(
            cfg('email'),
            '=?UTF-8?B?' . base64_encode('Website enquiry from ' . mb_substr($in['name'], 0, 60)) . '?=',
            $body,
            ['From' => cfg('mail_from'), 'Reply-To' => $in['email'], 'Content-Type' => 'text/plain; charset=UTF-8']
        ));
        if ($ok) {
            header('Location: /contact/?sent=1', true, 303);
            exit;
        }
        $failed = cfg('email')
            ? 'Your message could not be sent. Please email us at ' . cfg('email') . '.'
            : 'Your message could not be sent. Please try again later.';
    }
}

$err = fn(string $k) => isset($errors[$k]) ? '<span class="err" id="' . $k . '-err">' . e($errors[$k]) . '</span>' : '';
$attr = fn(string $k) => isset($errors[$k]) ? ' aria-invalid="true" aria-describedby="' . $k . '-err"' : '';

page_start('Contact us', 'Tell Prodly Softwares what you want to build or fix, and get a plan and a price.', '/contact/');
?>
<section class="wrap split contact">
  <div>
    <h1>Let’s talk about your project</h1>
    <p class="lead">A few lines are enough. Tell us what you need and who will use it, and we will take it from there.</p>
    <?php if ($m = cfg('email')): ?><p class="way"><?= icon('mail') ?><a href="mailto:<?= e($m) ?>"><?= e($m) ?></a></p><?php endif ?>
    <?php if ($p = cfg('phone')): ?><p class="way"><?= icon('phone') ?><a href="tel:<?= e(preg_replace('/[^+\d]/', '', $p)) ?>"><?= e($p) ?></a></p><?php endif ?>
    <?php if ($w = cfg('whatsapp')): ?><p class="way"><?= icon('message-circle') ?><a href="https://wa.me/<?= e(preg_replace('/\D/', '', $w)) ?>" target="_blank" rel="noopener">Message us on WhatsApp</a></p><?php endif ?>
    <?php if ($a = cfg('address')): ?><p class="way"><?= icon('map-pin') ?><?= e($a) ?></p><?php endif ?>
    <?= photo('touch', '(max-width: 860px) 92vw, 480px', .62) ?>
  </div>
  <?php if ($sent): ?>
  <div class="panel" role="status"><h2>Thank you. Your message is on its way.</h2><p>We will reply by email.</p><p><a class="more" href="/">Back to the home page</a></p></div>
  <?php else: ?>
  <form class="panel" method="post" action="/contact/" novalidate>
    <h2>Send us a message</h2>
    <?php if ($failed): ?><p class="err" role="alert"><?= e($failed) ?></p><?php elseif ($errors): ?><p class="err" role="alert">Please check the fields marked below.</p><?php endif ?>
    <label for="name">Your name</label><input id="name" name="name" autocomplete="name" required value="<?= e($in['name']) ?>"<?= $attr('name') ?>><?= $err('name') ?>
    <label for="email">Email</label><input id="email" name="email" type="email" autocomplete="email" required value="<?= e($in['email']) ?>"<?= $attr('email') ?>><?= $err('email') ?>
    <label for="phone">Phone (optional)</label><input id="phone" name="phone" type="tel" autocomplete="tel" value="<?= e($in['phone']) ?>"<?= $attr('phone') ?>><?= $err('phone') ?>
    <label for="service">What do you need? (optional)</label>
    <select id="service" name="service"><option value="">Not sure yet</option><?php foreach (SERVICES as $k => $s): ?><option value="<?= $k ?>"<?= $k === $in['service'] ? ' selected' : '' ?>><?= e($s['name']) ?></option><?php endforeach ?></select>
    <label for="message">Your project</label><textarea id="message" name="message" rows="6" required<?= $attr('message') ?>><?= e($in['message']) ?></textarea><?= $err('message') ?>
    <div class="hp" aria-hidden="true"><label for="website">Leave this empty</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
    <button class="btn" type="submit">Send message</button>
    <p class="small">We use your details only to reply to you.</p>
  </form>
  <?php endif ?>
</section>
<?php page_end(false);

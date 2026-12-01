<?php
declare(strict_types=1);
$lang = (($_GET['lang'] ?? '') === 'en') ? 'en' : 'ar';
$ar = $lang === 'ar';
$dir = __DIR__ . '/assets/gallery';
$webDir = 'assets/gallery';
$files = [];
if (is_dir($dir)) {
  foreach (scandir($dir) ?: [] as $file) {
    if ($file === '.' || $file === '..') continue;
    if (preg_match('/\.(jpe?g|png|webp|gif)$/i', $file) && is_file($dir . '/' . $file)) $files[] = $file;
  }
}
function h(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function caption(string $filename): string {
  $name = pathinfo($filename, PATHINFO_FILENAME);
  return trim(preg_replace('/[-_]+/', ' ', $name)) ?: 'Artwork';
}
// Quotes and a short story shown under the gallery. Edit freely (both languages).
$story = [
  'ar' => 'من قناة رسم بدأتها عام 2018 إلى بناء أنظمة ويب متكاملة اليوم، تجمع هذه المساحة شغفي بالكود والفنّ في مكان واحد: رسوماتي، لحظاتي، وأفكاري التي لا تجد لها مكاناً في سطر كود.',
  'en' => 'From a drawing channel I started in 2018 to building full web systems today, this space brings my love for code and art together: my sketches, little moments, and the ideas that never fit into a line of code.',
];
$quotes = [
  ['ar' => 'الكود مثل الرسم: التفاصيل الصغيرة هي ما يجعل العمل ينبض.', 'en' => 'Code is like drawing: the small details are what make it come alive.'],
  ['ar' => 'أكتب لأفهم، وأرسم لأتنفّس.', 'en' => 'I code to understand, and I draw to breathe.'],
  ['ar' => 'كل مشروع رسمة جديدة تبدأ بخطٍّ واحد.', 'en' => 'Every project is a new sketch that starts with a single line.'],
];
?>
<!doctype html>
<html lang="<?= $lang ?>" dir="<?= $ar ? 'rtl' : 'ltr' ?>">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="theme-color" content="#080611">
  <title><?= $ar ? 'المعرض الإبداعي | حسن شحادة' : 'Creative Gallery | Hasan Shhade' ?></title>
  <link rel="stylesheet" href="assets/style.css?v=<?= @filemtime(__DIR__ . '/assets/style.css') ?: 1 ?>">
  <link rel="stylesheet" href="assets/gallery.css?v=<?= @filemtime(__DIR__ . '/assets/gallery.css') ?: 1 ?>">
</head>
<body>
  <div class="blob b1" aria-hidden="true"></div><div class="blob b2" aria-hidden="true"></div>
  <header class="nav"><div class="wrap nav-in">
    <a class="logo gt" href="index.php">Hasan&lt;/&gt;</a>
    <nav><a href="index.php#work"><?= $ar ? 'المشاريع' : 'Projects' ?></a><a class="lang" href="?lang=<?= $ar ? 'en' : 'ar' ?>"><?= $ar ? 'English' : 'العربية' ?></a></nav>
  </div></header>
  <main class="wrap gallery-main">
    <p class="chip"><i></i><?= $ar ? 'مساحة شخصية للإبداع والتجارب' : 'A personal space for creativity and experiments' ?></p>
    <h1><span class="pre"><?= $ar ? 'ما وراء' : 'Beyond' ?></span><span class="gt gallery-title"><?= $ar ? 'الكود والشاشات' : 'Code & Screens' ?></span></h1>
    <p class="gallery-intro"><?= $ar ? 'رسوماتي، لقطات من يومياتي، أفكار بصرية وتجارب صغيرة أحبّ مشاركتها.' : 'My drawings, little moments, visual ideas, and small experiments I love to share.' ?></p>

    <?php if ($files): ?>
      <section class="gallery-grid" aria-label="<?= $ar ? 'معرض الصور' : 'Gallery' ?>">
        <?php foreach ($files as $file): $src = h($webDir . '/' . rawurlencode($file)); ?>
          <figure class="gallery-card glass">
            <a class="gallery-image" href="<?= $src ?>" data-full="<?= $src ?>" data-caption="<?= h(caption($file)) ?>">
              <img src="<?= $src ?>" alt="<?= h(caption($file)) ?>" loading="lazy">
              <span class="gallery-zoom" aria-hidden="true">+</span>
            </a>
            <!-- <figcaption><?= h(caption($file)) ?></figcaption> -->
          </figure>
        <?php endforeach; ?>
      </section>
    <?php else: ?>
      <section class="gallery-empty glass"><span class="empty-mark">✦</span><h2><?= $ar ? 'مساحة بانتظار لمستك' : 'Waiting for your touch' ?></h2><p><?= $ar ? 'ما في صور مضافة حالياً. أول ما ترفع رسوماتك أو صور يومياتك إلى مجلد assets/gallery رح تظهر هون.' : 'No images yet. Your drawings and everyday moments will appear here as soon as you upload them to assets/gallery.' ?></p></section>
    <?php endif; ?>

    <section class="gallery-words">
      <h2 class="words-title"><?= $ar ? 'كلمات صغيرة' : 'Little words' ?></h2>
      <div class="story-card glass">
        <span class="story-mark" aria-hidden="true">❝</span>
        <p><?= h($ar ? $story['ar'] : $story['en']) ?></p>
      </div>
      <div class="quotes-grid">
        <?php foreach ($quotes as $q): ?>
          <blockquote class="quote-card glass"><p><?= h($ar ? $q['ar'] : $q['en']) ?></p></blockquote>
        <?php endforeach; ?>
      </div>
    </section>

    <a class="btn ghost back-home" href="index.php">← <?= $ar ? 'العودة للموقع' : 'Back to portfolio' ?></a>
  </main>
  <footer class="wrap foot"><span class="gt">Hasan&lt;/&gt;</span><span>© <?= date('Y') ?> Hasan Shhade</span></footer>

  <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="<?= $ar ? 'عارض الصور' : 'Image viewer' ?>" hidden>
    <button class="lb-btn lb-close" type="button" aria-label="<?= $ar ? 'إغلاق' : 'Close' ?>">✕</button>
    <button class="lb-btn lb-prev" type="button" aria-label="<?= $ar ? 'السابق' : 'Previous' ?>">‹</button>
    <button class="lb-btn lb-next" type="button" aria-label="<?= $ar ? 'التالي' : 'Next' ?>">›</button>
    <figure class="lb-stage">
      <img class="lb-img" src="" alt="">
      <figcaption class="lb-cap"></figcaption>
    </figure>
  </div>

  <script>
  (function () {
    var lb = document.getElementById('lightbox');
    if (!lb) return;
    var items = Array.prototype.slice.call(document.querySelectorAll('.gallery-image'));
    if (!items.length) return;
    var img = lb.querySelector('.lb-img');
    var cap = lb.querySelector('.lb-cap');
    var i = 0, last = null;

    function show(n) {
      i = (n + items.length) % items.length;
      var el = items[i];
      img.src = el.getAttribute('data-full');
      img.alt = el.getAttribute('data-caption') || '';
      cap.textContent = el.getAttribute('data-caption') || '';
    }
    function open(n) {
      last = document.activeElement;
      show(n);
      lb.hidden = false;
      requestAnimationFrame(function () { lb.classList.add('on'); });
      document.body.classList.add('lb-lock');
      lb.querySelector('.lb-close').focus();
    }
    function close() {
      lb.classList.remove('on');
      document.body.classList.remove('lb-lock');
      window.setTimeout(function () { lb.hidden = true; img.src = ''; }, 260);
      if (last) last.focus();
    }

    items.forEach(function (el, n) {
      el.addEventListener('click', function (e) { e.preventDefault(); open(n); });
    });
    lb.querySelector('.lb-close').addEventListener('click', close);
    lb.querySelector('.lb-next').addEventListener('click', function () { show(i + 1); });
    lb.querySelector('.lb-prev').addEventListener('click', function () { show(i - 1); });
    lb.addEventListener('click', function (e) { if (e.target === lb) close(); });
    document.addEventListener('keydown', function (e) {
      if (lb.hidden) return;
      if (e.key === 'Escape') close();
      else if (e.key === 'ArrowRight') show(i + 1);
      else if (e.key === 'ArrowLeft') show(i - 1);
    });
  })();
  </script>
</body>
</html>

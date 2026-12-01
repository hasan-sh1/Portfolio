# Hasan Shhade portfolio (PHP 8.0+, bilingual EN/AR, no build step)
1. Edit `config.php` (name, email, links, projects, timeline).
2. Optional: assets/img/me.jpg (440x440), assets/img/<slug>.jpg per project (640x400), assets/Hasan_Shhade_CV.pdf (enables the CV button; note the CV contains your phone number).
3. Upload everything to `htdocs/` on InfinityFree. Make sure `storage/` is writable.
Messages are saved to `storage/messages.jsonl` (blocked from the web) and emailed with mail() when available.

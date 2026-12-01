<?php

declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
$c = require __DIR__ . '/config.php';
$l = (($_POST['lang'] ?? 'en') === 'ar') ? 'ar' : 'en';
$M = [
  'en' => ['method' => 'Method not allowed.', 'session' => 'Session expired. Refresh the page and try again.', 'wait' => 'Wait a few seconds before sending another message.', 'invalid' => 'Check your name, email and message (10+ characters).', 'sent' => 'Message sent. I will reply soon.'],
  'ar' => ['method' => 'الطريقة غير مسموحة.', 'session' => 'انتهت الجلسة. حدّث الصفحة وحاول مرة أخرى.', 'wait' => 'انتظر بضع ثوانٍ قبل إرسال رسالة أخرى.', 'invalid' => 'تحقق من الاسم والبريد والرسالة (10 أحرف على الأقل).', 'sent' => 'تم إرسال رسالتك. سأردّ قريباً.'],
][$l];
function out(bool $ok, string $code, int $status = 200)
{
  global $M;
  http_response_code($status);
  echo json_encode(['ok' => $ok, 'code' => $code, 'message' => $M[$code] ?? $code], JSON_UNESCAPED_UNICODE);
  exit;
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') out(false, 'method', 405);
if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) out(false, 'session', 403);
if (!empty($_POST['website'])) out(true, 'sent'); // honeypot: pretend success
if (time() - (int)($_SESSION['last'] ?? 0) < 30) out(false, 'wait', 429);
$name = trim((string)($_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$msg = trim((string)($_POST['message'] ?? ''));
if ($name === '' || mb_strlen($name) > 80 || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($msg) < 10 || mb_strlen($msg) > 3000)
  out(false, 'invalid', 422);
$_SESSION['last'] = time();
$dir = __DIR__ . '/storage';
if (!is_dir($dir)) mkdir($dir, 0750, true);
file_put_contents($dir . '/messages.jsonl', json_encode(['at' => date('c'), 'name' => $name, 'email' => $email, 'message' => $msg], JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND | LOCK_EX);
$clean = static fn(string $s): string => trim(preg_replace('/[\r\n]+/', ' ', $s));
$host = preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
@mail(
  $c['email'],
  'Portfolio message from ' . $clean($name),
  $msg . "\n\n" . $clean($name) . ' <' . $clean($email) . '>',
  ['From' => 'no-reply@' . $host, 'Reply-To' => $clean($email), 'Content-Type' => 'text/plain; charset=UTF-8']
);
out(true, 'sent');

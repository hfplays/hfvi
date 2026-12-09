<?php
/** @var \Throwable $exception */
/** @var string $title */
/** @var int $statusCode */
/** @var string $message */
$errorId = uniqid('error', true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="robots" content="noindex">
  <title><?= esc($title ?? 'Exception') ?></title>
  <style>
    body { font-family: system-ui, -apple-system, sans-serif; background: #0B0C11; color: #E2E8F0; margin: 0; padding: 2rem; line-height: 1.5; }
    .box { max-width: 960px; margin: 0 auto; background: #141720; border: 1px solid #2A2F3D; border-radius: 10px; padding: 1.5rem 2rem; }
    h1 { color: #F43F5E; margin-top: 0; font-size: 1.4rem; }
    pre { background: #090B0F; padding: 1rem; border-radius: 8px; overflow-x: auto; font-size: 0.85rem; border: 1px solid #1E2430; }
    .meta { color: #94A3B8; font-size: 0.85rem; margin-bottom: 1rem; }
  </style>
</head>
<body>
  <div class="box">
    <h1><?= esc(($title ?? 'Error') . (isset($statusCode) ? ' (' . $statusCode . ')' : '')) ?></h1>
    <p><?= esc($message ?? $exception->getMessage()) ?></p>
    <p class="meta"><?= esc($exception->getFile() . ' at line ' . $exception->getLine()) ?> &middot; Ref <?= esc($errorId) ?></p>
    <pre><?= esc($exception->getTraceAsString()) ?></pre>
  </div>
</body>
</html>

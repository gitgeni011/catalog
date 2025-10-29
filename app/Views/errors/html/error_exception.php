<?php
/**
 * Minimal error view to avoid "The error view file was not specified" message
 * Shows a simple error title and message. Suitable for development.
 */
$title = $title ?? 'Terjadi Kesalahan';
$message = $message ?? '';
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?></title>
    <style>body{font-family:Arial,Helvetica,sans-serif;background:#fff;color:#222;padding:24px}pre{background:#f8f8f8;padding:12px;border:1px solid #eee;overflow:auto}</style>
  </head>
  <body>
    <h1><?= htmlspecialchars($title) ?></h1>
    <p><?= nl2br(htmlspecialchars($message)) ?></p>

    <?php if (isset($exception) && is_object($exception)): ?>
      <h3>Exception</h3>
      <pre><?= htmlspecialchars((string) $exception) ?></pre>
    <?php endif; ?>
  </body>
</html>

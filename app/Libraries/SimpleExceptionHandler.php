<?php
namespace App\Libraries;

use CodeIgniter\Debug\ExceptionHandlerInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

/**
 * Minimal exception handler that always outputs a simple HTML page
 * with exception details when display_errors is enabled. This avoids
 * the "The error view file was not specified" message and gives
 * immediate feedback for debugging in development environments.
 */
class SimpleExceptionHandler implements ExceptionHandlerInterface
{
    public function handle(Throwable $exception, RequestInterface $request, ResponseInterface $response, int $statusCode, int $exitCode): void
    {
        // Try to set HTTP status if possible
        if (! headers_sent()) {
            @header(sprintf('HTTP/1.1 %s', $statusCode), true, $statusCode);
        }

        $display = in_array(strtolower(ini_get('display_errors')), ['1', 'true', 'on', 'yes'], true);

        if (! $display) {
            echo '<h1>Terjadi Kesalahan</h1>';
            echo '<p>Silakan periksa log server untuk detail.</p>';
            exit($exitCode);
        }

        // Development: show full details
        $message = htmlspecialchars($exception->getMessage());
        $file    = htmlspecialchars($exception->getFile());
        $line    = (int) $exception->getLine();
        $trace   = nl2br(htmlspecialchars((string) $exception));

        echo '<!doctype html><html><head><meta charset="utf-8"><title>Exception</title>';
        echo '<style>body{font-family:Arial,Helvetica,sans-serif;padding:20px;background:#fff;color:#111}pre{background:#f8f8f8;padding:12px;border:1px solid #eee;overflow:auto}</style>';
        echo '</head><body>';
        echo '<h1>' . $message . '</h1>';
        echo '<p><strong>File:</strong> ' . $file . ' <strong>Line:</strong> ' . $line . '</p>';
        echo '<h3>Trace</h3><pre>' . $trace . '</pre>';
        echo '</body></html>';

        exit($exitCode);
    }
}

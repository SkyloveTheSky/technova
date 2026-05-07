<?php

declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * CompareLogger - writes timestamped log entries to logs/technova_compare.log
 * inside the module directory.
 *
 * Log format:
 *   [2025-01-15 14:32:01] [INFO ] action=add id_product=42 customer=guest message=...
 *   [2025-01-15 14:32:02] [ERROR] action=add id_product=0  message=Invalid product
 */
class CompareLogger
{
    public const LEVEL_INFO  = 'INFO ';
    public const LEVEL_WARN  = 'WARN ';
    public const LEVEL_ERROR = 'ERROR';

    /** Absolute path to the log file */
    private string $logFile;

    /** Max log file size before rotation (5 MB) */
    private const MAX_SIZE = 5242880;

    public function __construct()
    {
        $dir = dirname(__FILE__, 2) . DIRECTORY_SEPARATOR . 'logs';

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
            // Prevent direct web access
            file_put_contents($dir . '/index.php', '<?php header("Location: ../../../");');
            file_put_contents($dir . '/.htaccess', "Order Deny,Allow\nDeny from all\n");
        }

        $this->logFile = $dir . DIRECTORY_SEPARATOR . 'technova_compare.log';
    }

    public function info(string $action, array $context = []): void
    {
        $this->write(self::LEVEL_INFO, $action, $context);
    }

    public function warn(string $action, array $context = []): void
    {
        $this->write(self::LEVEL_WARN, $action, $context);
    }

    public function error(string $action, array $context = []): void
    {
        $this->write(self::LEVEL_ERROR, $action, $context);
    }

    private function write(string $level, string $action, array $context): void
    {
        $this->rotate();

        $date    = date('Y-m-d H:i:s');
        $ctx     = Context::getContext();
        $customer = $ctx->customer->isLogged()
            ? 'customer#' . (int) $ctx->customer->id
            : 'guest';

        $parts = ["action={$action}", "user={$customer}"];
        foreach ($context as $k => $v) {
            if (is_array($v)) {
                $v = implode(',', $v);
            }
            $parts[] = "{$k}={$v}";
        }

        $line = "[{$date}] [{$level}] " . implode(' ', $parts) . PHP_EOL;

        @file_put_contents($this->logFile, $line, FILE_APPEND | LOCK_EX);
    }

    /** Rotate log when it exceeds MAX_SIZE */
    private function rotate(): void
    {
        if (!file_exists($this->logFile)) {
            return;
        }
        if (filesize($this->logFile) < self::MAX_SIZE) {
            return;
        }

        $archive = $this->logFile . '.' . date('Ymd-His') . '.bak';
        @rename($this->logFile, $archive);
    }
}

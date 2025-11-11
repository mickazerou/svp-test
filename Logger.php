<?php

/**
 * Logger - Utility class for console logging
 * Provides colorful and structured console output for debugging
 */
class Logger
{
    private static $enabled = true;
    private static $logLevel = 'DEBUG'; // DEBUG, INFO, WARNING, ERROR
    private static $indent = 0;

    // ANSI Color Codes
    const COLOR_RESET = "\033[0m";
    const COLOR_RED = "\033[31m";
    const COLOR_GREEN = "\033[32m";
    const COLOR_YELLOW = "\033[33m";
    const COLOR_BLUE = "\033[34m";
    const COLOR_MAGENTA = "\033[35m";
    const COLOR_CYAN = "\033[36m";
    const COLOR_WHITE = "\033[37m";
    const COLOR_GRAY = "\033[90m";

    const STYLE_BOLD = "\033[1m";
    const STYLE_DIM = "\033[2m";

    /**
     * Enable or disable logging
     */
    public static function setEnabled(bool $enabled): void
    {
        self::$enabled = $enabled;
        self::log('Logger enabled status changed to: ' . ($enabled ? 'ENABLED' : 'DISABLED'), 'INFO');
    }

    /**
     * Set log level
     */
    public static function setLogLevel(string $level): void
    {
        self::$logLevel = strtoupper($level);
        self::log('Log level set to: ' . self::$logLevel, 'INFO');
    }

    /**
     * Increase indentation level
     */
    public static function indent(): void
    {
        self::$indent++;
    }

    /**
     * Decrease indentation level
     */
    public static function outdent(): void
    {
        self::$indent = max(0, self::$indent - 1);
    }

    /**
     * Reset indentation
     */
    public static function resetIndent(): void
    {
        self::$indent = 0;
    }

    /**
     * Main logging method
     */
    public static function log(string $message, string $level = 'DEBUG', array $context = []): void
    {
        if (!self::$enabled) {
            return;
        }

        $levels = ['DEBUG' => 0, 'INFO' => 1, 'WARNING' => 2, 'ERROR' => 3];
        $currentLevel = $levels[self::$logLevel] ?? 0;
        $messageLevel = $levels[strtoupper($level)] ?? 0;

        if ($messageLevel < $currentLevel) {
            return;
        }

        $timestamp = date('Y-m-d H:i:s');
        $color = self::getColorForLevel($level);
        $indent = str_repeat('  ', self::$indent);

        $output = sprintf(
            "%s[%s]%s %s[%s]%s %s%s%s",
            self::COLOR_GRAY,
            $timestamp,
            self::COLOR_RESET,
            $color,
            strtoupper($level),
            self::COLOR_RESET,
            $indent,
            $message,
            self::COLOR_RESET
        );

        echo $output . PHP_EOL;

        // Log context data if provided
        if (!empty($context)) {
            self::indent();
            foreach ($context as $key => $value) {
                self::logData($key, $value);
            }
            self::outdent();
        }
    }

    /**
     * Debug level log
     */
    public static function debug(string $message, array $context = []): void
    {
        self::log($message, 'DEBUG', $context);
    }

    /**
     * Info level log
     */
    public static function info(string $message, array $context = []): void
    {
        self::log($message, 'INFO', $context);
    }

    /**
     * Warning level log
     */
    public static function warning(string $message, array $context = []): void
    {
        self::log($message, 'WARNING', $context);
    }

    /**
     * Error level log
     */
    public static function error(string $message, array $context = []): void
    {
        self::log($message, 'ERROR', $context);
    }

    /**
     * Log a step in a process
     */
    public static function step(string $step, string $description = ''): void
    {
        $message = self::STYLE_BOLD . self::COLOR_CYAN . "➜ STEP: " . self::COLOR_RESET . self::STYLE_BOLD . $step . self::COLOR_RESET;
        if ($description) {
            $message .= self::COLOR_GRAY . " - " . $description . self::COLOR_RESET;
        }
        echo PHP_EOL . $message . PHP_EOL;
    }

    /**
     * Log success message
     */
    public static function success(string $message): void
    {
        $output = sprintf(
            "%s✓ SUCCESS:%s %s",
            self::COLOR_GREEN . self::STYLE_BOLD,
            self::COLOR_RESET,
            $message
        );
        echo $output . PHP_EOL;
    }

    /**
     * Log failure message
     */
    public static function failure(string $message): void
    {
        $output = sprintf(
            "%s✗ FAILURE:%s %s",
            self::COLOR_RED . self::STYLE_BOLD,
            self::COLOR_RESET,
            $message
        );
        echo $output . PHP_EOL;
    }

    /**
     * Log a separator line
     */
    public static function separator(string $char = '=', int $length = 80): void
    {
        echo self::COLOR_GRAY . str_repeat($char, $length) . self::COLOR_RESET . PHP_EOL;
    }

    /**
     * Log a header
     */
    public static function header(string $title): void
    {
        echo PHP_EOL;
        self::separator('=');
        echo self::STYLE_BOLD . self::COLOR_CYAN . strtoupper($title) . self::COLOR_RESET . PHP_EOL;
        self::separator('=');
    }

    /**
     * Log key-value data
     */
    public static function logData(string $key, $value, int $maxLength = 200): void
    {
        $indent = str_repeat('  ', self::$indent);

        if (is_array($value) || is_object($value)) {
            $valueStr = json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            if (strlen($valueStr) > $maxLength) {
                $valueStr = substr($valueStr, 0, $maxLength) . '... (truncated)';
            }
        } else {
            $valueStr = (string) $value;
            if (strlen($valueStr) > $maxLength) {
                $valueStr = substr($valueStr, 0, $maxLength) . '... (truncated)';
            }
        }

        echo sprintf(
            "%s%s%s%s: %s%s%s",
            $indent,
            self::COLOR_YELLOW,
            $key,
            self::COLOR_RESET,
            self::COLOR_WHITE,
            $valueStr,
            self::COLOR_RESET
        ) . PHP_EOL;
    }

    /**
     * Log an array in a formatted way
     */
    public static function logArray(string $title, array $data): void
    {
        self::info($title . ':');
        self::indent();
        foreach ($data as $key => $value) {
            self::logData((string) $key, $value);
        }
        self::outdent();
    }

    /**
     * Log execution time
     */
    public static function logExecutionTime(string $operation, float $startTime): void
    {
        $duration = microtime(true) - $startTime;
        $durationStr = number_format($duration, 4);
        self::info("⏱️  Execution time for '{$operation}': {$durationStr}s");
    }

    /**
     * Get color for log level
     */
    private static function getColorForLevel(string $level): string
    {
        switch (strtoupper($level)) {
            case 'DEBUG':
                return self::COLOR_GRAY;
            case 'INFO':
                return self::COLOR_BLUE;
            case 'WARNING':
                return self::COLOR_YELLOW;
            case 'ERROR':
                return self::COLOR_RED;
            default:
                return self::COLOR_WHITE;
        }
    }

    /**
     * Log a progress indicator
     */
    public static function progress(string $message, int $current, int $total): void
    {
        $percentage = ($current / $total) * 100;
        $bar = str_repeat('█', (int)($percentage / 5));
        $empty = str_repeat('░', 20 - strlen($bar));

        echo sprintf(
            "\r%s[%s%s] %d%% - %s%s",
            self::COLOR_CYAN,
            $bar,
            $empty,
            (int)$percentage,
            $message,
            self::COLOR_RESET
        );

        if ($current >= $total) {
            echo PHP_EOL;
        }
    }
}

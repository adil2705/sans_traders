<?php

class EnvLoader {
    public static function load($path) {
        if (!file_exists($path)) {
            // If .env doesn't exist, we'll try to rely on existing constants or fail gracefully
            // For now, let's just return.
            return;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) {
                continue;
            }

            list($name, $value) = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value);

            if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
                putenv(sprintf('%s=%s', $name, $value));
                $_ENV[$name] = $value;
                $_SERVER[$name] = $value;
            }
        }
    }
}

// Automatically load from parent directory of config
EnvLoader::load(__DIR__ . '/../.env');
?>

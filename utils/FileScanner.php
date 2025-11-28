<?php
namespace Utils;

class FileScanner
{
    public static function scanFolder($path)
    {
        $items = scandir($path);

        foreach ($items as $item) {
            if ($item === "." || $item === "..") continue;

            $full = $path . "/" . $item;

            if (is_dir($full)) {
                echo "<strong>📁 Folder:</strong> $full<br>";
                self::scanFolder($full); // Recursive
            } else {
                echo "📄 File: $full<br>";
            }
        }
    }
}

<?php
$dirPath = realpath(__DIR__ . '/../app/views');
$dir = new RecursiveDirectoryIterator($dirPath);
$ite = new RecursiveIteratorIterator($dir);

foreach($ite as $file) {
    if ($file->isFile() && strtolower($file->getExtension()) === 'php') {
        $path = $file->getRealPath();
        $content = file_get_contents($path);
        
        if (strpos($content, 'Utils::csrfField()') !== false || strpos($content, 'csrf_token') !== false) {
            continue;
        }

        $offset = 0;
        $replaced = false;
        
        while (true) {
            $pos = stripos($content, 'method="POST"', $offset);
            if ($pos === false) {
                 $pos = stripos($content, "method='POST'", $offset);
            }
            if ($pos === false) {
                 $pos = stripos($content, "method=POST", $offset);
            }
            
            if ($pos === false) break;
            
            // Found method post, now find next >
            $endPos = strpos($content, '>', $pos);
            if ($endPos !== false) {
                // Insert CSRF field after >
                $insertion = "\n    <?= Utils::csrfField(); ?>";
                $content = substr_replace($content, $insertion, $endPos + 1, 0);
                $replaced = true;
                $offset = $endPos + strlen($insertion) + 1;
            } else {
                break;
            }
        }
        
        if ($replaced) {
            file_put_contents($path, $content);
            echo "Updated " . basename($path) . "\n";
        }
    }
}
echo "Done.\n";

<?php
/**
 * Global rebranding cleanup.
 * Replaces "ThinkAI Builder" with "ThinkAI Builder" in user-facing files.
 * Replaces "ThinkAI Builder" with "ThinkAI" in namespaces and class names.
 */

$replacements = [
    'ThinkAI Builder Studio' => 'ThinkAI Builder Studio',
    'ThinkAI Builder'        => 'ThinkAI Builder',
];

$technical_replacements = [
    'namespace ThinkAI' => 'namespace ThinkAI',
    'use ThinkAI' => 'use ThinkAI',
    'ThinkAI\\' => 'ThinkAI\\',
];

function rebrandFile($path) {
    $content = file_get_contents($path);
    $oldContent = $content;

    // Technical first
    $content = str_replace(['namespace ThinkAI', 'use ThinkAI', 'ThinkAI\\'], ['namespace ThinkAI', 'use ThinkAI', 'ThinkAI\\'], $content);
    
    // UI/Text
    // We use a more careful approach to avoid double replacing or breaking technical IDs if possible
    // but the user wants a full rebrand.
    $content = str_replace('ThinkAI Builder', 'ThinkAI Builder', $content);
    $content = str_replace('ThinkAI Builder Studio', 'ThinkAI Builder Studio', $content);
    $content = str_replace('ThinkAI Builder', 'ThinkAI Builder', $content);

    if ($content !== $oldContent) {
        file_put_contents($path, $content);
        return true;
    }
    return false;
}

function processDir($dir) {
    if (!is_dir($dir)) return;
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..' || $file === 'vendor' || $file === '.git' || $file === 'assets') continue;
        $path = $dir . DIRECTORY_SEPARATOR . $file;
        if (is_dir($path)) {
            processDir($path);
        } elseif (preg_php_js_css_md($path)) {
            if (rebrandFile($path)) {
                echo "Rebranded: $path\n";
            }
        }
    }
}

function preg_php_js_css_md($path) {
    $ext = pathinfo($path, PATHINFO_EXTENSION);
    return in_array($ext, ['php', 'js', 'css', 'md', 'json', 'html']);
}

echo "Starting global rebrand cleanup...\n";
processDir('.');
echo "Done.\n";

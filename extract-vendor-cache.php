<?php
$project = 'C:/Users/PC/Downloads/pesantren-badridduja-kit/project';
$lock = json_decode(file_get_contents($project.'/composer.lock'), true);
$cache = 'C:/Users/PC/AppData/Local/Composer/files';
function copyDir($src, $dst) {
    if (!is_dir($dst)) mkdir($dst, 0777, true);
    $items = scandir($src);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        $s = $src.'/'.$item; $d = $dst.'/'.$item;
        if (is_dir($s)) copyDir($s, $d); else copy($s, $d);
    }
}
foreach (array_merge($lock['packages'], $lock['packages-dev']) as $package) {
    $name = $package['name'];
    $target = $project.'/vendor/'.$name;
    $folder = $cache.'/'.explode('/', $name)[0].'/'.explode('/', $name)[1];
    if (!is_dir($folder)) { echo "Missing cache: $name\n"; continue; }
    $zips = glob($folder.'/*.zip');
    if (!$zips) { echo "Missing zip: $name\n"; continue; }
    $zipPath = end($zips);
    $tmp = sys_get_temp_dir().'/composer_extract/'.str_replace('/', '_', $name);
    if (is_dir($tmp)) {
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($tmp, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($it as $file) { $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname()); }
        rmdir($tmp);
    }
    @mkdir($tmp, 0777, true);
    $zip = new ZipArchive();
    if ($zip->open($zipPath) !== true) { echo "Bad zip: $name\n"; continue; }
    $zip->extractTo($tmp); $zip->close();
    $entries = array_values(array_filter(scandir($tmp), fn($v) => $v !== '.' && $v !== '..'));
    $source = (count($entries) === 1 && is_dir($tmp.'/'.$entries[0])) ? $tmp.'/'.$entries[0] : $tmp;
    if (is_dir($target)) copyDir($source, $target); else copyDir($source, $target);
    echo "Extracted: $name\n";
}

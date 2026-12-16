<?php
$project = 'C:/Users/PC/Downloads/pesantren-badridduja-kit/project';
$mappings = [
    'App\\' => [$project.'/app'],
    'Database\\Factories\\' => [$project.'/database/factories'],
    'Database\\Seeders\\' => [$project.'/database/seeders'],
];
foreach (glob($project.'/vendor/*/*/composer.json') as $file) {
    $json = json_decode(file_get_contents($file), true);
    $base = dirname($file);
    foreach (($json['autoload']['psr-4'] ?? []) as $prefix => $paths) {
        foreach ((array)$paths as $path) $mappings[$prefix][] = $base.'/'.trim($path,'/');
    }
}
$baseDir = $project;
$out = "<?php\nreturn array(\n";
foreach ($mappings as $prefix => $paths) {
    $out .= "    ".var_export($prefix,true)." => array(";
    $items=[]; foreach($paths as $p){$items[]="'".str_replace("'","\\'",str_replace('\\','/',$p))."'";} 
    $out .= implode(', ', $items)."),\n";
}
$out .= ");\n";
file_put_contents($project.'/vendor/composer/autoload_psr4.php', $out);

$autoload = file_get_contents($project.'/vendor/autoload.php');
if ($autoload === false) {
    file_put_contents($project.'/vendor/autoload.php', "<?php\nrequire_once __DIR__.'/composer/autoload_real.php';\nreturn ComposerAutoloaderInit::getLoader();\n");
}

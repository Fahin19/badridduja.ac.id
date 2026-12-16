<?php
$descriptors = [
    0 => ['pipe', 'r'],
    1 => ['pipe', 'w'],
    2 => ['pipe', 'w'],
];
$process = proc_open(['C:\\Program Files\\Git\\cmd\\git.exe', '--version'], $descriptors, $pipes);
var_dump(is_resource($process));
if (is_resource($process)) {
    echo stream_get_contents($pipes[1]);
    echo stream_get_contents($pipes[2]);
    fclose($pipes[0]); fclose($pipes[1]); fclose($pipes[2]); proc_close($process);
}

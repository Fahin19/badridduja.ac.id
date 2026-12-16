<?php
$descriptors = [0 => ['pipe','r'],1 => ['pipe','w'],2 => ['pipe','w']];
$cmd = ['C:\\Program Files\\7-Zip\\7z.exe','i'];
$p = proc_open($cmd,$descriptors,$pipes);
var_dump(is_resource($p));
if(is_resource($p)){echo stream_get_contents($pipes[1]);echo stream_get_contents($pipes[2]);fclose($pipes[0]);fclose($pipes[1]);fclose($pipes[2]);proc_close($p);}

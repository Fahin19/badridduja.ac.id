<?php
$pipes=[];$p=proc_open('C:\\Tools\\7z.exe i',[1=>['pipe','w'],2=>['pipe','w']],$pipes);var_dump(is_resource($p));if(is_resource($p)){echo stream_get_contents($pipes[1]);echo stream_get_contents($pipes[2]);proc_close($p);}

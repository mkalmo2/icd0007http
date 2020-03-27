<?php

require_once 'socket.php';

$request = "GET /~mkalmo/icd0007/hw5.php?nr=1&userName=alice HTTP/1.1
Host: enos.itcollege.ee

";

print makeWebRequest("enos.itcollege.ee", 80, $request);
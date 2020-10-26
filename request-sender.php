<?php

require_once 'socket.php';

$request = "GET /hw6.php?nr=1&userName=alice HTTP/1.1
Host: mkalmo.xyz

";

print makeWebRequest("mkalmo.xyz", 80, $request);
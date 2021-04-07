<?php

require_once 'socket.php';

$request = "GET / HTTP/1.1
Host: www.neti.ee

";

print makeWebRequest("www.neti.ee", 443, $request);

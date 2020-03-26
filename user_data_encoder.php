<?php

require_once 'user-data.php';

$data = new UserData('alice', 6);

print json_encode($data);

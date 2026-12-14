<?php

require dirname(__DIR__) . '/app/bootstrap.php';

session_destroy();

header("location: /index.php");

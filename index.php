<?php

session_start();

require_once 'vendor/autoload.php';

require_once 'app/core/App.php';
require_once 'app/core/Controller.php';
require_once 'app/helpers/Helper.php';

$app = new App();
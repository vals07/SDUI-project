<?php

require_once __DIR__ . '/consts.php';    //общие конфиги окружения
require_once(__DIR__ . '/../ihome/functions.php');

//==================  bd config  ==================

$bd_host = defined('DB_HOST') ? DB_HOST : '{dbHost}';
$bd_port = defined('DB_PORT') ? DB_PORT : 0;
$bd_db   = defined('DB_NAME') ? DB_NAME : '{dbName}';
$bd_user = defined('DB_USER') ? DB_USER : '{dbUser}';
$bd_pass = defined('DB_PASS') ? DB_PASS : '{dbPass}';


$connection = pg_connect("host=$bd_host port=$bd_port dbname=$bd_db user=$bd_user password=$bd_pass");

?>

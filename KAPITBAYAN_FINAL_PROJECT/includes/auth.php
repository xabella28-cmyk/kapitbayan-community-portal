<?php
require_once __DIR__.'/../config/database.php';require_once __DIR__.'/functions.php';
if(session_status()!==PHP_SESSION_ACTIVE){session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])]);session_start();}
check_csrf();

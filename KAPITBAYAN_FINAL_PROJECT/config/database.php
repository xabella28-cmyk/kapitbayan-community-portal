<?php
declare(strict_types=1);
define('APP_NAME','KapitBayan'); define('BASE_URL','/KAPITBAYAN_FINAL_PROJECT');
define('UPLOAD_DIR',dirname(__DIR__).'/assets/uploads/'); define('MAX_UPLOAD_BYTES',3145728);
$host='127.0.0.1'; $db='kapitbayan_db'; $user='root'; $pass='';
try {$pdo=new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);}
catch(PDOException $e){http_response_code(500);exit('Database unavailable. Import database/kapitbayan_database.sql, then check config/database.php.');}

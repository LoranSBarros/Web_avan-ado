<?php
define('db_host','127.0.0.1');
define('db_name','produtos_db');
define('db_user','root');
define('db_pass','');




function getPDO(){static $pdo=null;if($pdo===null){$dsn="mysql:host=".db_host.";dbname=".db_name.";charset=utf8mb4";try{$pdo=new PDO($dsn,db_user,db_pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);}catch(PDOException $e){die('erro ao conectar ao banco de dados: '.$e->getMessage());}}return $pdo;}

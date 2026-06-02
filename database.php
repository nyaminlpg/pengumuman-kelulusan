<?php

define('DB_HOST','localhost');
define('DB_USER','nyamin_1');
define('DB_PASS','qwerty123');
define('DB_NAME','u1425103_kelulusan');

$db_conn = mysqli_connect(DB_HOST,DB_USER,DB_PASS,DB_NAME);

if(mysqli_connect_errno()){
	echo 'Gagal terhubung ke database: '.mysqli_connect_error();
	exit();
}
?>
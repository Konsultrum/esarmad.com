<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"
$hostname_con_ar = "localhost";
$database_con_ar = "esarmad";
$username_con_ar = "root";
$password_con_ar = "";
$con_ar = mysql_pconnect($hostname_con_ar, $username_con_ar, $password_con_ar) or trigger_error(mysql_error(),E_USER_ERROR); 
?>
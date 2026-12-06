<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"
$hostname_conn3 = "localhost";
$database_conn3 = "esarmad";
$username_conn3 = "root";
$password_conn3 = "";
$conn3 = mysql_pconnect($hostname_conn3, $username_conn3, $password_conn3) or trigger_error(mysql_error(),E_USER_ERROR); 
?>
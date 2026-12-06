<?php

function stats_theme(){
require_once('Connections/conn.php');
	//The header
	aefheader('Board Statistics');
	

	echo '
	<table width="98%" align="center" cellpadding="0" cellspacing="0" >
	<tr>';
	echo '<td valign="top">';
	


echo '</td></tr></table>';
	//The defualt footers
	aeffooter();

}

?>
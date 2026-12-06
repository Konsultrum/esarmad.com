

<?php

function cpu_theme(){
require_once('Connections/conn.php');

global $user, $logged_in, $globals, $AEF_SESS, $theme, $l;
global $categories, $forums, $active, $anonymous, $guests, $mostactive, $mostactive_ever, $inboards, $latest_mem, $active, $activebots, $pm, $onload, $dmenus, $online_today, $recent_posts, $user_groups;

	aefheader('All About CPUs - Intel AMD Cyris Semines and others');	
echo '<table  border="0" cellpadding="0" cellspacing="0" width="98%" align="center" class="topbar3"><tr><td color="#cccccc" >
 &nbsp;&nbsp;&nbsp;
<a href="index.php?act=technology" class="welcome">technology home</a> | 
 <a href="index.php?act=3d" class="welcome">3d graphics</a> | 
 <a href="index.php?act=cpu" class="welcome">cpu</a> | 
 <a href="index.php?act=motherboards" class="welcome">motherboards</a> | 
 <a href="index.php?act=mobiles" class="welcome">moblie phones</a>  
 
</td></tr></table>';	

	echo '
	<table width="98%" align="center" cellpadding="0" cellspacing="0" >
	<tr>';




	echo '<td valign="top"><h4>Sorry! underconstruction</h4>';
	
///////////////////////uper box starts here





///////////////////////////////////////////uper box ends here///////////////

///////////////////////////////////////////lower box starts here///////

///////////////////////////////////////////lower box ends here///////////////
	


	echo '</td></tr></table>';

aeffooter();

}


?>

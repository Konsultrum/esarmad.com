

<?php

function movies_theme(){
require_once('Connections/conn.php');

global $user, $logged_in, $globals, $AEF_SESS, $theme, $l;
global $categories, $forums, $active, $anonymous, $guests, $mostactive, $mostactive_ever, $inboards, $latest_mem, $active, $activebots, $pm, $onload, $dmenus, $online_today, $recent_posts, $user_groups;

	aefheader('One page Tutorials');	
echo '<table  border="0" cellpadding="0" cellspacing="0" width="98%" align="center" class="topbar3"><tr><td color="#cccccc" >
 &nbsp;&nbsp;&nbsp;
<a href="index.php?act=entertainment" class="welcome">home</a> | 
 <a href="index.php?act=games" class="welcome">pc gamming</a> | 
 <a href="index.php?act=cheatbook" class="welcome">cheatbook</a> | 
 <a href="index.php?act=patch" class="welcome">fixes & patches</a> |  
 <a href="index.php?act=movies" class="welcome">online movies</a>  
  
 
 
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

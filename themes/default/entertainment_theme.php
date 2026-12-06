

<?php

function entertainment_theme(){
require_once('Connections/conn.php');

global $user, $logged_in, $globals, $AEF_SESS, $theme, $l;
global $categories, $forums, $active, $anonymous, $guests, $mostactive, $mostactive_ever, $inboards, $latest_mem, $active, $activebots, $pm, $onload, $dmenus, $online_today, $recent_posts, $user_groups;

	aefheader('Online Shopping - '.include('http://www.datafeedfile.com/dffphptitle_search2.php?dffget_affid=5245&'.$_SERVER['QUERY_STRING']));	

	echo '
	<table width="98%" align="center" cellpadding="0" cellspacing="0" >
	<tr>';




	echo '<td valign="top"><br>';
	
 include('http://www.datafeedfile.com/dffphp_script_search_index.php?dffget_affid=5245&dffget_style=1632&dffget_catnum=340&'.$_SERVER['QUERY_STRING']);
	
///////////////////////uper box starts here





///////////////////////////////////////////uper box ends here///////////////

///////////////////////////////////////////lower box starts here///////

///////////////////////////////////////////lower box ends here///////////////
	


	echo '</td></tr></table>';

aeffooter();

}


?>



<?php

function gsearch_theme(){
require_once('Connections/conn.php');

global $user, $logged_in, $globals, $AEF_SESS, $theme, $l;
global $categories, $forums, $active, $anonymous, $guests, $mostactive, $mostactive_ever, $inboards, $latest_mem, $active, $activebots, $pm, $onload, $dmenus, $online_today, $recent_posts, $user_groups;

	aefheader('Search on e-sarmad.com');	


	echo '
	<table width="98%" align="center" cellpadding="0" cellspacing="0" >
	<tr>';
//<div id="googleSearchUnitIframe" ></div>
//var googleSearchIframeName = "googleSearchUnitIframe";
echo '<td valign="top" align="center"><br>
<!-- Google Search Result Snippet Begins -->
<div id="cse-search-results">
</div>
<script type="text/javascript">
var googleSearchIframeName = "cse-search-results";  
var googleSearchFormName = "cse-search-box";  
var googleSearchFrameWidth = 1000;  
var googleSearchDomain = "www.google.com";  
var googleSearchPath = "/cse";</script>
<script type="text/javascript" src="http://www.google.com/afsonline/show_afs_search.js"></script>
<!-- Google Search Result Snippet Ends -->
';
	
///////////////////////uper box starts here





///////////////////////////////////////////uper box ends here///////////////

///////////////////////////////////////////lower box starts here///////

///////////////////////////////////////////lower box ends here///////////////
	


	echo '</td></tr></table>';

aeffooter();

}


?>

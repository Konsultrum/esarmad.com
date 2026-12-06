

<?php

function cheatbook_theme(){
require_once('Connections/conn.php');







global $user, $logged_in, $globals, $AEF_SESS, $theme, $l;
global $categories, $forums, $active, $anonymous, $guests, $mostactive, $mostactive_ever, $inboards, $latest_mem, $active, $activebots, $pm, $onload, $dmenus, $online_today, $recent_posts, $user_groups;



$colname_rscheatdetail = "-1";
if (isset($_GET['cb_id'])) {
  $colname_rscheatdetail = (get_magic_quotes_gpc()) ? $_GET['cb_id'] : addslashes($_GET['cb_id']);
}
mysql_select_db($database_conn, $conn);
$query_rscheatdetail = sprintf("SELECT * FROM cheatbook WHERE cb_id = %s", $colname_rscheatdetail);
$rscheatdetail = mysql_query($query_rscheatdetail, $conn) or die(mysql_error());
$row_rscheatdetail = mysql_fetch_assoc($rscheatdetail);
$totalRows_rscheatdetail = mysql_num_rows($rscheatdetail);

$colname_Recordset1 = "A";
if (isset($_GET['cb_title'])) {
  $colname_Recordset1 = (get_magic_quotes_gpc()) ? $_GET['cb_title'] : addslashes($_GET['cb_title']);
}
mysql_select_db($database_conn, $conn);

$query_Recordset1 = sprintf("SELECT * FROM cheatbook WHERE cb_title LIKE '%s%%' ORDER BY cb_title ASC", $colname_Recordset1);

if($colname_Recordset1=='1')
{
$query_Recordset1 = "SELECT * FROM cheatbook WHERE cb_title LIKE '1%' 
OR  cb_title LIKE '2%' 
OR  cb_title LIKE '3%' 
OR  cb_title LIKE '4%' 
OR  cb_title LIKE '5%' 
OR  cb_title LIKE '6%' 
OR  cb_title LIKE '7%' 
OR  cb_title LIKE '8%' 
OR  cb_title LIKE '9%' 
OR  cb_title LIKE '0%' 
ORDER BY cb_title ASC";
}
$Recordset1 = mysql_query($query_Recordset1, $conn) or die(mysql_error());
$row_Recordset1 = mysql_fetch_assoc($Recordset1);
$totalRows_Recordset1 = mysql_num_rows($Recordset1);

$title='PC Game Cheats';

if($colname_rscheatdetail=='-1')
{
	$title= "List of PC Games With - ". strtoupper($colname_Recordset1). " - PC Game Cheats";
}
else
{
	$title= $row_rscheatdetail['cb_title'] ." Game Cheats / Walkthroughs ";
}



	aefheader($title);	
	
		
	echo '
	<table width="100%" align="center" cellpadding="0" cellspacing="9" >
	<tr><td valign="top" width="450">';

	echo '<table width="100%" cellspacing="0" cellpadding="0" >
<tr><td class="tdhead"><h1>Browse PC Cheats Database</h1></td></tr>
<tr><td><img width="450" src="images/cheatbook.jpg" alt="cheatbook" /></td></tr>
<tr><td class="tdbody" align="center">
					<br/>				
						<a href="index.php?act=cheatbook&cb_title=a" class="links">A</a> 
						<a href="index.php?act=cheatbook&cb_title=b" class="links">B</a> 
						<a href="index.php?act=cheatbook&cb_title=c" class="links">C</a> 
						<a href="index.php?act=cheatbook&cb_title=d" class="links">D</a> 
						<a href="index.php?act=cheatbook&cb_title=e" class="links">E</a> 
						<a href="index.php?act=cheatbook&cb_title=f" class="links">F</a> 
						<a href="index.php?act=cheatbook&cb_title=g" class="links">G</a> 
						<a href="index.php?act=cheatbook&cb_title=h" class="links">H</a> 
						<a href="index.php?act=cheatbook&cb_title=i" class="links">I</a> 
						<a href="index.php?act=cheatbook&cb_title=j" class="links">J</a> 
						<a href="index.php?act=cheatbook&cb_title=k" class="links">K</a> 
						<a href="index.php?act=cheatbook&cb_title=l" class="links">L</a> 
						<a href="index.php?act=cheatbook&cb_title=m" class="links">M</a> 
						<a href="index.php?act=cheatbook&cb_title=n" class="links">N</a> 
						<a href="index.php?act=cheatbook&cb_title=o" class="links">O</a> 
						<a href="index.php?act=cheatbook&cb_title=p" class="links">P</a> 
						<a href="index.php?act=cheatbook&cb_title=q" class="links">Q</a> 
						<a href="index.php?act=cheatbook&cb_title=r" class="links">R</a> 
						<a href="index.php?act=cheatbook&cb_title=s" class="links">S</a> 
						<a href="index.php?act=cheatbook&cb_title=t" class="links">T</a> 
						<a href="index.php?act=cheatbook&cb_title=u" class="links">U</a> 
						<a href="index.php?act=cheatbook&cb_title=v" class="links">V</a> 
						<a href="index.php?act=cheatbook&cb_title=w" class="links">W</a> 
						<a href="index.php?act=cheatbook&cb_title=x" class="links">X</a> 
						<a href="index.php?act=cheatbook&cb_title=y" class="links">Y</a> 
						<a href="index.php?act=cheatbook&cb_title=z" class="links">Z</a> 
						<a href="index.php?act=cheatbook&cb_title=1" class="links">0-9</a><br>&nbsp;<br>
						</td>
						</tr>
						</table>&nbsp;<br>';
						
						
//if($colname_rscheatdetail == "-1")
//{
						
						
			echo	'<table width="100%" border="0" cellspacing="0" cellpadding="0" >
				  
                        <tr><td valign="middle" class="cbg"><h1>List of Cheats with - '.strtoupper($_GET['cb_title']).'</h1>
								
						</td></tr><tr><td class="tdbody">
						<div class="scroll" style="overflow-x:none;height:500px; width:100%; ">

						<table width="96%" border="0" cellspacing="0" cellpadding="9"  >';
                        do { 
                         echo '<tr>
                            <td> 
							<a href="index.php?act=cheatbook&cb_title='.$colname_Recordset1.'&cb_id='.$row_Recordset1['cb_id'].'" class="links">'.$row_Recordset1['cb_title'].'</a>
							</td>							
                          </tr>';
						  if($row_Recordset1 = mysql_fetch_assoc($Recordset1))
						  {
						  echo '<tr>
                            <td style="background:#333333;"> 
							<a href="index.php?act=cheatbook&cb_title='.$colname_Recordset1.'&cb_id='.$row_Recordset1['cb_id'].'" class="links">'.$row_Recordset1['cb_title'].'</a>
							</td>							
                          </tr>';}
						  
						  
						  		
             } while ($row_Recordset1 = mysql_fetch_assoc($Recordset1));
				  
				  
				echo	'  </table></div>
				  </td></tr></table>
				  ';		
					//}
					

	echo '</td><td valign="top">';

///////////////////////uper box starts here

if($colname_rscheatdetail != "-1")
{						
						
	echo '<table width="100%" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                      <td class="tdhead"><h1>Game Cheat / Walkthrough for '. $row_rscheatdetail['cb_title'].'</h1>
					  </td><tr><td class="tdbody"><br><script type="text/javascript"><!--
google_ad_client = "pub-2047804720965178";
/* 336x280, created 3/9/09 */
google_ad_slot = "6797956186";
google_ad_width = 336;
google_ad_height = 280;
//-->
</script>
<script type="text/javascript"
src="http://pagead2.googlesyndication.com/pagead/show_ads.js">
</script><br>
'.$row_rscheatdetail['cb_detail'].'

</td>
                    </tr>
                  </table></div>';				
						
						
}
else
{
	echo "<br><br><center>";
	require('includes/_gametitles.php');
	echo "</center>";
}	

///////////////////////////////////////////uper box ends here///////////////

///////////////////////////////////////////lower box starts here///////

///////////////////////////////////////////lower box ends here///////////////
	


	echo '</td></tr></table>';

aeffooter();

}

mysql_free_result($rscheatdetail);
mysql_free_result($Recordset1);
?>

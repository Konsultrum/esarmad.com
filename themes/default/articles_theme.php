

<?php

function articles_theme(){
require_once('Connections/conn.php');

global $user, $logged_in, $globals, $AEF_SESS, $theme, $l;
global $categories, $forums, $active, $anonymous, $guests, $mostactive, $mostactive_ever, $inboards, $latest_mem, $active, $activebots, $pm, $onload, $dmenus, $online_today, $recent_posts, $user_groups;

	

if(isset($_GET['article_id']))
{


$colname_rs_article_detail = "-1";
if (isset($_GET['article_id']))
{
  $colname_rs_article_detail = (get_magic_quotes_gpc()) ? $_GET['article_id'] : addslashes($_GET['article_id']);
}
mysql_select_db($database_conn, $conn);
$query_rs_article_detail = sprintf("SELECT * FROM articles WHERE ar_id = %s", $colname_rs_article_detail);
$rs_article_detail = mysql_query($query_rs_article_detail, $conn) or die(mysql_error());
$row_rs_article_detail = mysql_fetch_assoc($rs_article_detail);
$totalRows_rs_article_detail = mysql_num_rows($rs_article_detail);



	aefheader( $row_rs_article_detail['ar_title'] );	
	
	

echo '<center>';
if (isset($_SERVER['HTTP_REFERER'])) { 
echo '<a href="'.$_SERVER['HTTP_REFERER'].'"><font class="coloryellow">back</font></a>'; 
} else { 
echo '<a href="javascript:history.back()"><font class="coloryellow">back</font></a>'; 
}
echo '</center>';
	?>
				<table width="99%" border="0" cellspacing="0" cellpadding="10" align="center">
  <tr>
    <td>
<H3 ><?php echo $row_rs_article_detail['ar_title']; ?></h3>
	by <?php echo $row_rs_article_detail['ar_author']; ?><br /><br />
	<center>	
			</center> 
<br /><?php echo $row_rs_article_detail['ar_detail']; ?>
<br />

<table width="90%" style="background-color:#0f0f0f" border="0" cellspacing="0" cellpadding="10" align="center">
<tr><td>
<span class="t3">About the Author</span><br />
<br />
<?php echo $row_rs_article_detail['ar_about']; ?>
</td>
</tr></table>
	</td></tr></table>
	<?php
	
	

mysql_free_result($rs_article_detail);



}


else
{




	aefheader('Open Source Articles - ' .$_GET['cattitle'] );	

	echo '
	<table width="98%" align="center" cellpadding="0" cellspacing="0" >
	<tr><td valign="top"  width="235" >';

mysql_select_db($database_conn, $conn);
$query_rsarticlecat = "SELECT * FROM category_article";
$rsarticlecat = mysql_query($query_rsarticlecat, $conn) or die(mysql_error());
$row_rsarticlecat = mysql_fetch_assoc($rsarticlecat);
$totalRows_rsarticlecat = mysql_num_rows($rsarticlecat);


///////////////////////////////////////////////	
			
	echo '<table width="260" border="0" cellpadding="0" cellspacing="2" >
  <tr>
    <td height="30" align="center" valign="middle"> Article\'s Resources </td>
  </tr>
  <tr>
    <td ><table width="100%" border="0" cellspacing="1" cellpadding="0">';
      do { 
      echo ' <tr>
          <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.gif" alt="&gt;&gt;">&nbsp;&nbsp;
		  <a href="index.php?act=articles&ar_catid='.$row_rsarticlecat['cat_id'].'&cattitle='.$row_rsarticlecat['cat_title'].'" class="links" >
		  <font class="colorwhite">'. $row_rsarticlecat['cat_title'].'</font></a>
		  </td>
        </tr>
      ';
	  } while ($row_rsarticlecat = mysql_fetch_assoc($rsarticlecat)); 
	  echo '
		  
    </table></td>
  </tr></table>';
  
  
  
///////////////////////////////////////////////	



mysql_free_result($rsarticlecat);


	echo '</td><td valign="top">';
	?>
	



<?php


$colname_rsarticlelist = "1";
if (isset($_GET['ar_catid'])) {
  $colname_rsarticlelist = (get_magic_quotes_gpc()) ? $_GET['ar_catid'] : addslashes($_GET['ar_catid']);
}
mysql_select_db($database_conn, $conn);
$query_rsarticlelist = sprintf("SELECT * FROM articles,category_article WHERE ar_catid=cat_id and ar_catid = %s ORDER BY ar_title ASC", $colname_rsarticlelist);
$rsarticlelist = mysql_query($query_rsarticlelist, $conn) or die(mysql_error());
$row_rsarticlelist = mysql_fetch_assoc($rsarticlelist);
$totalRows_rsarticlelist  = mysql_num_rows($rsarticlelist);
?>
<h4><?php echo $totalRows_rsarticlelist . " Articles Found "?></h4>
<table width="100%" border="0">
  <?php do { ?>
    <tr>
      <td> - <a href="index.php?act=articles&article_id=<?php echo $row_rsarticlelist['ar_id']; ?>">
	  <?php echo $row_rsarticlelist['ar_title']; ?></a></td>
    </tr>
    <?php } while ($row_rsarticlelist = mysql_fetch_assoc($rsarticlelist)); ?>
</table>

<?php
mysql_free_result($rsarticlelist);
?>

	

<?
}
	echo '</td></tr></table>';

aeffooter();

}


?>

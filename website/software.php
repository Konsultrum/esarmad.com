<?php require_once('Connections/conn2.php'); ?>
<?php require_once('Connections/conn2.php'); ?>
<?php require_once('Connections/conn1.php'); ?>
<?php require_once('Connections/con_ar.php'); ?>
<?php
$colname_rscategory_list = "1";
if (isset($_GET['cattype_id'])) {
  $colname_rscategory_list = (get_magic_quotes_gpc()) ? $_GET['cattype_id'] : addslashes($_GET['cattype_id']);
}
mysql_select_db($database_conn2, $conn2);
$query_rscategory_list = sprintf("SELECT category_scripts.cat_id, category_scripts.cat_title, category_scripts.cat_typeid, category_scripts.cat_status, categorytype_scripts.cattype_title FROM category_scripts , categorytype_scripts WHERE  cat_typeid = %s AND category_scripts.cat_status = 1 AND category_scripts.cat_typeid=categorytype_scripts.cattype_id  ORDER BY cat_title ASC ", $colname_rscategory_list);
$rscategory_list = mysql_query($query_rscategory_list, $conn2) or die(mysql_error());
$row_rscategory_list = mysql_fetch_assoc($rscategory_list);
$totalRows_rscategory_list = mysql_num_rows($rscategory_list);

$colname_rsscript_list = "-1";
if (isset($_GET['cat_id'])) {
  $colname_rsscript_list = (get_magic_quotes_gpc()) ? $_GET['cat_id'] : addslashes($_GET['cat_id']);
}
mysql_select_db($database_conn2, $conn2);
$query_rsscript_list = sprintf("SELECT script_id, script_catid, script_title, script_detail, script_developmentstatus, script_license, script_os, script_environment, script_author, script_translation, script_downloadlink, script_visitlink, script_visited, script_thumbsup, script_thumbsdown, category_scripts.cat_title, categorytype_scripts.cattype_title FROM scripts, category_scripts , categorytype_scripts WHERE script_catid = %s  AND scripts.script_catid=category_scripts.cat_id AND category_scripts.cat_typeid =categorytype_scripts.cattype_id", $colname_rsscript_list);
$rsscript_list = mysql_query($query_rsscript_list, $conn2) or die(mysql_error());
$row_rsscript_list = mysql_fetch_assoc($rsscript_list);
$totalRows_rsscript_list = mysql_num_rows($rsscript_list);

$colname_rsscript_detail = "-1";
if (isset($_GET['script_id'])) {
  $colname_rsscript_detail = (get_magic_quotes_gpc()) ? $_GET['script_id'] : addslashes($_GET['script_id']);
}
mysql_select_db($database_conn2, $conn2);
$query_rsscript_detail = sprintf("SELECT * FROM scripts WHERE script_id = %s", $colname_rsscript_detail);
$rsscript_detail = mysql_query($query_rsscript_detail, $conn2) or die(mysql_error());
$row_rsscript_detail = mysql_fetch_assoc($rsscript_detail);
$totalRows_rsscript_detail = mysql_num_rows($rsscript_detail);


?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>

<?php if ($totalRows_rscategory_list == 0) {
echo 'Open Source Softwares Free Download :: e-sarmad.com';
 }
 else
 {
 if($row_rsscript_list>0)
 {
 	if($row_rsscript_detail>0)
	{
	 	echo $row_rsscript_detail['script_title'];
	}
 	echo $row_rsscript_list['cat_title']." - ";
 }
 	
	echo $row_rscategory_list['cattype_title']." Scripts / Programs With Source Free Download :: e-sarmad.com ";
 } // Show if recordset empty ?>
</title>
<link href="style.css" rel="stylesheet" type="text/css" />
</head>

<body>
  
<table width="994" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td><?php require_once('includes/_header.php'); ?></td>
  </tr>
  <tr>
    <td><table width="63%" border="0" align="center" cellpadding="0" cellspacing="0">
      <tr>
        <td width="235" align="left" valign="top"><?php require_once('includes/_left.php'); ?></td>
        <td align="left" valign="top" bgcolor="#EFEFEF">
		<table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td><?php require_once('includes/_top.php'); ?></td>
            </tr>
        </table>
		<table width="100%" height="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td>
			  <br />
			<center>  <script type="text/javascript"><!--
google_ad_client = "pub-2047804720965178";
/* 728x90, created 2/24/08 */
google_ad_slot = "2955775551";
google_ad_width = 728;
google_ad_height = 90;
//-->
</script>
<script type="text/javascript"
src="http://pagead2.googlesyndication.com/pagead/show_ads.js">
</script></center>

			  
			  <table width="100%" border="0" cellspacing="10" cellpadding="0">
                <tr>
                  <td width="235" align="left" valign="top" bgcolor="#FFFFFF"><?php if ($totalRows_rscategory_list > 0) { // Show if recordset not empty ?>
                      <table width="100%" border="0" cellspacing="1" cellpadding="0">
                        <tr><td height="30" align="center" valign="middle" bgcolor="#444444" class="t2"><?php echo $row_rscategory_list['cattype_title']; ?></td></tr>
						
						<?php do { ?>
                          <tr>
                            <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet1.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="software.php?cattype_id=<?php echo $colname_rscategory_list; ?>&cat_id=<?php echo $row_rscategory_list['cat_id']; ?>" class="links" >  <?php echo $row_rscategory_list['cat_title']; ?></a>                          
							
						<?php
						$colname_rscount = $row_rscategory_list['cat_id'];;
mysql_select_db($database_conn2, $conn2);
$query_rscount = sprintf("SELECT count(script_id) as count FROM scripts WHERE script_catid = %s", $colname_rscount);
$rscount = mysql_query($query_rscount, $conn2) or die(mysql_error());
$row_rscount = mysql_fetch_assoc($rscount);
$totalRows_rscount = mysql_num_rows($rscount);

echo ' - <span class="t1">'.$row_rscount['count']."</span>";

mysql_free_result($rscount);

						?>	
							
							
							</td>
                          </tr>
                          <?php } while ($row_rscategory_list = mysql_fetch_assoc($rscategory_list)); ?>
                          </table>
						  
						  
                      <?php } // Show if recordset not empty ?>
					  <?php if ($totalRows_rscategory_list == 0) { // Show if recordset empty ?>
					    <table width="100%" border="0" cellspacing="1" cellpadding="0">
					      <tr>
					        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet1.png" alt="&gt;&gt;">&nbsp;&nbsp; 
					          No Records Found					          </td>
                            </tr>
					      </table>
				      <?php } // Show if recordset empty ?></td>
                  <td align="left" valign="top" >
				  
				  
				  <?php 
				  if (isset($_GET['cat_id']) && !isset($_GET['script_id']) )
				  {
				  if($totalRows_rsscript_list>0)
				  {
				  do { ?>
                      <table width="100%" border="0" cellpadding="10" cellspacing="0" bgcolor="#FFFFFF">
                        <tr>
                          <td ><span class="t3"><a 
href="software.php?cattype_id=<?php echo $colname_rscategory_list; ?>&cat_id=<?php echo $colname_rsscript_list; ?>&script_id=<?php echo $row_rsscript_list['script_id']; ?>" class="links"><?php echo $row_rsscript_list['script_title']; ?></a></span><br />
                                <br />

                            <?php echo $row_rsscript_list['script_detail']; ?>
                            <br />
							                            <br />
                            <center>
							<div class="more" align="left" style="width:90%;">
							Development Status:
							<span class="text4"> <?php echo $row_rsscript_list['script_developmentstatus']; ?></span><br />
                            License: 
							<span class="text4"> <?php echo $row_rsscript_list['script_license']; ?></span><br />
                            Operating System:
							<span class="text4"> <?php echo $row_rsscript_list['script_os']; ?></span><br />

                            </div>
							</center><br />
</td>
                        </tr>
                        </table>
                      <br />
                      <?php } while ($row_rsscript_list = mysql_fetch_assoc($rsscript_list));}
					  else
					  {
					  	echo '<script type="text/javascript"><!--
google_ad_client = "pub-2047804720965178";
/* 468x60, created 2/24/08 */
google_ad_slot = "6426079155";
google_ad_width = 468;
google_ad_height = 60;
//-->
</script>
<script type="text/javascript"
src="http://pagead2.googlesyndication.com/pagead/show_ads.js">
</script><br /><br />
';
					  }
					   ?>
					  
					  
					  

<?php } 
					  else
					  {
					  	echo '';
					  }
					  
if (isset($_GET['script_id']) )
				  {
?>					  
					  
					  
<table width="100%" border="0" cellspacing="0" cellpadding="10">
  <tr>
    <td bgcolor="#FFFFFF"><span class="t3"><?php echo $row_rsscript_detail['script_title']; ?></span><br />
<br />
<?php echo $row_rsscript_detail['script_detail']; ?><br />
<!-- Begin: AdBrite -->
<script type="text/javascript">
   var AdBrite_Title_Color = '4C4C4C';
   var AdBrite_Text_Color = '000000';
   var AdBrite_Background_Color = 'FFFFFF';
   var AdBrite_Border_Color = 'FFFFFF';
</script>
<script src="http://ads.adbrite.com/mb/text_group.php?sid=589273&zs=3330305f323530" type="text/javascript"></script>
<div><a target="_top" href="http://www.adbrite.com/mb/commerce/purchase_form.php?opid=589273&afsid=1" style="font-weight:bold;font-family:Arial;font-size:13px;">Your Ad Here</a></div>
<!-- End: AdBrite -->
<br />
                            <center>
							<div class="more" align="left" style="width:90%;">
							Development Status:
							<span class="text4"> <?php echo $row_rsscript_detail['script_developmentstatus']; ?></span><br />
                            License: 
							<span class="text4"> <?php echo $row_rsscript_detail['script_license']; ?></span><br />
                            Operating System:
							<span class="text4"> <?php echo $row_rsscript_detail['script_os']; ?></span><br />
							Environment:
							<span class="text4"> <?php echo $row_rsscript_detail['script_environment']; ?></span><br />
							Author:
							<span class="text4"> <?php echo $row_rsscript_detail['script_author']; ?></span><br />
							Translations:
							<span class="text4"> <?php echo $row_rsscript_detail['script_translation']; ?></span><br /><br />

							Thumbs Up:
							<span class="text4"> <?php echo $row_rsscript_detail['script_thumbsup']; ?></span><br />
							Thumbs Down:
							<span class="text4"> <?php echo $row_rsscript_detail['script_thumbsdown']; ?></span><br />
							Visited:
							<span class="text4"> <?php echo $row_rsscript_detail['script_visited']; ?></span> times<br />
                            </div>
<a href="<?php echo $row_rsscript_detail['script_visitlink']; ?>" class="link2" target="_blank">Visit</a> - 
<a href="<?php echo $row_rsscript_detail['script_downloadlink']; ?>" class="link2" target="_blank">Download</a>
							</center>
</td>
  </tr>
</table>
<?php } ?>
<br />
<br />

					  
					  
					  </td>
                </tr>
              </table></td>
            </tr>
        </table>
		<center>
<br />
<center>
<script type="text/javascript"><!--
google_ad_client = "pub-2047804720965178";
/* 728x90, created 2/24/08 */
google_ad_slot = "9019770349";
google_ad_width = 728;
google_ad_height = 90;
//-->
</script>
<script type="text/javascript"
src="http://pagead2.googlesyndication.com/pagead/show_ads.js">
</script></center>
		</td>
      </tr>
    </table>
	
	</td>
  </tr>
    <tr>
    <td><?php require_once('includes/_footer.php'); ?></td>
  </tr>
</table>
</body>
</html>
<?php
mysql_free_result($rscategory_list);

mysql_free_result($rsscript_list);

mysql_free_result($rsscript_detail);


?>

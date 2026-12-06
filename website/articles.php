<?php require_once('Connections/conn2.php'); ?>
<?php require_once('Connections/conn1.php'); ?>
<?php require_once('Connections/con_ar.php'); ?>
<?php
$colname_rs_articles_list = "1";
if (isset($_GET['cat_id'])) {
  $colname_rs_articles_list = (get_magic_quotes_gpc()) ? $_GET['cat_id'] : addslashes($_GET['cat_id']);
}
mysql_select_db($database_con_ar, $con_ar);
$query_rs_articles_list = sprintf("SELECT articles.ar_id, articles.ar_title, articles.ar_author, articles.ar_detail, articles.ar_about, articles.ar_status, articles.ar_catid, category_article.cat_title FROM articles, category_article WHERE ar_catid = %s  AND articles.ar_catid=category_article.cat_id", $colname_rs_articles_list);
$rs_articles_list = mysql_query($query_rs_articles_list, $con_ar) or die(mysql_error());
$row_rs_articles_list = mysql_fetch_assoc($rs_articles_list);
$totalRows_rs_articles_list = mysql_num_rows($rs_articles_list);

$colname_rs_article_detail = "-1";
if (isset($_GET['ar_id'])) {
  $colname_rs_article_detail = (get_magic_quotes_gpc()) ? $_GET['ar_id'] : addslashes($_GET['ar_id']);
}
mysql_select_db($database_con_ar, $con_ar);
$query_rs_article_detail = sprintf("SELECT * FROM articles WHERE ar_id = %s", $colname_rs_article_detail);
$rs_article_detail = mysql_query($query_rs_article_detail, $con_ar) or die(mysql_error());
$row_rs_article_detail = mysql_fetch_assoc($rs_article_detail);
$totalRows_rs_article_detail = mysql_num_rows($rs_article_detail);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title><?php 
if($row_rs_articles_list>0)
{
if($row_rs_article_detail>0)
{
	echo "Article :: ". $row_rs_article_detail['ar_title']." :: "; 
}
else
{
	echo "Articles on ". $row_rs_articles_list['cat_title']." :: "; 
}
} 

?>
e-sarmad.com</title>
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
              <td><br />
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
<br />


			  
			  <table width="100%" border="0" cellspacing="10" cellpadding="0">
                <tr>
                  <td bgcolor="#FFFFFF"><table width="100%" border="0" cellspacing="1" cellpadding="0">
				  
                        <tr><td height="30" width="100%" align="center" valign="middle" bgcolor="#444444" class="t2">Article's 
						
						
						    <?php 
if($row_rs_articles_list>0)
{
 echo ' - '.$row_rs_articles_list['cat_title']; 
 }
 ?></td>
                        </tr>
						
						</table>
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
						                        <?php if ($totalRows_rs_article_detail == 0) { // Show if recordset empty ?>
					                            <table width="96%" border="0" cellspacing="1" cellpadding="0">
				                                  <tr><td>
					                                </td>
				                                  </tr>
					                              <?php do { ?>
					                              <tr>
					                                <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet1.png" alt="&gt;&gt;" />&nbsp;&nbsp; <span class="t3">
				                                    <a href="articles.php?cat_id=<?php echo $row_rs_articles_list['ar_catid']; ?>&ar_id=<?php echo $row_rs_articles_list['ar_id']; ?>" class="links"><?php echo $row_rs_articles_list['ar_title']; ?></a></span> by <span class="text4"><?php echo $row_rs_articles_list['ar_author']; ?></span>                              </td>
				                                  </tr>
					                              <?php } while ($row_rs_articles_list = mysql_fetch_assoc($rs_articles_list)); ?>
				                                                                  </table>
						                          <?php } // Show if recordset empty ?></td>
                </tr>
				<tr><td bgcolor="#FFFFFF">
				<?php if ($row_rs_article_detail>0) { ?>
				<table width="100%" border="0" cellspacing="0" cellpadding="10">
  <tr>
    <td>
<span class="t3"><?php echo $row_rs_article_detail['ar_title']; ?></span><br />
	by <?php echo $row_rs_article_detail['ar_author']; ?><br /><br />
	<center>	
			</center> 
<br /><?php echo $row_rs_article_detail['ar_detail']; ?>
<br />

<table width="90%" bgcolor="#EBEBEB" border="0" cellspacing="0" cellpadding="10" align="center">
<tr><td>
<span class="t3">About the Author</span><br />
<br />
<?php echo $row_rs_article_detail['ar_about']; ?>
</td>
</tr></table><br />

</td>
  </tr>
</table>
<?php } ?>
				</td>
				</tr>
              </table></td>
            </tr>
        </table>
		</td>
      </tr>
    </table></td>
  </tr>
    <tr>
    <td><?php require_once('includes/_footer.php'); ?></td>
  </tr>
</table>
</body>
</html>
<?php
mysql_free_result($rs_articles_list);

mysql_free_result($rs_article_detail);
?>

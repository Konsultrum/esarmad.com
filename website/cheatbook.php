<?php require_once('Connections/conn2.php'); ?>
<?php require_once('Connections/conn1.php'); ?>
<?php
$colname_rscheatdetail = "-1";
if (isset($_GET['cb_id'])) {
  $colname_rscheatdetail = (get_magic_quotes_gpc()) ? $_GET['cb_id'] : addslashes($_GET['cb_id']);
}
mysql_select_db($database_conn1, $conn1);
$query_rscheatdetail = sprintf("SELECT * FROM cheatbook WHERE cb_id = %s", $colname_rscheatdetail);
$rscheatdetail = mysql_query($query_rscheatdetail, $conn1) or die(mysql_error());
$row_rscheatdetail = mysql_fetch_assoc($rscheatdetail);
$totalRows_rscheatdetail = mysql_num_rows($rscheatdetail);

$colname_Recordset1 = "A";
if (isset($_GET['cb_title'])) {
  $colname_Recordset1 = (get_magic_quotes_gpc()) ? $_GET['cb_title'] : addslashes($_GET['cb_title']);
}
mysql_select_db($database_conn1, $conn1);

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
$Recordset1 = mysql_query($query_Recordset1, $conn1) or die(mysql_error());
$row_Recordset1 = mysql_fetch_assoc($Recordset1);
$totalRows_Recordset1 = mysql_num_rows($Recordset1);
?>
<?php require_once('Connections/con_ar.php'); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title><?php if($colname_rscheatdetail=='-1')
{
	echo "List of PC Games With :: ". strtoupper($colname_Recordset1). " :: PC Game Cheats :: e-sarmad.com";
}
else
{
	echo $row_rscheatdetail['cb_title'] ." Game Cheats / Walkthroughs :: e-sarmad.com";
}
 ?></title>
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
<br />
			  
			  <table width="100%" border="0" cellspacing="10" cellpadding="0">
                <tr>
                  <td bgcolor="#FFFFFF">
				  
				  
				  <table width="100%" border="0" cellspacing="1" cellpadding="0">
				  
                        <tr><td height="30" width="100%" align="center" valign="middle" bgcolor="#444444" class="t2">Cheatbook - 
						
						
						<?php echo strtoupper($_GET['cb_title']); ?></td></tr>
						
						<tr><td height="20" align="center" valign="middle">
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
						
						<a href="cheatbook.php?cb_title=a" class="links">A</a> 
						<a href="cheatbook.php?cb_title=b" class="links">B</a> 
						<a href="cheatbook.php?cb_title=c" class="links">C</a> 
						<a href="cheatbook.php?cb_title=d" class="links">D</a> 
						<a href="cheatbook.php?cb_title=e" class="links">E</a> 
						<a href="cheatbook.php?cb_title=f" class="links">F</a> 
						<a href="cheatbook.php?cb_title=g" class="links">G</a> 
						<a href="cheatbook.php?cb_title=h" class="links">H</a> 
						<a href="cheatbook.php?cb_title=i" class="links">I</a> 
						<a href="cheatbook.php?cb_title=j" class="links">J</a> 
						<a href="cheatbook.php?cb_title=k" class="links">K</a> 
						<a href="cheatbook.php?cb_title=l" class="links">L</a> 
						<a href="cheatbook.php?cb_title=m" class="links">M</a> 
						<a href="cheatbook.php?cb_title=n" class="links">N</a> 
						<a href="cheatbook.php?cb_title=o" class="links">O</a> 
						<a href="cheatbook.php?cb_title=p" class="links">P</a> 
						<a href="cheatbook.php?cb_title=q" class="links">Q</a> 
						<a href="cheatbook.php?cb_title=r" class="links">R</a> 
						<a href="cheatbook.php?cb_title=s" class="links">S</a> 
						<a href="cheatbook.php?cb_title=t" class="links">T</a> 
						<a href="cheatbook.php?cb_title=u" class="links">U</a> 
						<a href="cheatbook.php?cb_title=v" class="links">V</a> 
						<a href="cheatbook.php?cb_title=w" class="links">W</a> 
						<a href="cheatbook.php?cb_title=x" class="links">X</a> 
						<a href="cheatbook.php?cb_title=y" class="links">Y</a> 
						<a href="cheatbook.php?cb_title=z" class="links">Z</a> 
						<a href="cheatbook.php?cb_title=1" class="links">0-9</a> 
						</td>
						</tr>
						</table>
						<div class="scroll" style="height:300px; width:100%; "><br />

						<table width="96%" border="0" cellspacing="1" cellpadding="0">
                        <?php do { ?>
                          <tr>
                            <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet1.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="cheatbook.php?cb_title=<?php echo $colname_Recordset1; ?>&cb_id=<?php echo $row_Recordset1['cb_id']; ?>" class="links"><?php echo $row_Recordset1['cb_title']; ?></a>
							</td><?php $row_Recordset1 = mysql_fetch_assoc($Recordset1);
							?>
 <td height="18">
 <?php if ($row_Recordset1) { ?>
 &nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet1.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="cheatbook.php?cb_title=<?php echo $colname_Recordset1; ?>&cb_id=<?php echo $row_Recordset1['cb_id']; ?>" class="links"><?php echo $row_Recordset1['cb_title']; ?></a><?php } ?>
							</td>
							
							
							
							
                          </tr>
                          <?php } while ($row_Recordset1 = mysql_fetch_assoc($Recordset1)); ?>
				  
				  
				  </table>
				  
				  </div>
				  </td>
				  </tr><tr>
                  <td align="left" valign="top" bgcolor="#FFFFFF"><table width="100%" border="0" cellspacing="0" cellpadding="10">
                    <tr>
                      <td><span class="t3"><?php echo $row_rscheatdetail['cb_title']; ?></span><br />
	<center><!-- Begin: AdBrite -->
<script type="text/javascript">
   var AdBrite_Title_Color = '333333';
   var AdBrite_Text_Color = '000000';
   var AdBrite_Background_Color = 'FFFFFF';
   var AdBrite_Border_Color = 'FFFFFF';
</script>
<span style="white-space:nowrap;"><script src="http://ads.adbrite.com/mb/text_group.php?sid=589468&zs=3732385f3930" type="text/javascript"></script><!--
--><a target="_top" href="http://www.adbrite.com/mb/commerce/purchase_form.php?opid=589468&afsid=1"><img src="http://files.adbrite.com/mb/images/adbrite-your-ad-here-leaderboard.gif" style="background-color:#FFFFFF;border:none;padding:0;margin:0;" alt="Your Ad Here" width="14" height="90" border="0" /></a></span>
<!-- End: AdBrite -->	
			</center> 

<pre>
<?php echo $row_rscheatdetail['cb_detail']; ?>
</pre>


</td>
                    </tr>
                  </table></td>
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
mysql_free_result($rscheatdetail);

mysql_free_result($Recordset1);
?>

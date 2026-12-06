<?php require_once('Connections/conn1.php'); ?>
<?php
$colname_rscartoons = "-1";
if (isset($_GET['cartoontype'])) {
  $colname_rscartoons = (get_magic_quotes_gpc()) ? $_GET['cartoontype'] : addslashes($_GET['cartoontype']);
}
mysql_select_db($database_conn1, $conn1);
$query_rscartoons = sprintf("SELECT * FROM cartoonlist WHERE cartoontype = %s", $colname_rscartoons);
$rscartoons = mysql_query($query_rscartoons, $conn1) or die(mysql_error());
$row_rscartoons = mysql_fetch_assoc($rscartoons);
$totalRows_rscartoons = mysql_num_rows($rscartoons);

$colname_rscartoondetail = "-1";
if (isset($_GET['cartoonid'])) {
  $colname_rscartoondetail = (get_magic_quotes_gpc()) ? $_GET['cartoonid'] : addslashes($_GET['cartoonid']);
}
mysql_select_db($database_conn1, $conn1);
$query_rscartoondetail = sprintf("SELECT * FROM cartoonlist WHERE cartoonid = %s", $colname_rscartoondetail);
$rscartoondetail = mysql_query($query_rscartoondetail, $conn1) or die(mysql_error());
$row_rscartoondetail = mysql_fetch_assoc($rscartoondetail);
$totalRows_rscartoondetail = mysql_num_rows($rscartoondetail);
?>
<?php require_once('Connections/conn2.php'); ?>
<?php require_once('Connections/con_ar.php'); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>					<?php
if($colname_rscartoons != "-1"){
						if($colname_rscartoons == '1'){echo "List of Episodes From Ed Edd & Eddy";}
						else if($colname_rscartoons == '2'){echo "List of Episodes From Tom & Jerry";}
						else if($colname_rscartoons == '3'){echo "List of Episodes From Courage the Cowardly Dog";}
						else if($colname_rscartoons == '4'){echo "List of Episodes From Johnny Bravo";}
						else if($colname_rscartoons == '5'){echo "List of Episodes From Dexter's Laboratory";}
						else {echo "Top Cartoons From Cartoon Network Ed Edd Eddy, Tom & Jerry, etc. ";}
						}
					?> 
					                 <?php
if($row_rscartoondetail['cartoontype'] == '1'){echo "Ed Edd & Eddy - ".$row_rscartoondetail['cartoontitle'];}
else if($row_rscartoondetail['cartoontype'] == '2'){echo "Tom & Jerry - ".$row_rscartoondetail['cartoontitle'];}
else if($row_rscartoondetail['cartoontype'] == '3'){echo "Courage the Cowardly Dog - ".$row_rscartoondetail['cartoontitle'];}
else if($row_rscartoondetail['cartoontype'] == '4'){echo "Johnny Bravo - ".$row_rscartoondetail['cartoontitle'];}
else if($row_rscartoondetail['cartoontype'] == '5'){echo "Dexter's Laboratory - ".$row_rscartoondetail['cartoontitle'];}
						
					?>   
					:: e-sarmad.com</title>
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
</script>
			</center>
<br />


			  
			  <table width="100%" border="0" cellspacing="10" cellpadding="0">
                <tr>
                  <td bgcolor="#FFFFFF"><table width="100%" border="0" cellspacing="1" cellpadding="0">
				  
                        <tr>
                          <td height="30" width="100%" align="center" valign="middle" bgcolor="#444444" class="t2">Top Cartoons From Cartoon Network </td>
                        </tr>
						
			<tr><td height="20" align="center" valign="middle">
			<table border="0" cellspacing="10" cellpadding="0">
               <tr>
                 <td width="100" valign="top" align="center"><a href="cartoon.php?cartoontype=1"><img src="cartoonlogos/1.jpg" alt="Ed Edd & Eddy" width="100" height="75" border="0" /></a></td>
			     <td width="100" valign="top" align="center"><a href="cartoon.php?cartoontype=2"><img src="cartoonlogos/2.jpg" alt="Tom & Jerry" width="100" height="75" border="0" /></a></td>
				 <td width="100" valign="top" align="center"><a href="cartoon.php?cartoontype=3"><img src="cartoonlogos/3.jpg" alt="Courage the Cowardly Dog" width="100" height="75" border="0" /></a></td>
				 <td width="100" valign="top" align="center"><a href="cartoon.php?cartoontype=4"><img src="cartoonlogos/4.jpg" alt="Johnny Bravo" width="100" height="75" border="0" /></a><br />Comming Soon</td>
				 <td width="100" valign="top" align="center"><a href="cartoon.php?cartoontype=5"><img src="cartoonlogos/5.jpg" alt="Dexter's Laboratory" width="100" height="75" border="0" /></a><br />Comming Soon</td>
                            </tr>
                        </table></td>
						</tr>
						</table>					  </td>
                </tr>
              </table></td>
            </tr>
        </table>
		<table width="100%" border="0" cellspacing="10" cellpadding="0">
          <tr>
            <td bgcolor="#FFFFFF"><?php if ($totalRows_rscartoondetail == 0) { // Show if recordset empty ?>
                    <?php if ($totalRows_rscartoons > 0) { // Show if recordset not empty ?>
                      <table width="100%" border="0" cellspacing="1" cellpadding="0">
                        <tr>
                          <td height="30" width="100%" align="center" valign="middle" bgcolor="#444444" class="t2">
                            <?php
						if($colname_rscartoons == '1'){echo "List of available Episodes From Ed Edd & Eddy";}
						else if($colname_rscartoons == '2'){echo "List of available Episodes From Tom & Jerry";}
						else if($colname_rscartoons == '3'){echo "List of available Episodes From Courage the Cowardly Dog";}
						else if($colname_rscartoons == '4'){echo "List of available Episodes From Johnny Bravo";}
						else if($colname_rscartoons == '5'){echo "List of available Episodes From Dexter's Laboratory";}
						else {echo "List of available Episodes From {problem with the query}";}
						
					?>                          </td>
                        </tr>
                        <tr>
                          <td height="20" align="center" valign="middle"><table width="90%" border="0" cellspacing="10" cellpadding="0">
                            <?php do { ?>
                              <tr>
                                <td align="left" valign="top"><span class="t3"><a href="cartoon.php?cartoonid=<?php echo $row_rscartoons['cartoonid']; ?>" class="link2"><?php echo $row_rscartoons['cartoontitle']; ?></a></span><br />
                                  Date Added: <?php echo $row_rscartoons['cartoondate']; ?></td>
                                <td align="right" valign="top"> Length: <span class="t3"><?php echo $row_rscartoons['cartoonlength']; ?></span></td>
                              </tr>
                              <?php } while ($row_rscartoons = mysql_fetch_assoc($rscartoons)); ?>
                          </table></td>
                        </tr>
                      </table>
                      <?php } // Show if recordset not empty ?>
                    <?php } else {// Show if recordset empty ?>
					 <table width="100%" border="0" cellspacing="1" cellpadding="0">
                        <tr>
                          <td height="30" width="100%" align="center" valign="middle" bgcolor="#444444" class="t2">
                            <?php
if($row_rscartoondetail['cartoontype'] == '1'){echo "Ed Edd & Eddy - ".$row_rscartoondetail['cartoontitle'];}
else if($row_rscartoondetail['cartoontype'] == '2'){echo "Tom & Jerry - ".$row_rscartoondetail['cartoontitle'];}
else if($row_rscartoondetail['cartoontype'] == '3'){echo "Courage the Cowardly Dog - ".$row_rscartoondetail['cartoontitle'];}
else if($row_rscartoondetail['cartoontype'] == '4'){echo "Johnny Bravo - ".$row_rscartoondetail['cartoontitle'];}
else if($row_rscartoondetail['cartoontype'] == '5'){echo "Dexter's Laboratory - ".$row_rscartoondetail['cartoontitle'];}
else {echo "{problem with the query}";}
						
					?>                          </td>
                        </tr>
                        <tr>
                          <td height="20" align="center" valign="top"><br /><table border="1" cellspacing="0" cellpadding="0">
  <tr>
    <td><?php echo $row_rscartoondetail['cartoonembed']; ?></td>
    <td><script type="text/javascript"><!--
google_ad_client = "pub-2047804720965178";
/* 120x240, created 3/20/08 */
google_ad_slot = "8264842609";
google_ad_width = 120;
google_ad_height = 240;
//-->
</script>
<script type="text/javascript"
src="http://pagead2.googlesyndication.com/pagead/show_ads.js">
</script></td>
  </tr>
</table>

                          <br />
                          <br />
                          <span class="t3"><?php echo $row_rscartoondetail['cartoontitle']; ?> - <?php echo $row_rscartoondetail['cartoonlength']; ?><br />
                          <br />
                          </span><span class="t3">Story Line:</span><br /><br />

<textarea class="text2" style="width:90%; height:600px"><?php echo $row_rscartoondetail['cartoondetail']; ?></textarea><br />&nbsp;</td>
                        </tr>
                      </table>
					<?php }?>
					</td>
          </tr>
        </table></td>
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
mysql_free_result($rscartoons);

mysql_free_result($rscartoondetail);
?>
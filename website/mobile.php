<?php require_once('Connections/conn2.php'); ?>
<?php require_once('Connections/conn1.php'); ?>
<?php
$colname_Recordset1 = "1";
if (isset($_GET['type_id'])) {
  $colname_Recordset1 = (get_magic_quotes_gpc()) ? $_GET['type_id'] : addslashes($_GET['type_id']);
}
mysql_select_db($database_conn1, $conn1);
$query_Recordset1 = sprintf("SELECT * FROM mobile WHERE mobile_typeid = %s ORDER BY mobile_title ASC", $colname_Recordset1);
$Recordset1 = mysql_query($query_Recordset1, $conn1) or die(mysql_error());
$row_Recordset1 = mysql_fetch_assoc($Recordset1);
$totalRows_Recordset1 = mysql_num_rows($Recordset1);

$colname_rs_mobileDetails = "-1";
if (isset($_GET['mobile_id'])) {
  $colname_rs_mobileDetails = (get_magic_quotes_gpc()) ? $_GET['mobile_id'] : addslashes($_GET['mobile_id']);
}
mysql_select_db($database_conn1, $conn1);
$query_rs_mobileDetails = sprintf("SELECT * FROM mobile WHERE mobile_id = %s", $colname_rs_mobileDetails);
$rs_mobileDetails = mysql_query($query_rs_mobileDetails, $conn1) or die(mysql_error());
$row_rs_mobileDetails = mysql_fetch_assoc($rs_mobileDetails);
$totalRows_rs_mobileDetails = mysql_num_rows($rs_mobileDetails);
?>
<?php require_once('Connections/con_ar.php'); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>

						<?php
if($colname_rs_mobileDetails!='-1')
{
	echo $row_rs_mobileDetails['mobile_title']." Specifications";
}
else
{

						if($colname_Recordset1=='1'){ echo "Alcatel Mobile Phone Specifications "; }
						else if($colname_Recordset1=='2'){ echo "Apple Mobile Phone Specifications "; }
						else if($colname_Recordset1=='3'){ echo "BenQ Mobile Phone Specifications "; }
						else if($colname_Recordset1=='4'){ echo "Ericsson Mobile Phone Specifications "; }
						else if($colname_Recordset1=='5'){ echo "HTC  Mobile Phone Specifications "; }
						else if($colname_Recordset1=='6'){ echo "LG Mobile Phone Specifications "; }
						else if($colname_Recordset1=='7'){ echo "Motorola Mobile Phone Specifications "; }
						else if($colname_Recordset1=='8'){ echo "Neonode Mobile Phone Specifications "; }
						else if($colname_Recordset1=='9'){ echo "Nokia Mobile Phone Specifications "; }
						else if($colname_Recordset1=='10'){ echo "Orange SPV Mobile Phone Specifications "; }
						else if($colname_Recordset1=='11'){ echo "Palm Treo Mobile Phone Specifications "; }
						else if($colname_Recordset1=='12'){ echo "Panasonic Mobile Phone Specifications "; }
						else if($colname_Recordset1=='13'){ echo "Philips  Mobile Phone Specifications "; }
						else if($colname_Recordset1=='14'){ echo "BlackBerry  Mobile Phone Specifications "; }
					    else if($colname_Recordset1=='15'){ echo "Sagem Mobile Phone Specifications "; }
						else if($colname_Recordset1=='16'){ echo "Samsung Mobile Phone Specifications "; }
						else if($colname_Recordset1=='17'){ echo "Sendo Mobile Phone Specifications "; }
						else if($colname_Recordset1=='18'){ echo "Sharp  Mobile Phone Specifications "; }
						else if($colname_Recordset1=='19'){ echo "Siemens  Mobile Phone Specifications "; }
						else if($colname_Recordset1=='20'){ echo "Sony  Mobile Phone Specifications "; }
						else if($colname_Recordset1=='21'){ echo "Sony Ericsson  Mobile Phone Specifications "; }
						else if($colname_Recordset1=='22'){ echo "Tel.Me. Mobile Phone Specifications "; }
						else if($colname_Recordset1=='23'){ echo "Toshiba  Mobile Phone Specifications "; }
						else { echo "Wrong ID Selected"; }
}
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
				  
                        <tr><td height="30" width="100%" align="center" valign="middle" bgcolor="#444444" class="t2">Mobile Phone List - 
						<?php

						if($colname_Recordset1=='1'){ echo "Alcatel "; }
						else if($colname_Recordset1=='2'){ echo "Apple"; }
						else if($colname_Recordset1=='3'){ echo "BenQ"; }
						else if($colname_Recordset1=='4'){ echo "Ericsson"; }
						else if($colname_Recordset1=='5'){ echo "HTC "; }
						else if($colname_Recordset1=='6'){ echo "LG"; }
						else if($colname_Recordset1=='7'){ echo "Motorola"; }
						else if($colname_Recordset1=='8'){ echo "Neonode"; }
						else if($colname_Recordset1=='9'){ echo "Nokia"; }
						else if($colname_Recordset1=='10'){ echo "Orange SPV"; }
						else if($colname_Recordset1=='11'){ echo "Palm Treo"; }
						else if($colname_Recordset1=='12'){ echo "Panasonic"; }
						else if($colname_Recordset1=='13'){ echo "Philips "; }
						else if($colname_Recordset1=='14'){ echo "BlackBerry "; }
					    else if($colname_Recordset1=='15'){ echo "Sagem"; }
						else if($colname_Recordset1=='16'){ echo "Samsung"; }
						else if($colname_Recordset1=='17'){ echo "Sendo"; }
						else if($colname_Recordset1=='18'){ echo "Sharp "; }
						else if($colname_Recordset1=='19'){ echo "Siemens "; }
						else if($colname_Recordset1=='20'){ echo "Sony "; }
						else if($colname_Recordset1=='21'){ echo "Sony Ericsson "; }
						else if($colname_Recordset1=='22'){ echo "Tel.Me."; }
						else if($colname_Recordset1=='23'){ echo "Toshiba "; }
						else { echo "Wrong ID Selected"; }
						?>
						</td></tr>
						
						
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
						<br />

	<a href="mobile.php?type_id=1" class="links"><img src="mobilelogos/alcatel_logo.gif" alt="Alcatel" border="0" /></a> 
	&nbsp;&nbsp;&nbsp;&nbsp;
	<a href="mobile.php?type_id=2" class="links"><img src="mobilelogos/apple_logo.jpg" alt="Apple" border="0" /></a> 
	&nbsp;&nbsp;&nbsp;&nbsp;<a href="mobile.php?type_id=3" class="links"><img src="mobilelogos/logo_BenQ.gif" alt="BenQ" border="0" /></a> 
	&nbsp;&nbsp;&nbsp;&nbsp;<a href="mobile.php?type_id=4" class="links"><img src="mobilelogos/ericsson.gif" alt="Ericsson" border="0" /></a> 
	&nbsp;&nbsp;&nbsp;&nbsp;<a href="mobile.php?type_id=5" class="links"><img src="mobilelogos/htc.jpg" alt="HTC" border="0" /></a> 
	&nbsp;&nbsp;&nbsp;&nbsp;<a href="mobile.php?type_id=6" class="links"><img src="mobilelogos/lg-logo.gif" alt="LG" border="0" /></a> &nbsp;&nbsp;&nbsp;&nbsp;
	<a href="mobile.php?type_id=7" class="links"><img src="mobilelogos/motorolalogo.jpg" alt="Motorola" border="0" /></a> 
	&nbsp;&nbsp;&nbsp;&nbsp;<a href="mobile.php?type_id=8" class="links"><img src="mobilelogos/neonode1.gif" alt="Neonode" border="0" /></a> &nbsp;&nbsp;&nbsp;&nbsp;
	<a href="mobile.php?type_id=9" class="links"><img src="mobilelogos/nokia_logo.gif" alt="Nokia" border="0" /></a> 
	&nbsp;&nbsp;&nbsp;&nbsp;<a href="mobile.php?type_id=10" class="links"><img src="mobilelogos/orange_logo.gif" alt="Orange SPV" border="0" /></a> &nbsp;&nbsp;&nbsp;&nbsp;
	<a href="mobile.php?type_id=11" class="links"><img src="mobilelogos/multi_logo_palm.jpg" alt="Palm Treo" border="0" /></a> &nbsp;&nbsp;&nbsp;&nbsp;
	<a href="mobile.php?type_id=12" class="links"><img src="mobilelogos/panasonic.gif" alt="Panasonic" border="0" /></a> 
	&nbsp;&nbsp;&nbsp;&nbsp;<a href="mobile.php?type_id=13" class="links"><img src="mobilelogos/philips.gif" alt="Philips" border="0" /></a> 
	&nbsp;&nbsp;&nbsp;&nbsp;<a href="mobile.php?type_id=14" class="links"><img src="mobilelogos/blackberry.gif" alt="BlackBerry" border="0" /></a> 
	&nbsp;&nbsp;&nbsp;&nbsp;<a href="mobile.php?type_id=15" class="links"><img src="mobilelogos/sagem.gif" alt="Segem" border="0" /></a> 
	&nbsp;&nbsp;&nbsp;&nbsp;<a href="mobile.php?type_id=16" class="links"><img src="mobilelogos/samsung.gif" alt="Samsung" border="0" /></a> 
	&nbsp;&nbsp;&nbsp;&nbsp;<a href="mobile.php?type_id=17" class="links"><img src="mobilelogos/sendo.png" alt="sendo" border="0" />	</a> 
	&nbsp;&nbsp;&nbsp;&nbsp;<a href="mobile.php?type_id=18" class="links"><img src="mobilelogos/sharp.gif" alt="Sharp" border="0" /></a> 
	&nbsp;&nbsp;&nbsp;&nbsp;<a href="mobile.php?type_id=19" class="links"><img src="mobilelogos/siemens.gif" alt="Siemens" border="0" /></a> 
	&nbsp;&nbsp;&nbsp;&nbsp;<a href="mobile.php?type_id=20" class="links"><img src="mobilelogos/sony_logo.jpg" alt="Sony" border="0" /></a> 
	&nbsp;&nbsp;&nbsp;&nbsp;<a href="mobile.php?type_id=21" class="links"><img src="mobilelogos/sony-ericcson.jpg" alt="SonyEricsson" border="0" /></a> 
	&nbsp;&nbsp;&nbsp;&nbsp;<a href="mobile.php?type_id=22" class="links"><img src="mobilelogos/temelogo.gif" alt="Tel.Me" border="0" /></a> 
	&nbsp;&nbsp;&nbsp;&nbsp;<a href="mobile.php?type_id=23" class="links"><img src="mobilelogos/toshiba.gif" alt="Toshiba" border="0" /></a> 
						
						
		<br />

						</td>
						</tr>
						</table>
						
						
						<table width="96%" border="0" cellspacing="1" cellpadding="0">
                          <tr>
                            <td height="18">
			<?php if($colname_rs_mobileDetails=='-1')				 {?>
<table width="100%" cellpadding="0" cellspacing="0">
  <?php do { ?><tr>

    <td align="center" valign="bottom"><a href="mobile.php?type_id=<?php echo $colname_Recordset1."&mobile_id=".$row_Recordset1['mobile_id']; ?>" class="links"> <?php $img =  str_replace('<img  src="http://static.esato.com/gfx/phones/','<img  src="mobilepics/',$row_Recordset1['mobile_image']); 
$img = str_replace('width="200"','height="70" border="0" ',$img);
echo $img; ?><br /><?php echo $row_Recordset1['mobile_title']; ?></a> </td>
	
	<?php $row_Recordset1 = mysql_fetch_assoc($Recordset1);
							?>
    <td align="center" valign="bottom">
	<a href="mobile.php?type_id=<?php echo  $colname_Recordset1."&mobile_id=".$row_Recordset1['mobile_id']; ?>" class="links"> <?php if ($row_Recordset1) { ?>
	<?php $img =  str_replace('<img  src="http://static.esato.com/gfx/phones/','<img  src="mobilepics/',$row_Recordset1['mobile_image']); 
$img = str_replace('width="200"','height="70" border="0" ',$img);
echo $img; ?><br /><?php echo $row_Recordset1['mobile_title']; ?></a> <?php } ?></td>
		<?php $row_Recordset1 = mysql_fetch_assoc($Recordset1);
							?>
    <td align="center" valign="bottom"><a href="mobile.php?type_id=<?php echo  $colname_Recordset1."&mobile_id=".$row_Recordset1['mobile_id']; ?>" class="links"><?php if ($row_Recordset1) { ?>
	<?php $img =  str_replace('<img  src="http://static.esato.com/gfx/phones/','<img  src="mobilepics/',$row_Recordset1['mobile_image']); 
$img = str_replace('width="200"','height="70" border="0" ',$img);
echo $img; ?><br /> <?php echo $row_Recordset1['mobile_title']; ?></a> <?php } ?></td>
    </tr><?php } while ($row_Recordset1 = mysql_fetch_assoc($Recordset1)); ?>
</table>
<?php } ?>
							</td>
							
							
							
							
                          </tr>
            
	
				  
				  </table>

				  
			
				  
				  
				  
				  
				  
				  
				  &nbsp;</td>
                </tr>
				<tr>
                  <td align="left" valign="top" bgcolor="#FFFFFF">
				  
				  <table width="100%" border="0" cellspacing="0" cellpadding="10">
                    <tr>
                      <td><span class="t3"><?php echo $row_rs_mobileDetails['mobile_title']; ?>
					 <font color="#666666"> <?php echo $row_rs_mobileDetails['mobile_title']; ?></font>
					 <font color="#999999"> <?php echo $row_rs_mobileDetails['mobile_title']; ?></font>
					 <font color="#cccccc"> <?php echo $row_rs_mobileDetails['mobile_title']; ?></font>
					 <font color="#ffffff"> <?php echo $row_rs_mobileDetails['mobile_title']; ?></font>
	</span><br />
<br />
<table width="100%" cellpadding="10" cellspacing="0">
<tr>
<td align="left" valign="top"><?php echo $row_rs_mobileDetails['mobile_detail']; ?></td>
<td align="left" valign="top"><?php $img =  str_replace('<img  src="http://static.esato.com/gfx/phones/','<img  src="mobilepics/',$row_rs_mobileDetails['mobile_image']); 
$img = str_replace('alt="',' alt="'.$row_rs_mobileDetails['mobile_title'].$row_rs_mobileDetails['mobile_title'].$row_rs_mobileDetails['mobile_title'].$row_rs_mobileDetails['mobile_title'].$row_rs_mobileDetails['mobile_title'].$row_rs_mobileDetails['mobile_title'].$row_rs_mobileDetails['mobile_title'],$img);
echo $img;
?></td>
<td align="right" valign="top">
Want to Advertise Here Contact 
<a href="mailto:email@e-sarmad.com">email@e-sarmad.com</a><br />
Or<br />

<a href="mailto:sarmad811pk@yahoo.com">sarmad811pk@yahoo.com</a>
</td>
</tr></table>
</td></tr></table>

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
mysql_free_result($Recordset1);

mysql_free_result($rs_mobileDetails);
?>

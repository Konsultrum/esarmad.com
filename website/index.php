<?php require_once('Connections/conn2.php'); ?>
<?php require_once('Connections/conn1.php'); ?>
<?php
mysql_select_db($database_conn1, $conn1);
$query_rs_featuredmobiles = "SELECT * FROM mobile WHERE mobile.mobile_fp=1 ORDER BY mobile.mobile_title";
$rs_featuredmobiles = mysql_query($query_rs_featuredmobiles, $conn1) or die(mysql_error());
$row_rs_featuredmobiles = mysql_fetch_assoc($rs_featuredmobiles);
$totalRows_rs_featuredmobiles = mysql_num_rows($rs_featuredmobiles);
?>
<?php require_once('Connections/con_ar.php'); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>e-sarmad.com</title>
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
			<center>  <a href="http://www.webdesign.org?aff=sarmad811pk"><img src="http://www.mytemplatestorage.com/banners/1/1/wdl_728x90.gif" width="728" height="90" border="0" alt=""></a></center>
<br />
<table width="100%" border="0" cellspacing="10" cellpadding="0">
  <tr>
    <td align="left" valign="top" bgcolor="#FFFFFF" ><table width="100%" border="0" cellspacing="0" cellpadding="10">
      <tr>
        <td><span class="t3">Welcome of e-Sarmad.com!</span><br />
          <br />
          Bringing all things at one spot Name it and you have it. including.<br />
          <br />
          &nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp;8000+ PC Game Cheats<br />
		  &nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp;500+ Mobile Phone Specifications<br />
		  &nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp;8000+ Articles on Differnt Topics<br />
		  &nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp;1500+ OpenSource Script Directory etc.<br />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; count is still increasing...
<br /><br />

As you can gether this site is in its evolution phase and many more things are awaited to come like<br />
<br />
 &nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp;My Questions + Reviews<br />
 &nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp;Music + Horoscope <br />
 &nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp;Walpapers + Mobile Stuff <br />
 &nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp;Specification Directory<br />
  &nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;+ anything you can think of
<br />
<br />
I will encorage any sugustions and broken link tracks Mail Me at <a href="mailto:email@e-sarmad.com" class="t3">email@e-sarmad.com 
</a></td>
      </tr>
    </table></td>
	<td width="450" align="center" valign="bottom" bgcolor="#FFFFFF"><div align="center"><span class="t3">	  Cartoon Of The Day! Powered By <a href="http://blaugh.com/" alt="Comic of the Day" title="Comic of the Day" target="_blank" class="link2">blaugh.com</a> <br />
	  </span><br />
	  <br />
      <img src="http://blaugh.com/cartoons/061024_runs_notepad_fast.gif" width="450" alt="Ready for Windows Vista?" /></div></td>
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
<table width="100%" border="0" cellspacing="10" cellpadding="10">
<tr><td bgcolor="#FFFFFF">
<span class="t3">Featured Web Templates</span>
<table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
  <tr>
    <td><!-- MyTemplateStorage.com Affiliate Interface. -->
<script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface.php?bgcolor=%23FFFFFF&amp;sp=0&amp;ft=1&amp;ftt=14&amp;iw=0&amp;ih=0&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script>
<!-- End Of MyTemplateStorage.com Affiliate Interface. --></td>
    <td><!-- MyTemplateStorage.com Affiliate Interface. -->
<script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface.php?bgcolor=%23FFFFFF&amp;sp=0&amp;ft=2&amp;ftt=14&amp;iw=0&amp;ih=0&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script>
<!-- End Of MyTemplateStorage.com Affiliate Interface. --></td>
    <td><!-- MyTemplateStorage.com Affiliate Interface. -->
<script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface.php?bgcolor=%23FFFFFF&amp;sp=0&amp;ft=3&amp;ftt=14&amp;iw=0&amp;ih=0&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script>
<!-- End Of MyTemplateStorage.com Affiliate Interface. --></td>
    <td><!-- MyTemplateStorage.com Affiliate Interface. -->
<script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface.php?bgcolor=%23FFFFFF&amp;sp=0&amp;ft=4&amp;ftt=14&amp;iw=0&amp;ih=0&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script>
<!-- End Of MyTemplateStorage.com Affiliate Interface. --></td>
  </tr>
</table>
</td></tr>
</table>
<table width="100%" border="0" cellspacing="10" cellpadding="0">

  <tr>
    <td align="left" valign="top" bgcolor="#FFFFFF" ><table width="100%" border="0" cellspacing="0" cellpadding="10">
      <tr>
        <td width="50%" align="left" valign="top"><div align="center"><span class="t3"><br />
	  Corporate Partners</span>
</div>
          <br /> <table width="100%" border="0" cellspacing="10" cellpadding="0">
            <tr>
              <td><div align="center"><img src="images/teknotrik.jpg" alt="teknotrik enterprise" width="200" height="56" longdesc="http://teknotrik.com" /><br />
                TeknoTrik Enterprises is a Pakistan based software company specialized in custom   software development and consulting services to a wide range of industries. <br />
                visit <a href="http://www.teknotrik.com" target="_blank" class="link2">www.teknotrik.com </a>for more information </div></td>
              </tr>
            <tr>
              <td><div align="center"><img src="images/wirepaq.jpg" alt="Wirepaq Web hosting Solutios" width="200" height="58" longdesc="http://wirepaq.com" /><br />
                Teknotrik in claboration with wirepaq provides afordable and reliable webhosting   solutions to its customers! Visit <a href="http://www.wirepaq.com" target="_blank" class="link2">www.wirepaq.com </a>for more information </div></td>
              </tr>
          </table></td>
      </tr>
    </table></td>
	<td width="50%" align="left" valign="top" bgcolor="#FFFFFF"><div align="center"><span class="t3"><br />
	  Featured Mobile Phones Of this Week</span>
</div><br />
<table align="center" width="100%">
<?php do { ?>

<tr><td align="center" valign="top">


 <a href="mobile.php?type_id=<?php echo $row_rs_featuredmobiles['mobile_typeid']."&mobile_id=".$row_rs_featuredmobiles['mobile_id']; ?>" class="links"> 
<?php $img =  str_replace('<img  src="http://static.esato.com/gfx/phones/','<img  src="mobilepics/',$row_rs_featuredmobiles['mobile_image']); 
$img = str_replace('width="200"','height="70" border="0" ',$img);
echo $img; ?><br />
<?php echo $row_rs_featuredmobiles['mobile_title']; ?></a>
  </td><td align="center" valign="top"><?php if($row_rs_featuredmobiles = mysql_fetch_assoc($rs_featuredmobiles)) { ?>

   <a href="mobile.php?type_id=<?php echo $row_rs_featuredmobiles['mobile_typeid']."&mobile_id=".$row_rs_featuredmobiles['mobile_id']; ?>" class="links"> 
<?php $img =  str_replace('<img  src="http://static.esato.com/gfx/phones/','<img  src="mobilepics/',$row_rs_featuredmobiles['mobile_image']); 
$img = str_replace('width="200"','height="70" border="0" ',$img);
echo $img; ?><br />
<?php echo $row_rs_featuredmobiles['mobile_title']; ?></a><?php } ?>

  </td></tr>
  
  
  <?php } while ($row_rs_featuredmobiles = mysql_fetch_assoc($rs_featuredmobiles)); ?>
  </table>

<br />
<center>
<div align="right" style="width:90%"><a href="mobile.php" class="links"> >> View All</a></div><br />
</td>
  </tr>
</table>

			  	<center><!-- Begin: AdBrite -->
<script type="text/javascript">
   var AdBrite_Title_Color = '4C4C4C';
   var AdBrite_Text_Color = '000000';
   var AdBrite_Background_Color = 'FFFFFF';
   var AdBrite_Border_Color = 'FFFFFF';
</script>
<span style="white-space:nowrap;"><script src="http://ads.adbrite.com/mb/text_group.php?sid=589450&zs=3732385f3930" type="text/javascript"></script><!--
--><a target="_top" href="http://www.adbrite.com/mb/commerce/purchase_form.php?opid=589450&afsid=1"><img src="http://files.adbrite.com/mb/images/adbrite-your-ad-here-leaderboard.gif" style="background-color:#FFFFFF;border:none;padding:0;margin:0;" alt="Your Ad Here" width="14" height="90" border="0" /></a></span>
<!-- End: AdBrite -->	
			</center> 
			  </td>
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
mysql_free_result($rs_featuredmobiles);
?>

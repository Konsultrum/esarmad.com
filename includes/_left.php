
<?php
mysql_select_db($database_conn, $conn);
$query_rssw_cattype = "SELECT * FROM categorytype_scripts where cattype_status=1";
$rssw_cattype = mysql_query($query_rssw_cattype, $conn) or die(mysql_error());
$row_rssw_cattype = mysql_fetch_assoc($rssw_cattype);
$totalRows_rssw_cattype = mysql_num_rows($rssw_cattype);

mysql_select_db($database_conn, $conn);
$query_rs_articles = "SELECT * FROM category_article   ORDER BY cat_title ASC";
$rs_articles = mysql_query($query_rs_articles, $conn) or die(mysql_error());
$row_rs_articles = mysql_fetch_assoc($rs_articles);
$totalRows_rs_articles = mysql_num_rows($rs_articles);
?>
<link href="styles.css" rel="stylesheet" type="text/css" />


<table width="235" border="0" cellpadding="0" cellspacing="2" class="leftbg">
  <!---------------------------------------------------hardware menu starts here-------------->
  <!---------------------------------------------------software menu starts here-------------->
  <tr>
    <td height="30" align="center" valign="middle" class="t2"> Developer's Resources </td>
  </tr>
  <tr>
    <td ><table width="100%" border="0" cellspacing="1" cellpadding="0">
      <?php do { ?>
        <tr>
          <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.gif" alt="&gt;&gt;">&nbsp;&nbsp;
		  <a href="index.php?act=software&cat_typeid=<?php echo $row_rssw_cattype['cattype_id']; ?>" class="links" >
		  <?php echo $row_rssw_cattype['cattype_title']; ?>		  </a>
		  
		  


		  </td>
        </tr>
        <?php } while ($row_rssw_cattype = mysql_fetch_assoc($rssw_cattype)); ?>
		   <tr>     <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.gif" alt="&gt;&gt;">&nbsp;&nbsp; <a href="index.php?act=webtemplate"  class="links"  >Web Templates</a> </td>
      </tr>
    </table></td>
  </tr>
  <!---------------------------------------------------Entertainment menu starts here-------------->
  <tr>
    <td height="30" align="center" valign="middle"  class="t2">Entertainment</td>
  </tr>
  <tr>
    <td ><table width="100%" border="0" cellspacing="1" cellpadding="0">
      <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet1.gif" alt="&gt;&gt;">&nbsp;&nbsp; <a href="index.php?act=mobiles"  class="links"  >Moblie Specifications </a> </td>
      </tr>
      <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet1.gif" alt="&gt;&gt;">&nbsp;&nbsp; <a href="cheatbook.php"  class="links"  >PC Games Cheats/Walkthrougs </a> </td>
      </tr>
	        <tr>
				  	        <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet1.gif" alt="&gt;&gt;">&nbsp;&nbsp; <a href="cartoon.php"  class="links"  >Cartoon TV Shows </a> </td>
	  	        <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet1.gif" alt="&gt;&gt;">&nbsp;&nbsp; <a href="#"  class="links"  >Wallpapers (Coming Soon)</a> </td>
      </tr>

    </table></td>
  </tr>
  

  <!---------------------------------------------------Article Resources menu starts here-------------->

  <tr>
    <td height="30" align="center" valign="middle" class="t2">Article Resources </td>
  </tr>
  <tr>
    <td ><table width="100%" border="0" cellspacing="1" cellpadding="0">
      <?php do { ?>
        <tr>
            <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet2.gif" alt="&gt;&gt;" />&nbsp;&nbsp;  
			<a href="articles.php?cat_id=<?php echo $row_rs_articles['cat_id']; ?>"  class="links" ><?php echo $row_rs_articles['cat_title']; ?></a></td>
        </tr>
        <?php } while ($row_rs_articles = mysql_fetch_assoc($rs_articles)); ?>
		  
    </table></td>
  </tr>
  
  

</table>
<?php
mysql_free_result($rssw_cattype);

mysql_free_result($rs_articles);
?>

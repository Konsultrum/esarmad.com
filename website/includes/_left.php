
<?php
mysql_select_db($database_conn2, $conn2);
$query_rssw_cattype = "SELECT * FROM categorytype_scripts where cattype_status=1";
$rssw_cattype = mysql_query($query_rssw_cattype, $conn2) or die(mysql_error());
$row_rssw_cattype = mysql_fetch_assoc($rssw_cattype);
$totalRows_rssw_cattype = mysql_num_rows($rssw_cattype);

mysql_select_db($database_conn2, $conn2);
$query_rs_articles = "SELECT * FROM category_article   ORDER BY cat_title ASC";
$rs_articles = mysql_query($query_rs_articles, $conn2) or die(mysql_error());
$row_rs_articles = mysql_fetch_assoc($rs_articles);
$totalRows_rs_articles = mysql_num_rows($rs_articles);
?>

<table width="235" border="0" cellpadding="0" cellspacing="2" bgcolor="#FFFFFF">
  <tr>
    <td><img src="images/logo.png" alt="My Portal" width="235" height="148" longdesc="http://e-sarmad.com/"></td>
  </tr>
  <!---------------------------------------------------hardware menu starts here-------------->
  <!---------------------------------------------------software menu starts here-------------->
  <tr>
    <td height="30" align="center" valign="middle" bgcolor="#343327" class="t2"> Developer's Resources </td>
  </tr>
  <tr>
    <td bgcolor="#FFFFFF"><table width="100%" border="0" cellspacing="1" cellpadding="0">
      <?php do { ?>
        <tr>
          <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp;
		  <a href="software.php?cattype_id=<?php echo $row_rssw_cattype['cattype_id']; ?>" class="links" >
		  <?php echo $row_rssw_cattype['cattype_title']; ?>		  </a></td>
        </tr>
        <?php } while ($row_rssw_cattype = mysql_fetch_assoc($rssw_cattype)); ?>
    </table></td>
  </tr>
  <!---------------------------------------------------Entertainment menu starts here-------------->
  <tr>
    <td height="30" align="center" valign="middle" bgcolor="#343327" class="t2">Entertainment</td>
  </tr>
  <tr>
    <td bgcolor="#FFFFFF"><table width="100%" border="0" cellspacing="1" cellpadding="0">
      <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="mobile.php"  class="links"  >Moblie Specifications </a> </td>
      </tr>
      <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="cheatbook.php"  class="links"  >PC Games Cheats/Walkthrougs </a> </td>
      </tr>
	        <tr>
				  	        <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="cartoon.php"  class="links"  >Cartoon TV Shows </a> </td>
	  	        <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="#"  class="links"  >Wallpapers (Coming Soon)</a> </td>
      </tr>
	   	    <tr>
        <td height="18" align="center">
	  <script type="text/javascript"><!--
google_ad_client = "pub-2047804720965178";
/* 200x200, created 2/24/08 */
google_ad_slot = "5869930853";
google_ad_width = 200;
google_ad_height = 200;
//-->
</script>
<script type="text/javascript"
src="http://pagead2.googlesyndication.com/pagead/show_ads.js">
</script>

</td></tr>
    </table></td>
  </tr>
  <!---------------------------------------------------Web Templates menu starts here-------------->

<tr>
    <td height="30" align="center" valign="middle" bgcolor="#343327" class="t2">Web Templates</td>
  </tr>
  <tr>
    <td bgcolor="#FFFFFF"><table width="100%" border="0" cellspacing="1" cellpadding="0">
      <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="templates_website.php"  class="links"  >Website Templates </a> </td>
      </tr>
	        <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="templates_swish.php"  class="links"  >SWiSH Templates </a> </td>
      </tr>
	        <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="templates_php_nuke.php"  class="links"  >PHP-Nuke Templates </a> </td>
      </tr>
	        <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="templates_iconset.php"  class="links"  >Icon Sets </a> </td>
      </tr>
	        <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="templates_wordpress.php"  class="links"  >WordPress Themes	</a> </td>
      </tr>
	        <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="templates_joomla.php"  class="links"  >Joomla Templates </a> </td>
      </tr>
	        <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="templates_flash.php"  class="links"  >Flash Templates</a> </td>
      </tr>
	        <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="templates_logo.php"  class="links"  >Logo Templates</a> </td>
      </tr>
	        <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="templates_oscommerce.php"  class="links"  >osCommerce Templates</a> </td>
      </tr>
	        <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="templates_phpbb.php"  class="links"  >PhpBB Templates</a> </td>
      </tr>
	        <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="templates_cre_loaded.php"  class="links"  >CRE Loaded Templates</a> </td>
      </tr>
	        <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="templates_mambo.php"  class="links"  >Mambo Templates</a> </td>
      </tr>
	        <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="templates_flash_intro.php"  class="links"  >Flash Intro Templates</a> </td>
      </tr>
	        <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="templates_corporate_id.php"  class="links"  >Corporate Identity</a> </td>
      </tr>
	  	        <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="templates_logo_sets.php"  class="links"  >Logosets</a> </td>
      </tr>
	  	        <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="templates_zencart.php"  class="links"  >ZenCart Templates</a> </td>
      </tr>
	  	        <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="templates_dynamic_flash_gallary.php"  class="links"  >Dynamic Flash Photo Galleries</a> </td>
      </tr>
	  	        <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="templates_alltypes.php"  class="links"  >All Types</a> </td>
      </tr>
	  	        <tr>
        <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;">&nbsp;&nbsp; <a href="templates_free.php"  class="links"  >Free Samples</a> </td>
      </tr>
	  

    </table></td>
  </tr>

  <!---------------------------------------------------Article Resources menu starts here-------------->

  <tr>
    <td height="30" align="center" valign="middle" bgcolor="#343327"  class="t2">Article Resources </td>
  </tr>
  <tr>
    <td ><table width="100%" border="0" cellspacing="1" cellpadding="0">
      <?php do { ?>
        <tr>
            <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.png" alt="&gt;&gt;" />&nbsp;&nbsp;  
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

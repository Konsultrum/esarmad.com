

<?php
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  $theValue = (!get_magic_quotes_gpc()) ? addslashes($theValue) : $theValue;

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? "'" . doubleval($theValue) . "'" : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}
function software_theme(){
require_once('Connections/conn.php');

global $user, $logged_in, $globals, $AEF_SESS, $theme, $l;
global $categories, $forums, $active, $anonymous, $guests, $mostactive, $mostactive_ever, $inboards, $latest_mem, $active, $activebots, $pm, $onload, $dmenus, $online_today, $recent_posts, $user_groups;
	$page_title='';
	//The header

	
	mysql_select_db($database_conn, $conn);
$query_rssw_cattype = "SELECT * FROM categorytype_scripts where cattype_status=1";
$rssw_cattype = mysql_query($query_rssw_cattype, $conn) or die(mysql_error());
$row_rssw_cattype = mysql_fetch_assoc($rssw_cattype);
$totalRows_rssw_cattype = mysql_num_rows($rssw_cattype);

///////////////////////////////////////////////	
			
///////////////////////////////////////////////	
			
///////////////////////////////////////////////	
			
///////////////////////////////////////////////	
			
			$script_id=-1;
			if(trim($_GET['script_id']) != '')
			{
				$script_id=trim($_GET['script_id']);
			}
			mysql_select_db($database_conn, $conn);
			$query_rs2 = sprintf("SELECT * FROM scripts WHERE script_id = %s ORDER BY script_title ASC", $script_id);
			$rs2 = mysql_query($query_rs2, $conn) or die(mysql_error());
			$row_rs2 = mysql_fetch_assoc($rs2);
			$totalRows_rs2 = mysql_num_rows($rs2);
			$page_title=$row_rs2['script_title'];


///////////////////////////////////////////////	
			
///////////////////////////////////////////////	
			
///////////////////////////////////////////////	
			
///////////////////////////////////////////////	
			
///////////////////////////////////////////////	
			


			$colname_rs = "-1";
			if (isset($_GET['cat_typeid'])) {
			$colname_rs = (get_magic_quotes_gpc()) ? $_GET['cat_typeid'] : addslashes($_GET['cat_typeid']);
			}
			mysql_select_db($database_conn, $conn);
		//	$query_rs = sprintf("SELECT cat_id, cat_title, cat_typeid,  cattype_title FROM category_scripts,categorytype_scripts  WHERE cat_status = 1 and cat_typeid = cattype_id and cat_typeid = %s", $colname_rs);
			$query_rs = sprintf("SELECT cat_id, 
										cat_title, 
										cat_typeid,  
										cattype_title, 
										count(script_id) as num_scripts
										FROM categorytype_scripts,
										category_scripts left join scripts on cat_id=script_catid  WHERE cat_status = 1 and cat_typeid = cattype_id and cat_typeid = %s group by cat_id,cat_title,cat_typeid,cattype_title", $colname_rs);
			$rs = mysql_query($query_rs, $conn) or die(mysql_error());
			$row_rs = mysql_fetch_assoc($rs);
			$totalRows_rs = mysql_num_rows($rs);
			if($totalRows_rs>0)
			{
			$page_title=$row_rs['cattype_title'];
			}
///////////////////////////////////////////////	
			
///////////////////////////////////////////////	
			
///////////////////////////////////////////////	
			
///////////////////////////////////////////////	
			
			
			
			
			
			$colname_rs1 = "-1";
			if (isset($_GET['cat_id'])) {
			$colname_rs1 = (get_magic_quotes_gpc()) ? $_GET['cat_id'] : addslashes($_GET['cat_id']);
			}
			mysql_select_db($database_conn, $conn);
			$query_rs1 = sprintf("SELECT script_id, script_catid, script_title, script_detail, script_developmentstatus, script_license, script_os, script_environment, script_author, script_translation, script_downloadlink, script_visitlink, script_visited, script_thumbsup, script_thumbsdown, category_scripts.cat_title, categorytype_scripts.cattype_title FROM scripts, category_scripts , categorytype_scripts WHERE script_catid = %s  AND scripts.script_catid=category_scripts.cat_id AND category_scripts.cat_typeid =categorytype_scripts.cattype_id", $colname_rs1);
			$rs1 = mysql_query($query_rs1, $conn) or die(mysql_error());
			$row_rs1 = mysql_fetch_assoc($rs1);
			$totalRows_rs1 = mysql_num_rows($rs1);
			if($totalRows_rs1>0)
			{
				$page_title=$page_title.' - '. $row_rs1['cat_title'];
			}


///////////////////////////////////////////////	
			
///////////////////////////////////////////////	
			
///////////////////////////////////////////////	
			
///////////////////////////////////////////////	
			
//$row_rs['cattype_title']
	aefheader('Free Open Source Scripts for Direct Download - '.$page_title);
	




	echo '
	<table width="98%" align="center" cellpadding="0" cellspacing="0" >
	<tr>
	<td width="235" valign="top" class="miimg" >';
	
	
///////////////////////////////////////////////	
			
///////////////////////////////////////////////	
			
///////////////////////////////////////////////	
			
	echo '<table width="235" border="0" cellpadding="0" cellspacing="2" >
  <tr>
    <td height="30" align="center" valign="middle"> Developer\'s Resources </td>
  </tr>
  <tr>
    <td ><table width="100%" border="0" cellspacing="1" cellpadding="0">';
      do { 
      echo ' <tr>
          <td height="18">&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/bullet.gif" alt="&gt;&gt;">&nbsp;&nbsp;
		  <a href="index.php?act=software&cat_typeid='.$row_rssw_cattype['cattype_id'].'" class="links" >
		  <font class="colorwhite">'. $row_rssw_cattype['cattype_title'].'</font></a>
		  </td>
        </tr>
      ';
	  } while ($row_rssw_cattype = mysql_fetch_assoc($rssw_cattype)); 
	  echo '
		  
    </table></td>
  </tr></table>';
  
  
  
///////////////////////////////////////////////	
			


///////////////////////////////////////////////	
			
///////////////////////////////////////////////	
			
  
	echo '</td><td valign="top">';
	
///////////////////////////////////////////////	
			
///////////////////////////////////////////////	
			
///////////////////////////////////////////////	
			
///////////////////////////////////////////////	
	if(isset($_GET['script_id']))
{			
echo '<br />
<table width="98%" align="center" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td class="cbg">&nbsp;&nbsp;'.$row_rs2['script_title'].' - Free Open Source Script for Direct Download</td>
  </tr>
  <tr>
    <td class="mifor">';
	
echo '
<table width="100%" align=center border="0" cellspacing="0" cellpadding="5" class="cbgbor">

<tr align="center">
	<td class="cbg1" width="6%">&nbsp;</td>
	<td class="cbg1" width="75%">Title</td>
	<td class="cbg1" width="10%">Ups</td>
	<td class="cbg1" width="9%">Downs</td>
	</tr>

';


   echo '<tr>
    <td class="miimg" valign="top" align="center"><img src="'.$theme['images'].'arrow-orange-not.gif"></td>
    <td  class="mifor" ><h1><font class="coloryellow">'.$row_rs2['script_title'].'</font></h1>'.$row_rs2['script_detail'].'
	<br />         <br />  
<b>Development Status:</b> '.
$row_rs2['script_developmentstatus'].'
<br />

<b>License:</b>&nbsp;&nbsp;&nbsp; '.$row_rs2['script_license'].'<br />
<b>Operating System:</b>&nbsp;&nbsp;&nbsp; '.$row_rs2['script_os'].'<br />
<b>Environment:</b>&nbsp;&nbsp;&nbsp; '.$row_rs2['script_environment'].'<br />
<b>Author:</b>&nbsp;&nbsp;&nbsp; '.$row_rs2['script_author'].'<br />
<b>Translations:</b>&nbsp;&nbsp;&nbsp; '.$row_rs2['script_translation'].'<br /><br />

<b>Visited:</b> '.$row_rs2['script_visited'].' times<br />
<center>
<h2><a href="'.$row_rs2['script_visitlink'].'" target="_blank"><font class="coloryellow">Visit</font></a> - 
<a href="'.$row_rs2['script_downloadlink'].'" target="_blank"><font class="coloryellow">Download</font></a></h2>
</center>
	
	</td>
    <td class="mitop">'.$row_rs2['script_thumbsup'].'</td>
	<td class="miposts">'.$row_rs2['script_thumbsdown'].'</td>
  </tr>';
  
   echo '
</table>
';
$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
  $insertSQL = sprintf("INSERT INTO comments_scripts (comment_script_id, comment_name, comment_email, comment_text, comment_date) VALUES (%s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['comment_script_id'], "int"),
                       GetSQLValueString($_POST['comment_name'], "text"),
                       GetSQLValueString($_POST['comment_email'], "text"),
                       GetSQLValueString($_POST['comment_text'], "text"),
                       GetSQLValueString($_POST['comment_date'], "date"));

  mysql_select_db($database_conn, $conn);
  $Result1 = mysql_query($insertSQL, $conn) or die(mysql_error());

/*  $insertGoTo = "index.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));*/
}


			mysql_select_db($database_conn, $conn);
			$query_rs5 =sprintf("SELECT * FROM comments_scripts WHERE comment_script_id = %s ORDER BY comment_id ASC LIMIT 0 , 10", $script_id);
			$rs5 = mysql_query($query_rs5, $conn) or die(mysql_error());
			$row_rs5 = mysql_fetch_assoc($rs5);
			$totalRows_rs5 = mysql_num_rows($rs5);
	if($totalRows_rs5 >0)
{		do{	
echo '<center> <div style="width:80%; padding:10px; background-color:#000000" align="left"><br><b>By '.$row_rs5['comment_name'].'</b><br>
<font class="colorwhite">'.$row_rs5['comment_text'].'<br>Date: '.$row_rs5['comment_date'].'</div></center>';

  } while ($row_rs5 = mysql_fetch_assoc($rs5)); 
}
mysql_free_result($rs5);	


echo '<form method="post" name="form1" action="'. $editFormAction.'">
  <table align="center">
    <tr valign="baseline">
      <td nowrap align="right">Name:</td>
      <td><input type="text" name="comment_name" value="" size="32"></td>
    </tr>
    <tr valign="baseline">
      <td nowrap align="right">Email:</td>
      <td><input type="text" name="comment_email" value="" size="32"></td>
    </tr>
    <tr valign="baseline">
      <td nowrap align="right" valign="top">Comment:</td>
      <td><textarea name="comment_text" cols="50" rows="5"></textarea>
      </td>
    </tr>
    <tr valign="baseline">
      <td nowrap align="right">&nbsp;</td>
      <td><input type="submit" value="submit"></td>
    </tr>
  </table>
  <input type="hidden" name="comment_script_id" value="'.$_GET['script_id'].'">
  <input type="hidden" name="comment_date" value="'.date("Y-m-d").'">
  <input type="hidden" name="MM_insert" value="form1">
</form>';



		echo '</td>
  </tr>
</table>';
 }
////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////////////////



if(isset($_GET['cat_typeid']))
{
echo '<br /><table width="98%" align="center" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td class="cbg">&nbsp;&nbsp;Free Open Source Scripts For Download  - '.$row_rs['cattype_title'].'</td>
  </tr>
  <tr>
    <td class="mifor">';
	
	
	
	
 echo '<table width="100%" align=center border="0" cellspacing="0" cellpadding="5" class="cbgbor">';
 do {
 

 
 echo '
  <tr>
    <td>&nbsp;&nbsp; <a href="index.php?act=software&cat_typeid='.$row_rs['cat_typeid'] .'&cat_id='.$row_rs['cat_id'] .'"><font class="colorwhite">'. $row_rs['cat_title'].'</font></a> - '.$row_rs['num_scripts'].'</td>';
	$row_rs = mysql_fetch_assoc($rs);
echo '
    <td>&nbsp;&nbsp; <a href="index.php?act=software&cat_typeid='.$row_rs['cat_typeid'] .'&cat_id='.$row_rs['cat_id'] .'"><font class="colorwhite">'. $row_rs['cat_title'].'</font></a> - '.$row_rs['num_scripts'].'</td>';
	$row_rs = mysql_fetch_assoc($rs);
echo '    
    <td>&nbsp;&nbsp; <a href="index.php?act=software&cat_typeid='.$row_rs['cat_typeid'] .'&cat_id='.$row_rs['cat_id'] .'"><font class="colorwhite">'. $row_rs['cat_title'].'</font></a> - '.$row_rs['num_scripts'].'</td>
  </tr>';
 
 
 


  } while ($row_rs = mysql_fetch_assoc($rs)); 

echo "</table>";

	echo '</td>
  </tr>
</table>';
}
	/////////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////////
	
if(isset($_GET['cat_id']))
{	
echo '<br />
<table width="98%" align="center"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td class="cbg">&nbsp;&nbsp;'.$totalRows_rs1.' Records Found in '.$page_title.'</td>
  </tr>
  <tr>
    <td class="mifor">';

	
	
echo '
<table width="100%" align=center border="0" cellspacing="0" cellpadding="5" class="cbgbor">

<tr align="center">
	<td class="cbg1" width="6%">&nbsp;</td>
	<td class="cbg1" width="75%">Title</td>
	<td class="cbg1" width="10%">Ups</td>
	<td class="cbg1" width="9%">Downs</td>
	</tr>

';
 
 
 
 do {
 

   echo '<tr>
    <td class="miimg" ><img src="'.(($forums[$c][$f]['fimage']) ? $forums[$c][$f]['fimage'] : (($forums[$c][$f]['is_read']) ? $theme['images'].'arrow-orange.gif' : $theme['images'].'arrow-orange-not.gif')).'"></td>
    <td  class="mifor" ><h2><a href="index.php?act=software&script_id='.$row_rs1['script_id'].'"><font class="coloryellow">'.$row_rs1['script_title'].'</font></a></h2>'.substr($row_rs1['script_detail'],0,100).'...</td>
    <td class="mitop">'.$row_rs1['script_thumbsup'].'</td>
	<td class="miposts">'.$row_rs1['script_thumbsdown'].'</td>
  </tr>';
    } while ($row_rs1 = mysql_fetch_assoc($rs1)); 
   echo '
</table>
';

		echo '</td>
  </tr>
</table>';



}


//////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////

echo '<br /><center>
<div align="justify" style="width:98%;"><b>Corporate Partners</b> 
<br><br />
<br />

<b>TeknoTrik Enterprises</b><font class="colorwhite"> is a Pakistan based software company specialized in custom software development and consulting services to a wide range of industries. visit <a href="http://www.teknotrik.com" target=_blank ><font class="coloryellow">www.teknotrik.com</font></a> for more information 
<br />

<br />

Teknotrik in claboration with </font><b>Wirepaq</b><font class="colorwhite">  provides afordable and reliable webhosting solutions to its customers! Visit 
<a href="http://www.wirepaq.com" target=_blank><font class="coloryellow">www.wirepaq.com</font></a> for more information</font></div></center><br>';
///////////////////////////////





echo '
<table width="98%" align=center border="0" cellspacing="0" cellpadding="0" class="cbgbor">
<tr align="center">
	<td class="cbg1" width="6%">&nbsp;</td>
	<td class="cbg1" width="94%">Latest Addions in free to download open source scripts</td>
	</tr>';
	mysql_select_db($database_conn, $conn);
			$query_rs3 = sprintf("SELECT * 
			FROM scripts 
			ORDER BY script_id DESC 
			LIMIT 0 , 20");
			$rs3 = mysql_query($query_rs3, $conn) or die(mysql_error());
			$row_rs3 = mysql_fetch_assoc($rs3);
			$totalRows_rs3 = mysql_num_rows($rs3);
do{
   echo '<tr>
    <td  valign="top" >&nbsp;<img src="'.$theme['images'].'arrow-orange.gif" height=7>&nbsp;</td>
    <td  ><a href="index.php?act=software&script_id='.$row_rs3['script_id'].'"><font class="coloryellow">'.$row_rs3['script_title'].'</font></a>
	</td>
  </tr>';
  } while ($row_rs3 = mysql_fetch_assoc($rs3)); 
   echo '
</table>
';

mysql_free_result($rs3);	


//////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////



	
	echo '</td></tr></table>';

aeffooter();

}


mysql_free_result($rs);
mysql_free_result($rssw_cattype);
mysql_free_result($rs1);
mysql_free_result($rs2);
?>

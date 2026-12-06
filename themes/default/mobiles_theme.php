
<?php

function mobiles_theme(){
require_once('Connections/conn.php');

mysql_select_db($database_conn, $conn);
$query_rsmobiletype = "SELECT mobiletype.mtype_id, mobiletype.type_image, mobiletype.type_title, count(mobilephones.mobile_t_id) as num_mobile FROM mobiletype left join mobilephones on mtype_id=mobile_t_id  group by  mobiletype.mtype_id, mobiletype.type_image, mobiletype.type_title  Order by mobiletype.type_title ";
$rsmobiletype = mysql_query($query_rsmobiletype, $conn) or die(mysql_error());
$row_rsmobiletype = mysql_fetch_assoc($rsmobiletype);
$totalRows_rsmobiletype = mysql_num_rows($rsmobiletype);



$colname_rsmobiles = "-1";
if (isset($_GET['typeid'])) {
  $colname_rsmobiles = (get_magic_quotes_gpc()) ? $_GET['typeid'] : addslashes($_GET['typeid']);
}
mysql_select_db($database_conn, $conn);
$query_rsmobiles = sprintf("SELECT mobile_id, mobile_title, mobile_image, mobiletype.type_image, mobiletype.type_title, mobiletype.mtype_id
FROM mobilephones, mobiletype
WHERE mobile_t_id = %s and mobile_t_id=mtype_id order by mobile_title", $colname_rsmobiles);
$rsmobiles = mysql_query($query_rsmobiles, $conn) or die(mysql_error());
$row_rsmobiles = mysql_fetch_assoc($rsmobiles);
$totalRows_rsmobiles = mysql_num_rows($rsmobiles);


$colname_rsmobiledetail = "-1";
if (isset($_GET['mobileid'])) {
  $colname_rsmobiledetail = (get_magic_quotes_gpc()) ? $_GET['mobileid'] : addslashes($_GET['mobileid']);
}
mysql_select_db($database_conn, $conn);
$query_rsmobiledetail = sprintf("SELECT * FROM mobilephones WHERE mobile_id = %s order by mobile_title", $colname_rsmobiledetail);
$rsmobiledetail = mysql_query($query_rsmobiledetail, $conn) or die(mysql_error());
$row_rsmobiledetail = mysql_fetch_assoc($rsmobiledetail);
$totalRows_rsmobiledetail = mysql_num_rows($rsmobiledetail);

global $user, $logged_in, $globals, $AEF_SESS, $theme, $l;
global $categories, $forums, $active, $anonymous, $guests, $mostactive, $mostactive_ever, $inboards, $latest_mem, $active, $activebots, $pm, $onload, $dmenus, $online_today, $recent_posts, $user_groups;
$pagetitle='Mobile Phone Specifications and Details';
if($totalRows_rsmobiles > 0)
{
$pagetitle= 'Latest Mobile Phones by ' . $row_rsmobiles['type_title'];
}
if($totalRows_rsmobiledetail > 0)
{
$pagetitle=$row_rsmobiledetail['mobile_title']. ' Mobile Phone Specifications and Details';
}
	aefheader($pagetitle);	
	echo ' <script src="jquery.js" type="text/javascript"></script>
<script src="main.js" type="text/javascript"></script>
<script language="JavaScript">
<!--
function helpW( strURL )
{
window.open( "http://gsmarena.com/help/" + strURL, "_blank", "toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=yes,resizable=no,width=350,height=310" );
}
//-->
</script>
<style>

/*  */

#screenshot{
	position:absolute;
	border:1px solid #333;
	background:#333;
	padding:5px;
	display:none;
	color:#fff;
	}
.resize #main {
	width: 563px;
}

.resize #side {
	width: 135px;
	voice-family: "\"}\""; 
	width: 125px;
}

.x {top:0;}

#ttl {
	margin-bottom: 9px;
}

#specs-info {
	float: left;
	width: 155px;
}

#specs-cp-pic {
	padding: 7px;
	background: #F1EFEF;
}

#specs-cp-pic a img {
	display: block;
}

#specs-cp-pic img {
	border: solid 1px #333333;
}

#specs-cp-pic a:hover img {
	border: solid 1px #333333;
}

#specs-cp li a {
	padding-left: 18px;
	background-repeat: no-repeat;
	background-position: 0 4px;
	border-bottom: solid 1px #333333;
}

#specs-cp a:hover { 
	background-color: #0e1010;
}

#specs-cp-review strong {
	display: block;
}

#specs-buyhere li {
	display: inline;
}
#content-container {
	float: left;
	clear: right;
	border-left: solid 9px #333333;
	voice-family: "\"}\""; 
	width: 399px;
}

.x {top:0;}

#specs-list {
	border-bottom: solid 9px #111111;
}
#specs-list table {
width:100%;
}

#specs-list table td {
padding:5px;
}

#specs-list p {
	padding: 4px 6px;
	font-size: 13px;
	background: #111111;
	border-bottom: solid 1px #333333;
}

#specs-list p a {
	color: #7D7464;
	text-decoration: underline;
}

#specs-list table {
	background: #111111;
	border-top: solid 1px #333333;
	border-bottom: solid 1px #333333;
}

#specs-list caption {
	display: none;
}

#specs-list th,
#specs-list td {
	padding: 1px 6px;
	font: 13px Arial;
	vertical-align: top;
}

#specs-list th {
	width: 100px;
	font-weight: bold;
	text-transform: uppercase;
	color: #dddddd;
	border-right: solid 1px #111111;
}

#specs-list td {
	background: #222222;
	border-bottom: solid 1px #333333;
}

#specs-list td.ttl {
	width: 80px;
	font-weight: bold;
	color: #cccccc;
}

#specs-list td.ttl a {
	color: #cccccc;
}

#specs-list td.nfo ul {
	margin-left: 16px;
}

#specs-list td.nfo a {
	color: #dddddd;
	text-decoration: underline;
}

#specs-list td.nfo li {
	padding: 1px 0;
	list-style-type: disc;
}
#specs-list td.nfo{
width:400px;
}


#all-phones ul {
	height: 178px;
	overflow: auto;
}
/*  */
</style>';
	

	echo '<table width="100%" align="center" cellpadding="0" cellspacing="9" >
	<tr><td valign="top" width="250">';
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////


echo '
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td class="tdhead"><h1>Mobiles by Brand Name</h1></td>
  </tr>
  <tr>
    <td class="tdbody">';
 echo '<table width="100%" align=center border="0" cellspacing="0" cellpadding="9" >';
         do { 

 echo '<tr><td >';
 echo ' <a href="index.php?act=mobiles&typeid='. $row_rsmobiletype['mtype_id'].'" >'. $row_rsmobiletype['type_title'].'</a> ';
 echo '</td><td align="right"> <a href="index.php?act=mobiles&typeid='. $row_rsmobiletype['mtype_id'].'" ><img src="mobileimages/'.$row_rsmobiletype['type_image'] .'" alt="'.$row_rsmobiletype['type_title'].'" border="0" ></a></td></tr>';
 if($row_rsmobiletype = mysql_fetch_assoc($rsmobiletype))
 {
 echo '<tr><td style="background:#333333;">';
 echo ' <a href="index.php?act=mobiles&typeid='. $row_rsmobiletype['mtype_id'].'" >'. $row_rsmobiletype['type_title'].'</a> ';
 echo '</td><td  style="background:#333333;" align="right"> <a href="index.php?act=mobiles&typeid='. $row_rsmobiletype['mtype_id'].'" ><img src="mobileimages/'.$row_rsmobiletype['type_image'] .'" alt="'.$row_rsmobiletype['type_title'].'" border="0" ></a></td></tr>';}
     } while ($row_rsmobiletype = mysql_fetch_assoc($rsmobiletype)); 

echo  '</table>';

	echo '</td>
  </tr>
</table>';

echo '</td><td valign="top">';

///////////////////////uper box starts here

if($totalRows_rsmobiles > 0 && $totalRows_rsmobiledetail <= 0)
{
echo '<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td class="tdhead"><h1>Mobile Phones by '.$row_rsmobiles['type_title'].'</h1></td>
  </tr>
  <tr>
    <td class="tdbody">';
 echo '<table width="100%" align=center border="0" cellspacing="0" cellpadding="9" >';
 

do {  
echo '<tr>';
 
 echo '<td >';
echo '<a href="index.php?act=mobiles&typeid='. $row_rsmobiles['mtype_id'].'&mobileid='.$row_rsmobiles['mobile_id'].'"  rel="mobileimages/'. $row_rsmobiles['mobile_image'].'" class="screenshot" title="'.$row_rsmobiles['mobile_title'].'" >';
echo $row_rsmobiles['mobile_title'];
echo '</a>  ';
echo  '</td>'; 

 echo '<td >';
 if($row_rsmobiles = mysql_fetch_assoc($rsmobiles))
{echo '<a href="index.php?act=mobiles&typeid='. $row_rsmobiles['mtype_id'].'&mobileid='.$row_rsmobiles['mobile_id'].'"  rel="mobileimages/'. $row_rsmobiles['mobile_image'].'" class="screenshot" title="'.$row_rsmobiles['mobile_title'].'" >';
echo $row_rsmobiles['mobile_title'];
echo '</a>';}
echo  '</td>';


 echo '<td >';
 if($row_rsmobiles = mysql_fetch_assoc($rsmobiles))
{echo '<a href="index.php?act=mobiles&typeid='. $row_rsmobiles['mtype_id'].'&mobileid='.$row_rsmobiles['mobile_id'].'"  rel="mobileimages/'. $row_rsmobiles['mobile_image'].'" class="screenshot" title="'.$row_rsmobiles['mobile_title'].'" >';
echo $row_rsmobiles['mobile_title'];
echo '</a>';}
echo  '</td>';


 echo '<td >';
 if($row_rsmobiles = mysql_fetch_assoc($rsmobiles))
{echo '<a href="index.php?act=mobiles&typeid='. $row_rsmobiles['mtype_id'].'&mobileid='.$row_rsmobiles['mobile_id'].'"  rel="mobileimages/'. $row_rsmobiles['mobile_image'].'" class="screenshot" title="'.$row_rsmobiles['mobile_title'].'" >';
echo $row_rsmobiles['mobile_title'];
echo '</a>';}
echo  '</td>';


 echo '<td>';
 if($row_rsmobiles = mysql_fetch_assoc($rsmobiles))
{echo '<a href="index.php?act=mobiles&typeid='. $row_rsmobiles['mtype_id'].'&mobileid='.$row_rsmobiles['mobile_id'].'"  rel="mobileimages/'. $row_rsmobiles['mobile_image'].'" class="screenshot" title="'.$row_rsmobiles['mobile_title'].'" >';
echo $row_rsmobiles['mobile_title'];
echo '</a>';}
echo  '</td>';






echo '</tr>';

 } while ($row_rsmobiles = mysql_fetch_assoc($rsmobiles)); 
     
 echo '</table>';

	echo '</td>
  </tr>
</table>';
}
/////////////////////////////////////////////////////////////////////////////////

///////////////////////////////////////////uper box ends here///////////////


if($totalRows_rsmobiledetail > 0)
{
echo '
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td class="tdhead"><h1>'.$row_rsmobiledetail['mobile_title'].' - Detailed Mobile Phone Specification</h1></td>
  </tr>
  <tr>
    <td class="tdbody">';
 echo '<table width="100%" align=center border="0" cellspacing="0" cellpadding="9" >';
 
echo '<tr><td align="left"><div id="specs-list" >';
echo $row_rsmobiledetail['mobile_detail'];
echo  '</div></td>
<td align=center valign=top><img src="mobileimages/'.$row_rsmobiledetail['mobile_image'].'" alt="'.$row_rsmobiledetail['mobile_title'].'" >
<br>&nbsp;<br>&nbsp;
<script type="text/javascript"><!--
google_ad_client = "pub-2047804720965178";
/* 160x600, created 3/12/09 */
google_ad_slot = "5391397698";
google_ad_width = 160;
google_ad_height = 600;
//-->
</script>
<script type="text/javascript"
src="http://pagead2.googlesyndication.com/pagead/show_ads.js">
</script>


</td>
</tr>';
     
 echo '</table>';
 echo '</td>
  </tr>
</table>';

}
///////////////////////////////////////////////////////////////////////////////////




	echo '</td></tr></table>';

aeffooter();
mysql_free_result($rsmobiletype);

mysql_free_result($rsmobiledetail);

mysql_free_result($rsmobiles);
}


?>

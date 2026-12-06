<?php  ?>
<?php





function links()
{
	$links='';
	if(isset($_GET['act']))
	{
		$val = $_GET['act'];
		if($val=='downloads')		
		{
			$links=downloadlinks();
		}
		else if($val=='developers')		
		{
			$links=developerslinks();
		}
		else if($val=='entertainment')		
		{
			$links=entertianmentlinks();
		}
		else if($val=='technology')		
		{
			$links=technologylinks();
		}
		else if($val=='article')		
		{
			$links=articlelinks();
		}
		else if($val=='quick')		
		{
			$links=quicklinks();
		} 
		else if($val=='faq')		
		{
			$links=faqlinks();
		} 
		else	
		{
			$links=homelinks();
		} 
	
	}
	else 
	{
		$links=homelinks();
	}
	return $links;
}


function homelinks()
{
	$links = '';
	return $links;
}
function downloadlinks()
{
	$links = 'MP3 & Audio Software | 
Video Software | 
Antivirus, Firewall, & Spyware | 
Utilities & Drivers | 
Graphic Design Tools | 
Business Software | 
Productivity Software | 
Home Software | 
Educational Software | 
Software Basics | 
Browsers | 
Networking Software | 
Chat, VoIP & Email | 
Windows Starter Kit';
	return $links;
}
function developerslinks()
{
	$links = '';
	return $links;
}
function entertianmentlinks()
{
	$links = '';
	return $links;
}
function technologylinks()
{
	$links = '';
	return $links;
}
function articlelinks()
{
		require_once('Connections/conn.php');
		mysql_select_db($database_conn, $conn);
		$query_rslinks = "SELECT * FROM category_article";
		$rslinks = mysql_query($query_rslinks, $conn) or die(mysql_error());
		$row_rslinks = mysql_fetch_assoc($rslinks);
		$totalRows_rslinks = mysql_num_rows($rslinks);
		$links = '';
		
		do { 
		$links = $links.' | <a href="index.php?act=articles$articletype_id='.$row_rslinks['cat_id'].'"><font class="colorwhite">'. 
		$row_rslinks['cat_title']			
				.'</font></a>';
		} while ($row_rslinks = mysql_fetch_assoc($rslinks)); 
		$links = substr($links, 3);
		mysql_free_result($rslinks);
		return $links;
}
function quicklinks()
{
	$links = '';
	return $links;
}
function faqlinks()
{
	$links = '';
	return $links;
}





?>

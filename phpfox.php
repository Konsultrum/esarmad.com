<?php

error_reporting(E_ALL);

if ( function_exists('session_start') )
{
	session_start();
}

class test_konsort
{
 	var $html = null;

 	var $home = "http://clients.phpfox.com/";

 	var $version_home = "http://www.phpfox.com/version.php";

 	var $script_build = "4";

 	var $script_build_release = "1182672869";

 	function test_konsort()
 	{
 	}

 	function get_version()
 	{
 		static $version = '';

 		if ($version)
 		{
 			return $version;
 		}

 		if (function_exists('file_get_contents') && ini_get('allow_url_fopen'))
 		{
 			$version = 'v' . trim(file_get_contents($this->version_home));
 		}

 		return $version;
 	}

	function _sql_fail()
	{
	 	return mysql_error();
	}

	function _connect($database)
	{
	 	$db = @mysql_connect($database['sql_server'],$database['sql_username'],$database['sql_password']);

	 	if ( !$db )
	 	{
	 	 	$this->db_fail = true;
	 	 	return false;
	 	}

	 	$select_db = @mysql_select_db($database['sql_db'],$db);

	 	if ( !$select_db )
	 	{
	 	 	$this->db_fail = true;
	 	 	return false;
	 	}

	 	return true;
	}

	function _check_session()
	{
		if ( !function_exists('session_start') )
		{
			return false;
		}

		if ( !isset($_SESSION['phpfox_test']) )
		{
			return false;
		}

		if ( $_SESSION['phpfox_test'] != "i_am_a_session" )
		{
			return false;
		}

		return true;
	}

 	function check_system()
 	{
		$this->e_error = 0;
		$this->error = 0;
		$this->sub_fail = "";
		$aVarious = array();
    	$aVarious[] = array
    	(
    	    'name'   => 'PHP 4.3.3 or more',
    	    'passed' => version_compare(PHP_VERSION, '4.3.3', '>='),
    	    'type' => 'e_error',
    	    'help' => 'Your PHP Version is too low to support Konsort, you must at least upgrade to 4.3.3.',
    	);
    	$aVarious[] = array
    	(
    	    'name'   => 'PHP  session support',
    	    'passed' => $this->_check_session(),
    	    'type' => 'e_error',
    	    'help' => 'PHP sessions support is needed for the user account login module.',
    	);
    	$aVarious[] = array
    	(
    	    'name'   => 'PHP GD extension',
    	    'passed' => extension_loaded('gd'),
    	    'type' => 'e_error',
    	    'help' => 'GD functions are used to produce images, this includes features such as thumbnails and image verification on registration.',
    	);
    	$aVarious[] = array
    	(
    	    'name'   => 'MySql Connection Support',
    	    'passed' => function_exists( 'mysql_connect' ),
    	    'type' => 'e_error',
    	    'help' => 'You will need MySQL support to run your site.',
    	);
    	$aVarious[] = array
    	(
    	    'name'   => 'MySql 4.1 or more',
    	    'passed' => preg_match('#^(4\.1|5\.).*#i', mysql_get_server_info()),
    	    'type' => 'e_error',
    	    'help' => 'You will need MySQL 4.1 or more running.',
    	);
    	$aVarious[] = array
    	(
    	    'name'   => 'Safe Mode OFF',
    	    'passed' => !ini_get('safe_mode'),
    	    'type' => 'e_error',
    	    'help' => 'Safe Mode must be turned OFF because SMARTY (Template Engine) will not be able to create cached templates with it ON.',
    	);
    	$count = 0;
    	$this->html .= '<table cellpadding="0" cellspacing="0">';
        foreach ($aVarious as $iKey => $aVar)
   	 	{
   	 	 	$count++;
   	 	 	$css = is_int($count/2) ? ' class="alt" ' : '';
   	 		$this->html .= '<tr'. $css .'>';
			$this->html .= '<td class="left" style="text-align:right;width:30%;"><b>'. $aVar['name'] .'</b>: </td>';
			$this->html .= '<td>';
     	   	if (!$aVar['passed'])
     	   	{
     	   	 	if ( $aVar['type'] == 'error' )
     	   	 	{
   	   	 			$this->error++;
   	   	 			$this->sub_fail = " but not positive.";
   	   	 		}
   	   	 		else
   	   	 		{
   	   	 		 	$this->e_error++;
   	   	 		}
				$this->html .= '<span style="color:red;">Failed'. $this->sub_fail .' - <a href="javascript:void(null);" onclick="document.getElementById(\'help_'. $count .'\').style.display=\'\';">Why?</a></span>';
    	    }
    	    else
    	    {
			 	$this->html .= '<span style="color:green;">Passed</span>';
    	        unset($aVarious[$iKey]);
    	    }
    	    $this->html .= '<div style="padding:8px;display:none;" id="help_'. $count .'">'. $aVar['help'] .'</div>';
			$this->html .= '</td>';
   	 		$this->html .= '</tr>';
    	}
		$this->html .= '</table>';
    }
}

$phpfox = new test_konsort;

if ( function_exists('session_start') )
{
	$_SESSION['phpfox_test'] = "i_am_a_session";
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
        "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
<title>phpFoX Konsort Requirement Test <?php echo $phpfox->get_version(); ?></title>
<link href="<?php echo $phpfox->home; ?>templates/iono/frontend/css/base.css" media="screen" rel="stylesheet" type="text/css" />
<link href="<?php echo $phpfox->home; ?>templates/iono/frontend/css/phpls.css" media="screen" rel="stylesheet" type="text/css" />
<!--[if IE]><link href="<?php echo $phpfox->home; ?>templates/iono/frontend/css/hacks/iepc.css" media="screen" rel="Stylesheet" type="text/css" /><![endif]-->
</head>
<body>
<div id="wrapper">
<div id="header">
	<a href="index.php" id="logo">phpFoX</a>
	<ul>
		<li><a href="http://support.phpfox.com/">Support</a></li>
		<li id="last"><a href="http://clients.phpfox.com/order.php">Buy Now!</a></li>
	</ul>
</div>
<h1>phpFoX Konsort Requirement Test <?php echo $phpfox->get_version(); ?></h1>
<?php if (!empty($_POST['sql_server']) AND $phpfox->_connect($_POST)): ?>
	<?php
		$phpfox->check_system();
		echo $phpfox->html;
	?>
	<div style="padding:8px;font-size:10pt;">
	<?php if ( $phpfox->error == 0 AND $phpfox->e_error == 0 ): ?>
		phpFoX should run on your system without any errors
	<?php elseif ( $phpfox->e_error == 0 ): ?>
		Your phpFoX installation may have reduced functionality, click the link(s) above for more information.
	<?php else: ?>
		phpFoX will not run on your system, please click the link(s) above for more information.
	<?php endif; ?>
	</div>
<?php else: ?>
<div style="padding:8px;font-size:10pt;">
	<?php if (isset($phpfox->db_fail)): ?>
		<b>Error:</b> <?php echo $phpfox->_sql_fail(); ?>
	<?php else: ?>
	In order for us to test your server you will have to enter your MySQL details below.
	<?php endif; ?>
</div>
<form method="post" action="phpfox.php">
	<table cellpadding="0" cellspacing="0">
		<tr class="alt">
			<td class="left" style="text-align:right;">MySQL Server:</td>
			<td><input name="sql_server" type="text" size="60" value="localhost" /></td>
		</tr>
		<tr>
			<td style="text-align:right;">MySQL Database:</td>
			<td><input name="sql_db" type="text" size="60" /></td>
		</tr>
		<tr class="alt">
			<td style="text-align:right;">MySQL Username:</td>
			<td><input name="sql_username" type="text" size="60" /></td>
		</tr>
		<tr>
			<td style="text-align:right;">MySQL Password:</td>
			<td><input name="sql_password" type="password" size="60" /></td>
		</tr>
		<tr class="alt">
			<td></td>
			<td ><input name="submit" type="submit" value="Log in" /></td>
		</tr>
	</table>
</form>

<?php endif; ?>
<br />
	<br />
	<!-- Credit Line: Unauthorized removal will void license (you may remove version number) -->
	<div id="footer" style="text-align:right;padding:8px;">
		Powered by <a href="http://www.phpfox.com/">phpFoX</a></div>

	<div style="padding:5px;">
		<div style="float:left;">
			Copyright &copy; <strong>phpFoX Limited</strong>, 2005-2008. All Rights Reserved.
		</div>
		<div style="text-align:right;">
			Toll Free (US/Canada): <script src="http://www.phpfox.com/design/jscript/number.js" type="text/javascript"></script>
		</div>
	</div>
</div>
</body>
</html>
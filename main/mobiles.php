<?php

//////////////////////////////////////////////////////////////
//===========================================================
// software.php
//===========================================================
// AEF : Advanced Electron Forum 
// Version : 1.0.6
// Inspired by Pulkit and taken over by Electron
// ----------------------------------------------------------
// Started by: Electron, Ronak Gupta, Pulkit Gupta
// Date:       23rd Jan 2006
// Time:       15:00 hrs
// Site:       http://www.anelectron.com/ (Anelectron)
// ----------------------------------------------------------
// Please Read the Terms of use at http://www.anelectron.com
// ----------------------------------------------------------
//===========================================================
// (c)Electron Inc.
//===========================================================
//////////////////////////////////////////////////////////////

if(!defined('AEF')){

	die('Hacking Attempt');

}


function mobiles(){

global $user, $conn, $dbtables, $logged_in, $globals, $l, $AEF_SESS, $theme;
	
	//Load the Language File
	if(!load_lang('mobiles')){
	
		return false;
		
	}
	
	//The name of the file
	$theme['init_theme'] = 'mobiles';
	
	//The name of the Page
	$theme['init_theme_name'] = 'find you favorite mobile here';
	
	//Array of functions to initialize
	$theme['init_theme_func'] = array('mobiles_theme');

	

		
		$theme['call_theme_func'] = 'mobiles_theme';
		
		//return true;
	
	
	
}



?>
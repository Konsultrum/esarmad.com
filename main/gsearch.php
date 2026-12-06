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


function gsearch(){

global $user, $conn, $dbtables, $logged_in, $globals, $l, $AEF_SESS, $theme;
	
	//Load the Language File
	if(!load_lang('gsearch')){
	
		return false;
		
	}
	
	//The name of the file
	$theme['init_theme'] = 'gsearch';
	
	//The name of the Page
	$theme['init_theme_name'] = 'search on e-sarmad.com';
	
	//Array of functions to initialize
	$theme['init_theme_func'] = array('gsearch_theme');

	

		
		$theme['call_theme_func'] = 'gsearch_theme';
		
		//return true;
	
	
	
}



?>
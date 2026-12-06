
<?php

function MainIndex_theme(){


global $user, $logged_in, $globals, $AEF_SESS, $theme, $l;
global $categories, $forums, $active, $anonymous, $guests, $mostactive, $mostactive_ever, $inboards, $latest_mem, $active, $activebots, $pm, $onload, $dmenus, $online_today, $recent_posts, $user_groups;
	
	//The header
	
	aefheader('Mobile Phones Specifications, Free to Download Scripts, HQ Web Templates, PC Game Cheats etc.');	

	echo '
	<table width="100%" align="center" cellpadding="0" cellspacing="5" >
	<tr><td valign="top" >';
    
	
	
	
	
	echo '<table width="100%" cellspacing="0" cellpadding="0" >
  <tr>
    <td class="tdhead">Browse Mobiles Phones by Brand Name</td>
  </tr>
  <tr>
    <td class="tdbody">
	<table width="100%" cellspacing="0" cellpadding="10" >
  <tr><td style="background:#333333"> <a href="index.php?act=mobiles&typeid=44" 
 title="Acer" >Acer</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=45" 
 title="Alcatel" >Alcatel</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=46" 
 title="Amoi" >Amoi</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=47" 
 title="Apple" >Apple</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=48" 
 title="Asus" >Asus</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=49" 
 title="AT&T" >AT&T</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=50" 
 title="Benefon" >Benefon</a> </td>
  </tr><tr><td> <a href="index.php?act=mobiles&typeid=51" 
 title="BenQ" >BenQ</a> </td><td> <a href="index.php?act=mobiles&typeid=52" 
 title="Bird" >Bird</a> </td><td> <a href="index.php?act=mobiles&typeid=53" 
 title="BlackBerry" >BlackBerry</a> </td><td> <a href="index.php?act=mobiles&typeid=54" 
 title="Bosch" >Bosch</a> </td><td> <a href="index.php?act=mobiles&typeid=1" 
 title="Chea" >Chea</a> </td><td> <a href="index.php?act=mobiles&typeid=2" 
 title="Ericsson" >Ericsson</a> </td><td> <a href="index.php?act=mobiles&typeid=3" 
 title="Eten" >Eten</a> </td></tr><tr><td style="background:#333333"> <a href="index.php?act=mobiles&typeid=4" 
 title="Fujitsu Siemens" >Fujitsu Siemens</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=5" 
 title="Gigabyte" >Gigabyte</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=6" 
 title="Haier" >Haier</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=7" 
 title="HP" >HP</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=8" 
 title="HTC" >HTC</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=55" 
 title="Huawei" >Huawei</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=9" 
 title="i-mate" >i-mate</a> </td>
  </tr><tr><td> <a href="index.php?act=mobiles&typeid=10" 
 title="i-mobile" >i-mobile</a> </td><td> <a href="index.php?act=mobiles&typeid=11" 
 title="Innostream" >Innostream</a> </td><td> <a href="index.php?act=mobiles&typeid=12" 
 title="Kyocera" >Kyocera</a> </td><td> <a href="index.php?act=mobiles&typeid=13" 
 title="LG" >LG</a> </td><td> <a href="index.php?act=mobiles&typeid=14" 
 title="Maxon" >Maxon</a> </td><td> <a href="index.php?act=mobiles&typeid=15" 
 title="Mitac" >Mitac</a> </td><td> <a href="index.php?act=mobiles&typeid=16" 
 title="Mitsubishi" >Mitsubishi</a> </td></tr><tr><td style="background:#333333"> <a href="index.php?act=mobiles&typeid=17" 
 title="Motorola" >Motorola</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=56" 
 title="MWg" >MWg</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=18" 
 title="NEC" >NEC</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=19" 
 title="Neonode" >Neonode</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=20" 
 title="Nokia" >Nokia</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=21" 
 title="O2" >O2</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=22" 
 title="Palm" >Palm</a> </td>
  </tr><tr><td> <a href="index.php?act=mobiles&typeid=23" 
 title="Panasonic" >Panasonic</a> </td><td> <a href="index.php?act=mobiles&typeid=24" 
 title="Pantech" >Pantech</a> </td><td> <a href="index.php?act=mobiles&typeid=25" 
 title="Philips" >Philips</a> </td><td> <a href="index.php?act=mobiles&typeid=26" 
 title="Qtek" >Qtek</a> </td><td> <a href="index.php?act=mobiles&typeid=27" 
 title="Sagem" >Sagem</a> </td><td> <a href="index.php?act=mobiles&typeid=28" 
 title="Samsung" >Samsung</a> </td><td> <a href="index.php?act=mobiles&typeid=29" 
 title="Sendo" >Sendo</a> </td></tr><tr><td style="background:#333333"> <a href="index.php?act=mobiles&typeid=30" 
 title="Sewon" >Sewon</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=31" 
 title="Sharp" >Sharp</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=32" 
 title="Siemens" >Siemens</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=57" 
 title="Sonim" >Sonim</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=33" 
 title="Sony" >Sony</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=34" 
 title="Sony Ericsson" >Sony Ericsson</a> </td>
  <td style="background:#333333"> <a href="index.php?act=mobiles&typeid=58" 
 title="T-Mobile" >T-Mobile</a> </td>
  </tr><tr><td> <a href="index.php?act=mobiles&typeid=35" 
 title="Tel.Me." >Tel.Me.</a> </td><td> <a href="index.php?act=mobiles&typeid=36" 
 title="Telit" >Telit</a> </td><td> <a href="index.php?act=mobiles&typeid=37" 
 title="Thuraya" >Thuraya</a> </td><td> <a href="index.php?act=mobiles&typeid=38" 
 title="Toshiba" >Toshiba</a> </td><td> <a href="index.php?act=mobiles&typeid=39" 
 title="Vertu" >Vertu</a> </td><td> <a href="index.php?act=mobiles&typeid=40" 
 title="VK Mobile" >VK Mobile</a> </td><td> <a href="index.php?act=mobiles&typeid=41" 
 title="Vodafone" >Vodafone</a> </td></tr><tr><td style="background:#333333"> <a href="index.php?act=mobiles&typeid=42" 
 title="WND" >WND</a> </td>
<td style="background:#333333"> <a href="index.php?act=mobiles&typeid=43" 
 title="XCute" >XCute</a> </td>
<td style="background:#333333"></td>
<td style="background:#333333"></td>
<td style="background:#333333"></td>
<td style="background:#333333"></td>
<td style="background:#333333"></td>
</tr></table>
	</td>
  </tr>
</table>';
	
	//Link array of active users
	$activeusers = array();
	
	//Build the active users array
	foreach($active as $i => $v){
	
		$activeusers[] = '<a href="'.$globals['index_url'].'mid='.$active[$i]['id'].'" style="color: '.$active[$i]['mem_gr_colour'].';" >'.$active[$i]['username'].'</a>';
	
	}
	
	//Are there any Bots
	foreach($activebots as $k => $v){
	
		$activeusers[] = $v;
	
	}
	
	//Online Today
	if(!empty($online_today)){
		
		$users_today = array();
		
		foreach($online_today as $k => $v){
	
			$users_today[] = '<a href="'.$globals['index_url'].'mid='.$online_today[$k]['id'].'" style="color: '.$online_today[$k]['mem_gr_colour'].';" >'.$online_today[$k]['username'].'</a>';
		
		}
	
	}
	
	if(!empty($user_groups)){
	
		foreach($user_groups as $k => $v){
		
			$user_groups[$k] =  '<a href="'.$globals['index_url'].'act=members&group='.$k.'" style="color: '.$user_groups[$k]['mem_gr_colour'].';" >'.$user_groups[$k]['mem_gr_name'].'</a>';
		
		}
	
	}
	
	//The main loop of the categories
	foreach($categories as $c => $cv){

	if(isset($forums[$c])){
	
		if(!empty($categories[$c]['collapsable'])){
		
			$js_cat[] = 'cat'.$categories[$c]['cid'];
		
		}
	
	//Echo the link and the Category Name
	echo '<br>&nbsp;<table width="100%" cellpadding="0" cellspacing="0" >			
	<tr>
	<td>
	<table width="100%" cellpadding="0" cellspacing="0"><tr>

	<td class="cbg">&nbsp;&nbsp;
	<a href="'.$globals['index_url'].'#cid'.$categories[$c]['cid'].'" name="cid'.$categories[$c]['cid'].'">'.$categories[$c]['name'].'</a>
	</td>
	<td class="cbg" align="right">
	<a href="javascript:slider.slide(\'cat'.$c.'\')" ><img id="icat'.$categories[$c]['cid'].'" src="'.$theme['images'].'expanded.gif" /></a>&nbsp;&nbsp;
	</td>	

	</tr>
	</table>
	</td>
	</tr>
	
	<tr>
	<td width="100%">
	<div id="cat'.$categories[$c]['cid'].'" class="cathide">
	<table width="100%" cellpadding="2" cellspacing="1" class="cbgbor" id="tcat'.$categories[$c]['cid'].'">
	<tr align="center">
	<td class="cbg1" width="6%">&nbsp;</td>
	<td class="cbg1" width="94%">'.$l['heading_board'].'</td>
	</tr>';
	
	//The main forum loop of a category
	foreach($forums[$c] as $f => $v){
		
	echo '<tr>
	<td class="miimg" align="center">
	<img src="'.(($forums[$c][$f]['fimage']) ? $forums[$c][$f]['fimage'] : (($forums[$c][$f]['is_read']) ? $theme['images'].'arrow-orange-not.gif' : $theme['images'].'arrow-orange.gif')).'">
	</td>
	
	<td class="mifor">
	<font class="forlink">
	<a href="'.(($forums[$c][$f]['fredirect']) ? $forums[$c][$f]['fredirect'] : $globals['index_url'].'fid='.$forums[$c][$f]['fid'] ).'">'.$forums[$c][$f]['fname'].'</a>
	</font><br />
	<font class="desc">
	'.$forums[$c][$f]['description'].'
	</font><br />';
	
	//Make the moderators array if there are any
	if(isset($forums[$c][$f]['moderators'])){
		
		$boardmoderators[$f] = array();
		
		foreach($forums[$c][$f]['moderators'] as $mk => $mv){
		
			$boardmoderators[$f][] = '<a href="'.$globals['index_url'].'mid='.$forums[$c][$f]['moderators'][$mk]['id'].'">'.$forums[$c][$f]['moderators'][$mk]['username'].'</a>';
		
		}
						
		echo '<div style="padding-top:4px;padding-bottom:2px;"><font class="modtxt">'.$l['forum_moderators'].' </font>';
		
		echo implode(' , ', $boardmoderators[$f]).'</div>';
		
	}	
				
	//Make the In Board array if there are any
	if(isset($forums[$c][$f]['in_boards'])){					
		
		$inboards[$f] = array();
		
		foreach($forums[$c][$f]['in_boards'] as $ik => $iv){
		
			$inboards[$f][] = (!empty($iv['is_read']) ? '' : '<b>').'<a href="'.$globals['index_url'].'fid='.$forums[$c][$f]['in_boards'][$ik]['fid'].'">'.$forums[$c][$f]['in_boards'][$ik]['fname'].'</a>'.(!empty($iv['is_read']) ? '' : '</b>');
		
		}
		
		echo '<div style="padding-top:3px;"><font class="inbtxt">'.$l['forum_in_boards'].'</font>';
	
		echo implode(' , ', $inboards[$f]).'</div>';
		
	}	
	
	echo '[Topics:'.$forums[$c][$f]['ft_topic'].' Posts:'.$forums[$c][$f]['ft_posts'].'] <font class="coloryellow">Last Posts:</font> ';
	
	if(empty($forums[$c][$f]['tid'])){
	
		echo $l['no_last_post'];
		
	}else{
	
		echo '&nbsp;'.$forums[$c][$f]['pdate'].'<br />'.
		$l['in'].' <a href="'.$globals['index_url'].'tid='.$forums[$c][$f]['tid'].'" title="'.$l['go_to_first_post'].'">'.$forums[$c][$f]['topic'].'</a>&nbsp;&nbsp;&nbsp;<a href="'.$globals['index_url'].'tid='.$forums[$c][$f]['tid'].'&tpg='.$forums[$c][$f]['last_page'].'#p'.$forums[$c][$f]['pid'].'" title="'.$l['go_to_last_post'].'"><img src="'.$theme['images'].'right.gif" /></a><br />'.
		$l['by'].' '.(empty($forums[$c][$f]['username']) ? (empty($forums[$c][$f]['gposter_name']) ? $l['guest'] : $forums[$c][$f]['gposter_name']) : '<a href="'.$globals['index_url'].'mid='.$forums[$c][$f]['poster_id'].'">'.$forums[$c][$f]['username'].'</a>');
		
	}
	
	echo '</td>
	</tr>';
	
	}//end the forums loop
	
	//The end of the table
	echo '
	</table>
	</div>
	
	</td>			
	</tr>

	
	</table>';
	//	<tr>
	//<td><img src="'.$theme['images'].'cbot.png" width="100%" height="15"></td>
	//</tr>
	}//End of IF
	
	}//End of categories Loop
	
	echo '<script language="javascript" src="'.$theme['url'].'/js/slider.js" type="text/javascript"></script>';
	
	if(!empty($js_cat)){
	
		echo '<script type="text/javascript">
		slider = new slider();
		slider.elements = new Array(\''.implode('\', \'', $js_cat).'\');
		addonload(\'slider.init();\');
		</script>';
		
	}
	
//The row before the Statistics
echo '<br>&nbsp;
<table border="0" width="100%" cellspacing="0" cellpadding="5" class="cbor">
<tr>
<td align="left">
<img src="'.$theme['images'].'/arrow-orange.gif" alt="" border="0" align="middle" /> '.$l['new_posts'].' &nbsp;&nbsp;&nbsp;<img src="'.$theme['images'].'/arrow-orange-not.gif" alt="" border="0" align="middle" /> '.$l['no_new_posts'].'
</td>
<td align="right">'.($logged_in ? '<a href="'.$globals['index_url'].'act=markread&mark=board">'.$l['mark_board_read'].'</a>' : '').'
</td>
</tr>
</table>';

	

//The Statistics Center
echo '<br>&nbsp;
<table border="0" width="100%" cellspacing="1" cellpadding="4" class="cbor">
	
<tr>
<td align="center" colspan="2" class="cbg">'.$l['statistics'].'</td>
</tr>';

if(!empty($recent_posts)){

echo '<tr>
<td colspan="2" class="cbg1" align="left">
'.$l['recent_posts'].'
</td>
</tr>

<tr>
<td align="center" class="miposts" width="5%">
<img src="'.$theme['images'].'postedon.png" alt="" />
</td>
<td class="mifor" style="font-size:12px">';

foreach($recent_posts as $rk => $rv){

	echo '('.$rv['pdate'].') <b><a href="'.$globals['index_url'].'tid='.$rv['tid'].'&tpg='.$rv['last_page'].'#p'.$rv['pid'].'">'.$rv['topic'].'</a></b> '.$l['by'].' <a href="'.$globals['index_url'].'mid='.$rv['id'].'">'.$rv['username'].'</a>   (<a href="'.$globals['index_url'].'fid='.$rv['fid'].'">'.$rv['fname'].'</a>)<br />';

}

echo '</td>
</tr>';

}

echo '<tr>
<td colspan="2" class="cbg1" align="left">
'.($user['view_active'] ? '<a href="'.$globals['index_url'].'act=active">'.$l['active_users'].'</a>' : $l['active_users'] ).'
</td>
</tr>

<tr>
<td align="center" class="miposts" width="5%">
<img src="'.$theme['images'].'onlineusers.png" alt="" />
</td>
<td class="mifor">
'.($guests + count($active) + (empty($anonymous) ? 0 : $anonymous)).' '.$l['online_users'].' '.$l['in_the_past'].' '.$globals['last_active_span'].' '.$l['minutes'].' ('.$guests.' '.$l['online_guests'].', '.count($active).' '.$l['online_members'].(($anonymous) ? ', '.$anonymous.' '.$l['online_anonymous'] : '' ).')'.
(!empty($activeusers) ? '<hr />'.implode(', ', $activeusers) : '').'
<hr />
'.$l['most_online_today'].' <b>'.$mostactive.'</b>. '.$l['most_online_ever'].' <b>'.$mostactive_ever[0].'</b> '.$l['on'].' <b>'.datify($mostactive_ever[1]).'</b>

</td>
</tr>';

if(!empty($online_today)){

	echo '<tr>
<td colspan="2" class="cbg1" align="left">'.$l['users_online_today'].' : '.count($users_today).'</td>
</tr>

<tr>
<td align="center" class="miposts" width="5%">
<img src="'.$theme['images'].'onlineusers.png" alt="" />
</td>
<td class="mifor">'.implode(', ', $users_today).'</td>
</tr>';

}

if($user['view_members']){

echo '<tr>
<td colspan="2" class="cbg1" align="left">'.$l['all_members'].'</td>
</tr>
<tr>
<td align="center" class="miposts" width="5%"><img src="'.$theme['images'].'online.gif" /></td>
<td class="mifor"><b><a href="'.$globals['index_url'].'act=members">'.$l['members'].'</a></b><br />
'.$l['list_of_members'].
(!empty($user_groups) ? '<hr />'.$l['user_groups'].' : '.implode(', ', $user_groups) : '').'</td>
</tr>';

}

echo '<tr>
<td colspan="2" class="cbg1" align="left">'.$l['board_stats'].'</td>
</tr>

<tr>
<td align="center" class="miposts" width="5%">
<img src="'.$theme['images'].'stats.gif" />
</td>
<td class="mifor">
'.$l['total_posts'].' <b>'.$globals['tot_posts'].'</b><br />
'.$l['total_topics'].' <b>'.$globals['tot_topics'].'</b><br />
'.$l['registered_members'].' <b>'.$globals['num_mem'].'</b><br />
'.$l['welcome_new_member'].', <b><a href="'.$globals['index_url'].'mid='.$latest_mem[1].'" >'.$latest_mem[0].'</b>
</td>
</tr>

</table>';
	
	//Do you have an new PM then pop up
	if(!empty($pm)){
	
echo '<div id="newpm" style="left:275px;top:200px;position:absolute;width:250px;">

<table width="100%" id="newpm_h" cellspacing="0" cellpadding="0">
<tr>
<td class="dwhl"></td>
<td align="left" class="dwhc"><b>'.$l['new_pm'].'</b></td>
<td align="right" class="dwhc"><a href="javascript:hideel(\'newpm\')"><img src="'.$theme['images'].'close.gif"></a></td>
<td class="dwhr"></td>
</tr>
</table>

<table width="100%" cellspacing="0" cellpadding="5" class="dwbody">

<tr>
<td style="border-bottom:solid 1px #CCCCCC;">'.$l['pm_subject'].' <a href="'.$globals['index_url'].'act=usercp&ucpact=showpm&pmid='.$pm['pmid'].'">'.$pm['pm_subject'].'</a>
</td>

<td style="border-bottom:solid 1px #CCCCCC;" align="right">
'.$l['pm_sender'].' <a href="'.$globals['index_url'].'mid='.$pm['id'].'">'.$pm['sender'].'</a>
</td>
</tr>

<tr>
<td colspan="2">'.$pm['pm_body'].'</td>
</tr>

<tr>
<td align="left" class="dwb" colspan="2"></td>
</tr>

</table>
</div>

<script type="text/javascript">
	Drag.init($("newpm_h"), $("newpm"));
</script>';
	
	}
	
	
	

	
	
	
	
	
	
	echo '</td><td valign="top"  style="width:450px;" >';
	require('includes/_comic.php');
	

echo '<br>&nbsp;<table width="100%" cellpadding="0" cellspacing="0" >
  <tr>
    <td class="tdhead"><h1>Developer\'s Resources</h1></td>
  </tr>
  <tr>
    <td class="tdbody" ><table width="100%" cellspacing="0" cellpadding="10">
        <tr>
          <td><a href="index.php?act=software&cat_typeid=1">ASP</a></td>
          <td><a href="index.php?act=software&cat_typeid=7">CGI and Perl</a></td>
        </tr>
        <tr>
          <td style="background:#333333"><a href="index.php?act=software&cat_typeid=2">ASP.NET</a></td>
          <td style="background:#333333"><a href="index.php?act=software&cat_typeid=8">PHP</a></td>
        </tr>
        <tr>
          <td><a href="index.php?act=software&cat_typeid=3">C & C++</a></td>
          <td><a href="index.php?act=software&cat_typeid=9">Python</a></td>
        </tr>
        <tr>
          <td style="background:#333333"><a href="index.php?act=software&cat_typeid=4">Delphi & Kylix</a></td>
          <td style="background:#333333"><a href="index.php?act=software&cat_typeid=10">Unix Shell</a></td>
        </tr>
        <tr>
          <td><a href="index.php?act=software&cat_typeid=5">Java</a></td>
          <td><a href="index.php?act=software&cat_typeid=11">Visual Basic</a></td>
        </tr>
        <tr>
          <td style="background:#333333"><a href="index.php?act=software&cat_typeid=6">JavaScript</a></td>
          <td style="background:#333333">&nbsp;</td>
        </tr>
      </table></td>
  </tr>
</table>';


	echo '<br>&nbsp;<table width="100%" cellspacing="0" cellpadding="0" >
<tr><td class="tdhead"><h1>Browse PC Cheats Database</h1></td></tr>
<tr><td><img width="450" src="images/cheatbook.jpg" alt="cheatbook" /></td></tr>
<tr><td class="tdbody" align="center">
					<br/>				
						<a href="index.php?act=cheatbook&cb_title=a" class="links">A</a> 
						<a href="index.php?act=cheatbook&cb_title=b" class="links">B</a> 
						<a href="index.php?act=cheatbook&cb_title=c" class="links">C</a> 
						<a href="index.php?act=cheatbook&cb_title=d" class="links">D</a> 
						<a href="index.php?act=cheatbook&cb_title=e" class="links">E</a> 
						<a href="index.php?act=cheatbook&cb_title=f" class="links">F</a> 
						<a href="index.php?act=cheatbook&cb_title=g" class="links">G</a> 
						<a href="index.php?act=cheatbook&cb_title=h" class="links">H</a> 
						<a href="index.php?act=cheatbook&cb_title=i" class="links">I</a> 
						<a href="index.php?act=cheatbook&cb_title=j" class="links">J</a> 
						<a href="index.php?act=cheatbook&cb_title=k" class="links">K</a> 
						<a href="index.php?act=cheatbook&cb_title=l" class="links">L</a> 
						<a href="index.php?act=cheatbook&cb_title=m" class="links">M</a> 
						<a href="index.php?act=cheatbook&cb_title=n" class="links">N</a> 
						<a href="index.php?act=cheatbook&cb_title=o" class="links">O</a> 
						<a href="index.php?act=cheatbook&cb_title=p" class="links">P</a> 
						<a href="index.php?act=cheatbook&cb_title=q" class="links">Q</a> 
						<a href="index.php?act=cheatbook&cb_title=r" class="links">R</a> 
						<a href="index.php?act=cheatbook&cb_title=s" class="links">S</a> 
						<a href="index.php?act=cheatbook&cb_title=t" class="links">T</a> 
						<a href="index.php?act=cheatbook&cb_title=u" class="links">U</a> 
						<a href="index.php?act=cheatbook&cb_title=v" class="links">V</a> 
						<a href="index.php?act=cheatbook&cb_title=w" class="links">W</a> 
						<a href="index.php?act=cheatbook&cb_title=x" class="links">X</a> 
						<a href="index.php?act=cheatbook&cb_title=y" class="links">Y</a> 
						<a href="index.php?act=cheatbook&cb_title=z" class="links">Z</a> 
						<a href="index.php?act=cheatbook&cb_title=1" class="links">0-9</a><br>
						<br><a href="index.php?act=cheatbook" style="color:#ffeb00;">Browse All Cheats</a><br> 
						</td>
						</tr>
						</table>';
	
		echo '<br>&nbsp;<table width="100%" align=center border="0" cellspacing="0" cellpadding="0" class="cbgbor">
<tr>
	<td class="cbg"><h1>Advertisement</h1></td>
	</tr><tr>
    <td class="tdbody" align="center">
<script type="text/javascript"><!--
google_ad_client = "pub-2047804720965178";
/* 336x280, created 3/9/09 */
google_ad_slot = "6797956186";
google_ad_width = 336;
google_ad_height = 280;
//-->
</script>
<script type="text/javascript"
src="http://pagead2.googlesyndication.com/pagead/show_ads.js">
</script>
	</td>
  </tr>
</table>';

	echo '<br>&nbsp;<table width="100%" cellpadding="0" cellspacing="0" >
  <tr>
    <td class="tdhead"><h1>Article\'s Resources</h1></td>
  </tr>
  <tr>
    <td class="tdbody"><table width="100%" border="0" cellspacing="0" cellpadding="3">
        <tr>
          <td ><a href="index.php?act=articles&ar_catid=1&cattitle=Auto & Trucks" >Auto & Trucks</a> </td>
          <td align="right"><a href="index.php?act=articles&ar_catid=1&cattitle=Auto & Trucks"><span class="coloryellow">Browse All</span></a></td>
        </tr>
        <tr>
          <td  style="background:#333333" ><a href="index.php?act=articles&ar_catid=2&cattitle=Business & Finance" >Business & Finance</a> </td>
          <td align="right" style="background:#333333" ><a href="index.php?act=articles&ar_catid=2&cattitle=Business & Finance"><span class="coloryellow">Browse All</span></a></td>
        </tr>
        <tr>
          <td ><a href="index.php?act=articles&ar_catid=3&cattitle=Computers & Internet" >Computers & Internet</a> </td>
          <td align="right" ><a href="index.php?act=articles&ar_catid=3&cattitle=Computers & Internet"><span class="coloryellow">Browse All</span></a></td>
        </tr>
        <tr>
          <td style="background:#333333"  ><a href="index.php?act=articles&ar_catid=4&cattitle=Education" >Education</a> </td>
          <td align="right" style="background:#333333" ><a href="index.php?act=articles&ar_catid=4&cattitle=Education"><span class="coloryellow">Browse All</span></a></td>
        </tr>
        <tr>
          <td ><a href="index.php?act=articles&ar_catid=5&cattitle=Family" >Family</a> </td>
          <td align="right" ><a href="index.php?act=articles&ar_catid=5&cattitle=Family"><span class="coloryellow">Browse All</span></a></td>
        </tr>
        <tr>
          <td  style="background:#333333" ><a href="index.php?act=articles&ar_catid=6&cattitle=Food & Drink" >Food & Drink</a> </td>
          <td align="right" style="background:#333333" ><a href="index.php?act=articles&ar_catid=6&cattitle=Food & Drink"><span class="coloryellow">Browse All</span></a></td>
        </tr>
        <tr>
          <td ><a href="index.php?act=articles&ar_catid=7&cattitle=Gadgets and Gizmos" >Gadgets and Gizmos</a> </td>
          <td align="right" ><a href="index.php?act=articles&ar_catid=7&cattitle=Gadgets and Gizmos"><span class="coloryellow">Browse All</span></a></td>
        </tr>
        <tr>
          <td  style="background:#333333" ><a href="index.php?act=articles&ar_catid=8&cattitle=Health" >Health</a> </td>
          <td align="right" style="background:#333333" ><a href="index.php?act=articles&ar_catid=8&cattitle=Health"><span class="coloryellow">Browse All</span></a></td>
        </tr>
        <tr>
          <td ><a href="index.php?act=articles&ar_catid=9&cattitle=Hobbies" >Hobbies</a> </td>
          <td align="right"  ><a href="index.php?act=articles&ar_catid=9&cattitle=Hobbies"><span class="coloryellow">Browse All</span></a></td>
        </tr>
        <tr>
          <td  style="background:#333333" ><a href="index.php?act=articles&ar_catid=10&cattitle=Home Improvement" >Home Improvement</a> </td>
          <td align="right" style="background:#333333" ><a href="index.php?act=articles&ar_catid=10&cattitle=Home Improvement"><span class="coloryellow">Browse All</span></a></td>
        </tr>
        <tr>
          <td ><a href="index.php?act=articles&ar_catid=11&cattitle=Humor" >Humor</a> </td>
          <td align="right"  ><a href="index.php?act=articles&ar_catid=11&cattitle=Humor"><span class="coloryellow">Browse All</span></a></td>
        </tr>
        <tr>
          <td  style="background:#333333" ><a href="index.php?act=articles&ar_catid=12&cattitle=Kids & Teens" >Kids & Teens</a> </td>
          <td align="right" style="background:#333333" ><a href="index.php?act=articles&ar_catid=12&cattitle=Kids & Teens"><span class="coloryellow">Browse All</span></a></td>
        </tr>
        <tr>
          <td ><a href="index.php?act=articles&ar_catid=24&cattitle=Site Promotion" >Site Promotion</a> </td>
          <td align="right"  ><a href="index.php?act=articles&ar_catid=24&cattitle=Site Promotion"><span class="coloryellow">Browse All</span></a></td>
        </tr>
        <tr>
          <td  style="background:#333333" ><a href="index.php?act=articles&ar_catid=14&cattitle=Marketing" >Marketing</a> </td>
          <td align="right" style="background:#333333" ><a href="index.php?act=articles&ar_catid=14&cattitle=Marketing"><span class="coloryellow">Browse All</span></a></td>
        </tr>
        <tr>
          <td ><a href="index.php?act=articles&ar_catid=15&cattitle=Writing" >Writing</a> </td>
          <td align="right"  ><a href="index.php?act=articles&ar_catid=15&cattitle=Writing"><span class="coloryellow">Browse All</span></a></td>
        </tr>
        <tr>
          <td  style="background:#333333" ><a href="index.php?act=articles&ar_catid=16&cattitle=Music and Movies" >Music and Movies</a> </td>
          <td align="right" style="background:#333333" ><a href="index.php?act=articles&ar_catid=16&cattitle=Music and Movies"><span class="coloryellow">Browse All</span></a></td>
        </tr>
        <tr>
          <td ><a href="index.php?act=articles&ar_catid=17&cattitle=Online Business" >Online Business</a> </td>
          <td align="right" ><a href="index.php?act=articles&ar_catid=17&cattitle=Online Business"><span class="coloryellow">Browse All</span></a></td>
        </tr>
        <tr>
          <td  style="background:#333333"  ><a href="index.php?act=articles&ar_catid=18&cattitle=Self Improvement" >Self Improvement</a> </td>
          <td align="right" style="background:#333333" ><a href="index.php?act=articles&ar_catid=18&cattitle=Self Improvement"><span class="coloryellow">Browse All</span></a></td>
        </tr>
        <tr>
          <td ><a href="index.php?act=articles&ar_catid=19&cattitle=Pets and Animals" >Pets and Animals</a> </td>
          <td align="right"  ><a href="index.php?act=articles&ar_catid=19&cattitle=Pets and Animals"><span class="coloryellow">Browse All</span></a></td>
        </tr>
        <tr>
          <td  style="background:#333333" ><a href="index.php?act=articles&ar_catid=20&cattitle=Politics and Government" >Politics and Government</a> </td>
          <td align="right" style="background:#333333" ><a href="index.php?act=articles&ar_catid=20&cattitle=Politics and Government"><span class="coloryellow">Browse All</span></a></td>
        </tr>
        <tr>
          <td ><a href="index.php?act=articles&ar_catid=21&cattitle=Travel And Leisure" >Travel And Leisure</a> </td>
          <td align="right"  ><a href="index.php?act=articles&ar_catid=21&cattitle=Travel And Leisure"><span class="coloryellow">Browse All</span></a></td>
        </tr>
        <tr>
          <td  style="background:#333333"  ><a href="index.php?act=articles&ar_catid=22&cattitle=Recreation & Sports" >Recreation & Sports</a> </td>
          <td align="right" style="background:#333333" ><a href="index.php?act=articles&ar_catid=22&cattitle=Recreation & Sports"><span class="coloryellow">Browse All</span></a></td>
        </tr>
        <tr>
          <td ><a href="index.php?act=articles&ar_catid=23&cattitle=Web Design And Development" >Web Design And Development</a> </td>
          <td align="right"  ><a href="index.php?act=articles&ar_catid=23&cattitle=Web Design And Development"><span class="coloryellow">Browse All</span></a></td>
        </tr>
      </table></td>
  </tr>
</table>';
	

	
	echo '

	
	</td></tr></table>';
//The defualt footerse
aeffooter();

}


?>
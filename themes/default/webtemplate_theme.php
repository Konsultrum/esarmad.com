

<?php

function webtemplate_theme(){
require_once('Connections/conn.php');

global $user, $logged_in, $globals, $AEF_SESS, $theme, $l;
global $categories, $forums, $active, $anonymous, $guests, $mostactive, $mostactive_ever, $inboards, $latest_mem, $active, $activebots, $pm, $onload, $dmenus, $online_today, $recent_posts, $user_groups;
	
$templates='alltypes';
if(isset($_GET['templatetype']))
{
	$templates = $_GET['templatetype'];
}


$tempcode='<script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface.php?cols=4&amp;rows=3&amp;sadult=0&amp;sp=5&amp;bgcolor=%23333333&amp;type=0&amp;category=0&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script>';
$temptitle='High Quality Web Templates';


if($templates=='corporate_id')
{
$temptitle='High Quality corporate id Templates';
$tempcode =  '<script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface.php?cols=4&amp;rows=3&amp;sadult=0&amp;sp=5&amp;bgcolor=%23333333&amp;type=8&amp;category=0&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script>';
}
else if($templates=='cre_loaded')
{
$temptitle='High Quality cre loaded Templates';
$tempcode =  '<script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface.php?cols=4&amp;rows=3&amp;sadult=0&amp;sp=5&amp;bgcolor=%23333333&amp;type=18&amp;category=0&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script>';
}
else if($templates=='dynamic_flash_gallary')
{
$temptitle='High Quality dynamic flash gallaries';
$tempcode =  '<script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface.php?cols=4&amp;rows=3&amp;sadult=0&amp;sp=5&amp;bgcolor=%23333333&amp;type=19&amp;category=0&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script>';
}
else if($templates=='flash')
{
$temptitle='High Quality flash Templates';
$tempcode =  '<script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface.php?cols=4&amp;rows=3&amp;sadult=0&amp;sp=5&amp;bgcolor=%23333333&amp;type=9&amp;category=0&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script>';
}
else if($templates=='flash_intro')
{
$temptitle='High Quality flash intro Templates';
$tempcode =  '<script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface.php?cols=4&amp;rows=3&amp;sadult=0&amp;sp=5&amp;bgcolor=%23333333&amp;type=3&amp;category=0&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script>';
}
else if($templates=='free')
{
$temptitle='High Quality free Web Templates';
$tempcode =  '<div align="justify" style="width:95%">It is known that website creation requires a lot of means, skills and energy. And if you are unfamiliar with HTML and CSS or just wish to save your time, our website templates are the perfect solution for you. TemplateMonster has created this collection of free web templates for you and regardless whether you are a newbie or a professional webmaster or designer you will still find them useful. They will also help you to evaluate the quality of our products, get a feel for things and try your skills before purchasing. So don’t hesitate to view and download these high quality templates free of charge for your education and use, but please note there are conditions and limitations associated with using these free website templates.</div><br /><div align="justify" style="width:95%"><span class="t3">Note:</span><br /><div align="justify" style="width:95%">It is known that website creation requires a lot of means, skills and energy. And if you are unfamiliar with HTML and CSS or just wish to save your time, our website templates are the perfect solution for you. TemplateMonster has created this collection of free web templates for you and regardless whether you are a newbie or a professional webmaster or designer you will still find them useful. They will also help you to evaluate the quality of our products, get a feel for things and try your skills before purchasing. So don’t hesitate to view and download these high quality templates free of charge for your education and use, but please note there are conditions and limitations associated with using these free website templates.</div><br /><div align="justify" style="width:95%">
<center><script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface_samples.php?bgcolor=%23333333&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script></center>';
}
else if($templates=='iconset')
{
$temptitle='High Quality iconset Templates';
$tempcode =  '<script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface.php?cols=4&amp;rows=3&amp;sadult=0&amp;sp=5&amp;bgcolor=%23333333&amp;type=12&amp;category=0&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script>';
}
else if($templates=='joomla')
{
$temptitle='High Quality joomla Templates';
$tempcode =  '<script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface.php?cols=4&amp;rows=3&amp;sadult=0&amp;sp=5&amp;bgcolor=%23333333&amp;type=24&amp;category=0&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script>';
}
else if($templates=='logo')
{
$temptitle='High Quality logo Templates';
$tempcode =  '<script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface.php?cols=4&amp;rows=3&amp;sadult=0&amp;sp=5&amp;bgcolor=%23333333&amp;type=6&amp;category=0&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script>';
}
else if($templates=='logo_sets')
{
$temptitle='High Quality logo sets Templates';
$tempcode =  '<script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface.php?cols=4&amp;rows=3&amp;sadult=0&amp;sp=5&amp;bgcolor=%23333333&amp;type=11&amp;category=0&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script>';
}
else if($templates=='mambo')
{
$temptitle='High Quality mambo Templates';
$tempcode =  '<script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface.php?cols=4&amp;rows=3&amp;sadult=0&amp;sp=5&amp;bgcolor=%23333333&amp;type=25&amp;category=0&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script>';
}
else if($templates=='oscommerce')
{
$temptitle='High Quality oscommerce Templates';
$tempcode =  '<script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface.php?cols=4&amp;rows=3&amp;sadult=0&amp;sp=5&amp;bgcolor=%23333333&amp;type=14&amp;category=0&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script>';
}
else if($templates=='php_nuke')
{
$temptitle='High Quality php nuke Templates';
$tempcode =  '<script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface.php?cols=4&amp;rows=3&amp;sadult=0&amp;sp=5&amp;bgcolor=%23333333&amp;type=10&amp;category=0&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script>';
}
else if($templates=='phpbb')
{
$temptitle='High Quality phpbb Templates';
$tempcode =  '<script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface.php?cols=4&amp;rows=3&amp;sadult=0&amp;sp=5&amp;bgcolor=%23333333&amp;type=15&amp;category=0&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script>';
} 
else if($templates=='swish')
{
$temptitle='High Quality swish Templates';
$tempcode =  '<script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface.php?cols=4&amp;rows=3&amp;sadult=0&amp;sp=5&amp;bgcolor=%23333333&amp;type=13&amp;category=0&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script>';
} 
else if($templates=='website')
{
$temptitle='High Quality website Templates';
$tempcode =  '<script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface.php?cols=4&amp;rows=3&amp;sadult=0&amp;sp=5&amp;bgcolor=%23333333&amp;type=1&amp;category=0&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script>';
} 
else if($templates=='wordpress')
{
$temptitle='High Quality wordpress Templates';
$tempcode =  '<script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface.php?cols=4&amp;rows=3&amp;sadult=0&amp;sp=5&amp;bgcolor=%23333333&amp;type=17&amp;category=0&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script>';
} 

else if($templates=='zencart')
{
$temptitle='High Quality zencart Templates';
$tempcode =  '<script type="text/javascript" src="http://www.templatehelp.com/codes/pr_interface.php?cols=4&amp;rows=3&amp;sadult=0&amp;sp=5&amp;bgcolor=%23333333&amp;type=16&amp;category=0&amp;pr_code=SHn6MwM6evJTxc4uOOK3PM0Lljaehb"></script>';
} 

	aefheader($temptitle.' - Powered by TemplateHelp.com');	

echo '<br>	<center>  <a href="http://www.webdesign.org?aff=sarmad811pk"><img src="http://www.mytemplatestorage.com/banners/1/1/wdl_728x90.gif" width="728" height="90" border="0" alt=""></font></a></center>

<br />';


	echo '
	<table width="98%" align="center" cellpadding="0" cellspacing="0" >
	<tr>';




	echo '<td valign="top">';
	
///////////////////////uper box starts here





echo '<br><table width="98%" border="0" cellspacing="0" cellpadding="0" align=center>
  <tr>
    <td class="cbg1">&nbsp;&nbsp;&nbsp;Browse Templates by Categories</td>
  </tr>
  <tr>
    <td class="mifor">';
 echo '<table width="100%" align=center border="0" cellspacing="0" cellpadding="0" class="cbgbor"><tr>
    <td align=center > </td>
    <td align=center > </td>
    <td align=center > </td>
    <td align=center > </td>
    <td align=center > &nbsp;</td>
  </tr>
  <tr>
    <td align=center ><a href="index.php?act=webtemplate&templatetype=corporate_id" class="links" ><font class="colorwhite">corporate_id</font></a></td>
    <td align=center ><a href="index.php?act=webtemplate&templatetype=cre_loaded" class="links" ><font class="colorwhite">cre_loaded</font></a></td>
    <td align=center ><a href="index.php?act=webtemplate&templatetype=dynamic_flash_gallary" class="links" ><font class="colorwhite">dynamic_flash_gallary</font></a></td>
    <td align=center ><a href="index.php?act=webtemplate&templatetype=flash" class="links" ><font class="colorwhite">flash</font></a></td>
    <td align=center ><a href="index.php?act=webtemplate&templatetype=flash_intro" class="links" ><font class="colorwhite">flash_intro</font></a></td>
  </tr>
    <tr>
    <td align=center ><a href="index.php?act=webtemplate&templatetype=free" class="links" ><font class="colorwhite">free</font></a></td>
    <td align=center ><a href="index.php?act=webtemplate&templatetype=iconset" class="links" ><font class="colorwhite">iconset</font></a></td>
    <td align=center ><a href="index.php?act=webtemplate&templatetype=joomla" class="links" ><font class="colorwhite">joomla</font></a></td>
    <td align=center ><a href="index.php?act=webtemplate&templatetype=logo" class="links" ><font class="colorwhite">logo</font></a></td>
    <td align=center ><a href="index.php?act=webtemplate&templatetype=logo_sets" class="links" ><font class="colorwhite">logo_sets</font></a></td>
  </tr>
    <tr>
    <td align=center ><a href="index.php?act=webtemplate&templatetype=mambo" class="links" ><font class="colorwhite">mambo</font></a></td>
    <td align=center ><a href="index.php?act=webtemplate&templatetype=oscommerce" class="links" ><font class="colorwhite">oscommerce</font></a></td>
    <td align=center ><a href="index.php?act=webtemplate&templatetype=php_nuke" class="links" ><font class="colorwhite">php_nuke</font></a></td>
    <td align=center ><a href="index.php?act=webtemplate&templatetype=phpbb" class="links" ><font class="colorwhite">phpbb</font></a></td>
    <td align=center ><a href="index.php?act=webtemplate&templatetype=swish" class="links" ><font class="colorwhite">swish</font></a></td>
  </tr>
    <tr>
    <td align=center ><a href="index.php?act=webtemplate&templatetype=website" class="links" ><font class="colorwhite">website</font></a></td>
    <td align=center ><a href="index.php?act=webtemplate&templatetype=wordpress" class="links" ><font class="colorwhite">wordpress</font></a></td>
    <td align=center ><a href="index.php?act=webtemplate&templatetype=zencart" class="links" ><font class="colorwhite">zencart</font></a></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr><tr>
    <td align=center > </td>
    <td align=center > </td>
    <td align=center > </td>
    <td align=center > </td>
    <td align=center > &nbsp;</td>
  </tr></table>';

	echo '</td>
  </tr>
</table><br><br>';






///////////////////////////////////////////uper box ends here///////////////

///////////////////////////////////////////lower box starts here///////

echo '<table width="98%" border="0" cellspacing="0" cellpadding="0" align="center">
  <tr>
    <td class="cbg">&nbsp;&nbsp;&nbsp;'.$temptitle.'</td>
  </tr>
  <tr>
    <td class="mifor">';
 echo '<table width="100%" align=center border="0" cellspacing="0" cellpadding="5" class="cbgbor"><tr>
    <td align=center>
	'.$tempcode.'
	</td>
  </tr></table>';

	echo '</td>
  </tr>
</table>';

///////////////////////////////////////////lower box ends here///////////////
	


	echo '</td></tr></table>';

aeffooter();

}


?>

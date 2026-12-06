<?php
$this_folder=getcwd();
function random_image($browse_subdirs="",$tcn_img_folder=""){
global $this_folder;	
if($tcn_img_folder!=""){
	$base_folder=realpath($tcn_img_folder);
	$tcn_img_folder.="/";
}else{
	$base_folder=$this_folder;
}
$tcn_images=array();
$folders=array();
if($browse_subdirs=="true"){
	$folders=list_folders($base_folder);
}
array_push($folders,$base_folder);
foreach($folders as $folder){
	chdir($folder);
	$handle=opendir('.');
	while(false !== ($file = readdir($handle))){
		if (strtolower(substr($sub_dir."/".$file, -3)) == "gif" || strtolower(substr($sub_dir."/".$file, -3)) == "jpg" || strtolower(substr($sub_dir."/".$file, -4)) == "jpeg" || strtolower(substr($sub_dir."/".$file, -3)) == "png"){
			array_push($tcn_images,$folder."/".$file);
		}
	}
}
if(count($tcn_images)>0){
srand ((double) microtime() * 1000000);
$tcn_image=$tcn_images[rand(0,sizeof($tcn_images) - 1)];
$tcn_image_dimensions = getimagesize($tcn_image);
$dimensions=$tcn_image_dimensions[3];

$tcn_image=$tcn_img_folder.substr(($tcn_image),strlen($base_folder)+1);
$tcn_image1 = $tcn_image;
$tcn_image1 = str_replace("gametitles/", " ", $tcn_image1);
$tcn_image1 = str_replace(".jpg", " ", $tcn_image1);
$tcn_image1 = str_replace("_", " ", $tcn_image1);
echo $tcn_image1;
echo "<br/><img src=\"".$tcn_image."\" ".$dimensions." >";

}
chdir($this_folder);
}
function list_folders($basedir, $all_folders=array()) {
	$this_folder=array();
	chdir($basedir);
	$current=getcwd();
	$handle=opendir(".");
	while ($file = readdir($handle)) {
		if (($file!='..') & ($file!='.')) {
			if (is_dir($file)) {
				array_push($this_folder,$current.'/'.$file);
			}
		}
	}
	closedir($handle);
	foreach ($this_folder as $key=>$var) {
		array_push($all_folders, $var);
		$all_folders=list_folders($var, $all_folders);
	}
	chdir($basedir);
	return $all_folders;
}

?>
<h3>Must Have Game Title:</h3>
<br />
<?php random_image("","gametitles") ?>

<?php 
function grab_page($site){
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_USERAGENT, $_SERVER['HTTP_USER_AGENT']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 40);
    curl_setopt($ch, CURLOPT_COOKIEFILE, "cookie.txt");
    curl_setopt($ch, CURLOPT_URL, $site);
    ob_start();
	$r= curl_exec ($ch);
	ob_end_clean();
    curl_close ($ch);
    return $r;
}
if(!isset($_GET["type"]))
	$data="";
else
	$data="pdf";

$site="https://www.techscience.com/cmc/v71n3/46455/$data";



for($i=0;$i<1000;$i++)
{
	echo "$i :: $site<br>";
	grab_page($site);
}
		 



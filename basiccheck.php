<?php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
include ("function.php");
function curl_scb($url,$post_data){
	$ch = curl_init($url); 
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0); 

	if($post_data){
			curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
			curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json','sourcesystem:PAYL','resourceownerid:PAYL'));
	}
	curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:62.0) Gecko/20100101 Firefox/62.0');
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	
	@curl_setopt ($ch, CURLOPT_FOLLOWLOCATION, 1);
	curl_setopt($ch, CURLOPT_HEADER, 0);
	$curl_data= curl_exec($ch);
	curl_close($ch);
	return $curl_data;
}

if($_GET['mn_url']){
	$url_plode=explode("/",$_GET['mn_url']);

	$postdata['transactionID']=$url_plode[3];
	$post_data=json_encode($postdata);
	$check_data=curl_scb("https://pay.scb.co.th/payment/validation",$post_data);
	$check_data=json_decode($check_data,true);
	if($check_data['transactionID']){
	
		echo $check_data['paymentStatus'];
		
	}else{
		$check_data=curl_scb("http://bg.tmweasy.com/mn_check.php?mn_url=".$_GET['mn_url'],null);
		$check_data=json_decode($check_data,true);
		if($check_data['transactionID']){
			echo $check_data['paymentStatus'];
		}else{
			echo "check_error";
		}
		
	}
	
}
?>
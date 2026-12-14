<?php
	
	$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    $base_url = $protocol . "://" . $host;
	$url = $base_url.'/#/';

	$logo = $base_url.'/assets/img/libi.png';

	$retrieve = $base_url.'/retrieve-password';

	$confirm = $base_url.'/email-verification';

?>
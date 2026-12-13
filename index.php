<?php
$targets = [
'goedkoopautoonderhoud.be'=>'https://www.garageindebuurt.be/',
'transportnaartenerife.be'=>'https://www.autorepatriering.be/autotransport-tenerife/'
];
$host=preg_replace('/^www\./','',strtolower($_SERVER['HTTP_HOST'] ?? ''));
if(!isset($targets[$host])){http_response_code(404);exit;}
header('Cache-Control: no-store');
header('Location: '.$targets[$host],true,302);
exit;

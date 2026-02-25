<?php
$ch = curl_init();

curl_setopt($ch, CURLOPT_URL,"https://www.rexdoc.fr/api/usr/auth");
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS,
            "login=interlocapi&password=apiinterloc");

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$server_output = curl_exec($ch);
$err = curl_error ( $ch );
curl_close ($ch);
var_dump($server_output,$err);
exit;
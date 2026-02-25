<?php
ini_set('smtp_server', 'smtp.cloud.vadesecure.com');
// Multiple recipients
$to = 'nifa.zaineb@gmail.com'; // note the comma

// Subject
$subject = 'Calcul du poids';

// Message
$message = '
<html>
<head>
  <title>Calcul du poids</title>
</head>
<body>
  <p>Calcul du poids</p>
  <table>
    <tr>
      <th>1</th><th>Poids 1</th>
    </tr>
    <tr>
      <td>2</td><td>Poids 2</td>
    </tr>
  </table>
</body>
</html>
';

// To send HTML mail, the Content-type header must be set
$headers[] = 'MIME-Version: 1.0';
$headers[] = 'Content-type: text/html; charset=iso-8859-1';

// Additional headers
$headers[] = 'To: Zayneb <nifa.zaineb@gmail.com>';
$headers[] = 'From: Birthday Reminder <nifa.zaineb@gmail.com>';

// Mail it
$mailtest=mail($to, $subject, $message, implode("\r\n", $headers));
if($mailtest)
  return true;
else
  return false;
?>
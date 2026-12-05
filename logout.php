<?php
setcookie('usuario_id', '', time() - 3600, '/');
setcookie('assinatura', '', time() - 3600, '/');

header('Location: login.php');
exit;

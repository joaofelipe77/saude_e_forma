<?php
session_start();
session_unset();
session_destroy();
header('Location: login.html?msg=' . urlencode('Você saiu com sucesso.'));
exit;
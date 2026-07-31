<?php
session_start();
session_unset();
session_destroy();
header('Location: /dgi-app/admin_login.html');
exit; 
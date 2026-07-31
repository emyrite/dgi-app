<?php
$email = 'ahmed@example.com';
$password = 'ahmed1';
$hash = '$2y$12$dE5KEOgjDxuipxYWd.aCm.FdapU2n48jC43lbepU9zIcWRhpmQFWO';
echo "Email testé : $email\n";
echo "Hash : $hash\n";
echo "Mot de passe testé : $password\n";
var_dump(password_verify($password, $hash)); 
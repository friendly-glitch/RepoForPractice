<?php 

//Логика авторизации

$login = "user321";
$password = "12345678";

if(strlen($login) < 3){
    echo "длина логина меньше 3";
}

if(strlen($password) < 8){
    echo "длина пароля меньше 8";
}
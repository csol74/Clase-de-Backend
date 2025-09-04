<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    echo"*************Variables y Tipos de Variables************<br><br>";
    $name= "Cesar Solano"; // var string
    echo $name;
    $age= rand(18,40);// var tipo integer
    $height=1.79; // var tipo float
    $isLogin= true; //var tipo boolean
    echo "<br>";
    echo "Mi nombre es $name, tengo $age y mido $height metros <br>";

});

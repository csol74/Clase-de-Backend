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

    echo"*************Estructuras de Control************<br><br>";
    echo "<br>";
    $message= "Hola soy $name";
    if ($age >=18) {
        $message .=", Eres Mayor de edad <br>";
    } else if($age>50){
        $message .=", Eres Adulto Mayor <br>";
    }else {
        $message .=", Eres Menor de Edad <br>";
    }
    $message .= " " .($isLogin? "Ya estas logueado":"No Estas logueado")."<br>";
    echo $message;


});

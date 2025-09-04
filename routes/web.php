<?php

use Illuminate\Support\Facades\Route;

Route::get('/contacto', function(){
    return view("formulario");
});

Route::get('/', function () {
    echo "*************Variables y Tipos de Variables************<br><br>";
    $name = "Cesar Solano"; // var string
    echo $name;
    $age = rand(18, 40); // var tipo integer
    $height = 1.79; // var tipo float
    $isLogin = true; //var tipo boolean
    echo "<br>";
    echo "Mi nombre es $name, tengo $age y mido $height metros <br>";

    echo "*************Estructuras de Control************<br><br>";
    echo "<br>";
    $message = "Hola soy $name";
    if ($age >= 18) {
        $message .= ", Eres Mayor de edad <br>";
    } else if ($age > 50) {
        $message .= ", Eres Adulto Mayor <br>";
    } else {
        $message .= ", Eres Menor de Edad <br>";
    }
    $message .= " " . ($isLogin ? "Ya estas logueado" : "No Estas logueado") . "<br>";
    echo $message;
    echo "*************Funciones************<br><br>";

    echo printUser(age: $age, name: $name);
    printUserWithCallBack(name: $name, age: $age, callable: function () {
        echo "Esta es una función callback, saludos!!! <br>";
    });

    echo "*************Listas y Mapas************<br><br>";

    $lista = ["Cesar", "Solano", 19, true];
    echo $lista[1];

    $listProduct = [
        "Camiseta" => [

            "name" => "Camisa",
            "price" => 20.5,
            "stock" => 50,
            "isActive" => true
        ],
        "Pantalon" => [
            "name" => "Pantalon",
            "price" => 22.5,
            "stock" => 50,
            "isActive" => true
        ]
    ];
    echo $listProduct["Camiseta"]["stock"];

    echo "*************Bucles******<br><br>";

    for ($i = 0; $i < count($lista); $i++) {
        echo $lista[$i] . "<br>";
    }
    foreach ($listProduct as $product) {
        echo $product["name"] . " - " . $product["price"] . "<br>";
    }
});

function printUser(string $name, int $age)
{
    return "El nombre del usuario es $name y su edad es $age años <br>";
}

function printUserWithCallBack(string $name, int $age, callable $callable)
{
    echo "Soy $name y tengo $age años <br>";
    $callable();
}

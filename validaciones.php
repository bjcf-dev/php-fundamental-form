<?php
session_start();
require "function.inc.php";
// Inicializar variables
$errores = [];
$datos = [
    "nombre" => "",
    "apellidos" => "",
    "email" => "",
    "password" => "",
    "confirm_password" => "",
    "fecha_nacimiento" => "",
    "tarjeta" => "",
    "fecha_caducidad" => "",
    "codigo_seguridad" => ""
];
// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($datos as $campo => &$valor) {
        if (isset($_POST[$campo])) {
            $valor = trim($_POST[$campo]);
        }
    }

    // Validaciones usando funciones externas
    $errores["nombre"] = validarTexto("nombre", $datos["nombre"]);
    $errores["apellidos"] = validarTexto("apellidos", $datos["apellidos"]);
    $errores["email"] = validarEmail($datos["email"]);
    $errores["password"] = validarPassword($datos["password"]);
    $errores["confirm_password"] = validarConfirmPassword($datos["password"], $datos["confirm_password"]);
    $errores["tarjeta"] = validarTarjeta($datos["tarjeta"]);

    if (!empty($datos["tarjeta"])) {
        $errores["fecha_caducidad"] = validarFechaCaducidad($datos["fecha_caducidad"]);
        $errores["codigo_seguridad"] = validarCodigoSeguridad($datos["codigo_seguridad"]);
    }

    $errores = array_filter($errores);
    // Si no hay errores, guardar datos en sesión
    if (empty($errores)) {
        $_SESSION["usuario"] = $datos;
        $mensaje = "Registro exitoso.";
    }
}

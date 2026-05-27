<?php
// Validar con fuction parametros nombre apellidos email...
function validarTexto($campo, $valor)
{
    return empty($valor) || !preg_match("/^[A-ZÁÉÍÓÚÑ][a-záéíóúñ]+$/", $valor)
        ? "El $campo es obligatorio y debe comenzar con mayúscula." : null;
}
function validarEmail($email)
{
    return empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)
        ? "Debe ser un email válido." : null;
}

function validarPassword($password)
{
    return empty($password) || !preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{5,}$/", $password)
        ? "Debe tener al menos 5 caracteres, una mayúscula, una minúscula y un número." : null;
}

function validarConfirmPassword($password, $confirm_password)
{
    return $password !== $confirm_password ? "Las contraseñas no coinciden." : null;
}

function validarTarjeta($tarjeta)
{
    return !empty($tarjeta) && !preg_match("/^\d{16}$/", $tarjeta)
        ? "El número de tarjeta debe tener 16 dígitos." : null;
}

function validarFechaCaducidad($fecha_caducidad)
{
    return empty($fecha_caducidad) || strtotime($fecha_caducidad) <= time()
        ? "Debe ser una fecha futura." : null;
}

function validarCodigoSeguridad($codigo)
{
    return empty($codigo) || !preg_match("/^\d{3}$/", $codigo)
        ? "Debe contener exactamente 3 números." : null;
}

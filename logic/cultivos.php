<?php
// Nuevo: Lógica separada.
function calcularCosecha(int $dias): string
{
    if ($dias < 50) {
        return "Pronto";
    } elseif ($dias >= 50 && $dias <= 75) {
        return "Listo";
    } else {
        return "Tardío";
    }
}

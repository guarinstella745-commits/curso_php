<?php
declare(strict_types=1);

/**
 * ARCHIVO: models/model.php
 * DESCRIPCION: Modelo encargado de validar y retornar las rutas de los modulos
 */
class EnlacesPaginas
{
    /**
     * Valida el parametro enviado por el controlador contra la Lista Blanca.
     * Cualquier valor no autorizado redirige al modulo de inicio (previene LFI).
     */
    public static function enlacesPaginasModel(string $enlacesModel): string
    {
        return match ($enlacesModel) {
            // LISTA BLANCA: modulos explicitamente autorizados
            "nosotros", "servicios", "contactenos" => "views/modules/" . $enlacesModel . ".php",
            // Caso por defecto de la URL raiz
            "index" => "views/modules/inicio.php",
            // Proteccion de seguridad: parametro no autorizado -> inicio
            default => "views/modules/inicio.php",
        };
    }
}

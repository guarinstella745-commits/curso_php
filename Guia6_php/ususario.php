<?php
declare(strict_types=1);

class Usuario {
    //Propiedades privadas (Ocultacion t Encapsulamiento)
    private string $nombre;
    private string $email;

    public function __construct(string $nombre, string $email) {
        $this->nombre = $nombre;
        $this->email = $email;
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function setEmail(string $email): void {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Formato de email invalido");
        }
        $this->email = $email;
    }
}

// Instancia del objeto
$usuario = new Usuario("Carlos Gomez", "carlos.gomez@sena.edu.co");
echo "Usuario Registrado: " . $usuario->getNombre() . " (" . $usuario->getEmail() . ")";
?>
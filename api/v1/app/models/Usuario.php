<?php

namespace App\Models;

class Usuario implements \JsonSerializable {
    private int $id;
    private string $password;
    public string $nombre;
    public string $apellido;

    public function __construct(int $id = 0, string $nombre = '', string $apellido = '', string $password = '') {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->password = $password;
    }

    /* Getters */
    public function getId(): int {
        return $this->id;
    }
    
    public function getNombre(): string {
        return $this->nombre;
    }

    public function getApellido(): string {
        return $this->apellido;
    }

    public function getPassword(): string {
        return $this->password;
    }

    /* Setters */
    public function setId(int $id): void {
        $this->id = $id;
    }
    
    public function setNombre(string $nombre): void {
        $this->nombre = $nombre;
    }

    public function setApellido(string $apellido): void {
        $this->apellido = $apellido;
    }

    public function setPassword(string $password): void {
        $this->password = $password;
    }

    /* Formateos */
    public function toArray(): mixed {
        return [
            $this->id,
            $this->nombre,
            $this->apellido,
            $this->password
        ];
    }

    public function jsonSerialize(): mixed {
        return [
            'nombre' => $this->nombre,
            'apellido' => $this->apellido
        ];
    }
}
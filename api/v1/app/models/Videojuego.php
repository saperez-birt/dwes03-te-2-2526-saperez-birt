<?php

namespace App\Models;

class Videojuego implements \JsonSerializable {
    private int $id;
    public string $titulo;
    public string $descripcion;
    public string $genero;
    public float $precio;

    public function __construct(int $id = 0, string $titulo = '', string $descripcion = '', string $genero = '', float $precio = 0.0) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->descripcion = $descripcion;
        $this->genero = $genero;
        $this->precio = $precio;
    }

    /* Getters */
    public function getId(): int {
        return $this->id;
    }

    public function getTitulo(): string {
        return $this->titulo;
    }

    public function getDescripcion(): string {
        return $this->escripcion;
    }

    public function getGenero(): string {
        return $this->genero;
    }

    public function getPrecio(): float {
        return $this->precio;
    }

    /* Setters */
    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setTitulo(string $titulo): void {
        $this->titulo = $titulo;
    }

    public function setDescripcion(string $descripcion): void {
        $this->descripcion = $descripcion;
    }

    public function setGenero(string $genero): void {
        $this->genero = $genero;
    }

    public function setPrecio(float $precio): void {
        $this->precio = $precio;
    }

    /* Formateos */
    public function toArray(): array {
        return [
            $this->id,
            $this->titulo,
            $this->descripcion,
            $this->genero,
            $this->precio
        ];
    }
    
    public function jsonSerialize(): mixed {
        return [
            'titulo' => $this->titulo,
            'descripcion' => $this->descripcion,
            'genero' => $this->genero,
            'precio' => $this->precio
        ];
    }
}
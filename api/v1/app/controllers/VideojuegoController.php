<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Videojuego;
use App\Utils\CsvDataHandler;

class VideojuegoController {    
    public function getAllVideojuegos() {
        $videojuegos = CsvDataHandler::obtenerVideojuegos();
        http_response_code(200);
        return json_encode([
            'message' => 'Videojuegos recuperados correctamente',
            'data' => $videojuegos,
        ], JSON_UNESCAPED_UNICODE);
    }

    public function createVideojuego(array $data): string {
        $videojuego = new Videojuego(
            (int)$data['id'],
            $data['titulo'],
            $data['descripcion'],
            $data['genero'],
            (float)$data['precio']
        );

        CsvDataHandler::escribirVideojuego($videojuego);

        http_response_code(201);
        return json_encode([
            'message' => 'Videojuego creado correctamente',
            'data' => $videojuego,
        ], JSON_UNESCAPED_UNICODE);
    }

    public function getVideojuegoById(int $id): string {
        $videojuegos = CsvDataHandler::obtenerVideojuegos();
        $videojuego  = null;

        foreach ($videojuegos as $v) {
            if ($v->getId() === $id) {
                $videojuego = $v;
                break;
            }
        }

        if ($videojuego === null) {
            http_response_code(404);
            return json_encode(['error' => 'Videojuego no encontrado'], JSON_UNESCAPED_UNICODE);
        }

        http_response_code(200);
        return json_encode($videojuego, JSON_UNESCAPED_UNICODE);
    }

    public function updateVideojuegoById(int $id, array $data): string {
        $videojuegos = CsvDataHandler::obtenerVideojuegos();
        $encontrado  = false;

        foreach ($videojuegos as $videojuego) {
            if ($videojuego->getId() === $id) {
                $videojuego->setTitulo($data['titulo'] ?? $videojuego->getTitulo());
                $videojuego->setDescripcion($data['descripcion'] ?? $videojuego->getDescripcion());
                $videojuego->setGenero($data['genero'] ?? $videojuego->getGenero());
                if (isset($data['precio'])) {
                    $videojuego->setPrecio((float)$data['precio']);
                }
                $encontrado = true;
                break;
            }
        }

        if (!$encontrado) {
            http_response_code(404);
            return json_encode(['error' => 'Videojuego no encontrado'], JSON_UNESCAPED_UNICODE);
        }

        CsvDataHandler::sobrescribirVideojuegos($videojuegos);

        http_response_code(200);
        return json_encode(['message' => 'Videojuego actualizado'], JSON_UNESCAPED_UNICODE);
    }

    public function deleteVideojuegoById(int $id): string {
        $videojuegos = CsvDataHandler::obtenerVideojuegos();
        $nuevos      = [];
        $encontrado  = false;

        foreach ($videojuegos as $videojuego) {
            if ($videojuego->getId() === $id) {
                $encontrado = true;
                continue;
            }
            $nuevos[] = $videojuego;
        }

        if (!$encontrado) {
            http_response_code(404);
            return json_encode(['error' => 'Videojuego no encontrado'], JSON_UNESCAPED_UNICODE);
        }

        CsvDataHandler::sobrescribirVideojuegos($nuevos);

        http_response_code(200);
        return json_encode(['message' => 'Videojuego eliminado'], JSON_UNESCAPED_UNICODE);
    }
}
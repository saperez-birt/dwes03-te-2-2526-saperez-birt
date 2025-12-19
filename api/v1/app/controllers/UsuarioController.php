<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Usuario;
use App\Utils\CsvDataHandler;

class UsuarioController {    
    public function getAllUsuarios(): string {
        $usuarios = CsvDataHandler::obtenerUsuarios();
        http_response_code(200);
        return json_encode([
            'message' => 'Usuarios recuperados correctamente',
            'data' => $usuarios,
        ], JSON_UNESCAPED_UNICODE);
    }

    public function createUsuario(array $data): string {
        $usuario = new Usuario(
            (int)$data['id'],
            $data['nombre'],
            $data['apellido'],
            $data['password']
        );

        CsvDataHandler::escribirUsuario($usuario);

        http_response_code(201);
        return json_encode([
            'message' => 'Usuario creado correctamente',
            'data' => $usuario,
        ], JSON_UNESCAPED_UNICODE);
    }

    public function getUsuarioById(int $id): string {
        $usuarios = CsvDataHandler::obtenerUsuarios();
        $usuario  = null;

        foreach ($usuarios as $u) {
            if ($u->getId() === $id) {
                $usuario = $u;
                break;
            }
        }

        if ($usuario === null) {
            http_response_code(404);
            return json_encode(['error' => 'Usuario no encontrado'], JSON_UNESCAPED_UNICODE);
        }

        http_response_code(200);
        return json_encode($usuario, JSON_UNESCAPED_UNICODE);
    }

    public function updateUsuarioById(int $id, array $data): string {
        $usuarios = CsvDataHandler::obtenerUsuarios();

        $encontrado = false;
        foreach ($usuarios as $usuario) {
            if ($usuario->getId() === $id) {
                $usuario->setNombre($data['nombre'] ?? $usuario->getNombre());
                $usuario->setApellido($data['apellido'] ?? $usuario->getApellido());
                if (!empty($data['password'])) {
                    $usuario->setPassword($data['password']);
                }
                $encontrado = true;
                break;
            }
        }

        if (!$encontrado) {
            http_response_code(404);
            return json_encode(['error' => 'Usuario no encontrado'], JSON_UNESCAPED_UNICODE);
        }

        CsvDataHandler::sobrescribirUsuarios($usuarios);

        http_response_code(200);
        return json_encode(['message' => 'Usuario actualizado'], JSON_UNESCAPED_UNICODE);
    }

    public function deleteUsuarioById(int $id): string {
        $usuarios = CsvDataHandler::obtenerUsuarios();

        $nuevos = [];
        $encontrado = false;

        foreach ($usuarios as $usuario) {
            if ($usuario->getId() === $id) {
                $encontrado = true;
                continue;
            }
            $nuevos[] = $usuario;
        }

        if (!$encontrado) {
            http_response_code(404);
            return json_encode(['error' => 'Usuario no encontrado'], JSON_UNESCAPED_UNICODE);
        }

        CsvDataHandler::sobrescribirUsuarios($nuevos);

        http_response_code(200);
        return json_encode(['message' => 'Usuario eliminado'], JSON_UNESCAPED_UNICODE);
    }
}
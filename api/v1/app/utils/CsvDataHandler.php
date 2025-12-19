<?php

namespace App\Utils;

use App\Models\Usuario;
use App\Models\Videojuego;

class CsvDataHandler {
    private static array $ficheros = [];

    private static function cargarConfig(): void {
        if (empty(self::$ficheros)) {
            $config = parse_ini_file(__DIR__ . '/../../config/config.ini', true);
            self::$ficheros = $config['paths'];
        }

        return;
    }

    private static function obtenerFichero(string $fichero): string {
        self::cargarConfig();

        if(!isset(self::$ficheros[$fichero])) {
            throw new \Exception('No se ha definido la ruta para ese fichero.');
        }
        return self::$ficheros[$fichero];
    }

    public static function obtenerUsuarios(): array {
        $fichero = self::obtenerFichero('usuarios');
        $handle = fopen($fichero, 'r');

        if ($handle === false) {
            throw new \Exception('No se ha podido abrir el fichero CSV para lectura.');
        }

        $headers = fgetcsv($handle, 0, ',');
        $usuarios = [];

        while (($row = fgetcsv($handle, 0, ',')) !== false) {
            $data = array_combine($headers, $row);
            $usuarios[] = new Usuario(
                (int)$data['id'],
                $data['nombre'],
                $data['apellido'],
                $data['password']
            );
        }

        fclose($handle);
        return $usuarios;
    }

    public static function obtenerVideojuegos(): array {
        $fichero = self::obtenerFichero('videojuegos');
        $handle = fopen($fichero, 'r');

        if ($handle === false) {
            throw new \Exception('No se ha podido abrir el fichero CSV para lectura.');
        }

        $headers = fgetcsv($handle, 0, ',');
        $videojuegos = [];

        while (($row = fgetcsv($handle, 0, ',')) !== false) {
            $data = array_combine($headers, $row);
            $videojuegos[] = new Videojuego(
                (int)$data['id'],
                $data['titulo'],
                $data['descripcion'],
                $data['genero'],
                (float)$data['precio']
            );
        }

        fclose($handle);
        return $videojuegos;
    }

    public static function escribirUsuario(Usuario $usuario): void {
        $fichero = self::obtenerFichero('usuarios');
        $handle = fopen($fichero, 'a');

        if ($handle === false) {
            die('No se ha podido abrir el fichero CSV para escritura');
        }

        fputcsv($handle, $usuario->toArray());

        fclose($handle);
    }

    public static function escribirVideojuego(Videojuego $videojuego): void {
        $fichero = self::obtenerFichero('videojuegos');
        $handle = fopen($fichero, 'a');

        if ($handle === false) {
            die('No se ha podido abrir el fichero CSV para escritura');
        }

        fputcsv($handle, $videojuego->toArray());

        fclose($handle);
    }

    public static function sobrescribirUsuarios(array $usuarios): void {
        $fichero = self::obtenerFichero('usuarios');

        $handle = fopen($fichero, 'w');
        if ($handle === false) {
            throw new \Exception('No se ha podido abrir el fichero CSV para escritura');
        }

        fputcsv($handle, ['id', 'nombre', 'apellido', 'password']);

        foreach ($usuarios as $usuario) {
            fputcsv($handle, $usuario->toArray());
        }

        fclose($handle);
    }

    public static function sobrescribirVideojuegos(array $videojuegos): void {
        $fichero = self::obtenerFichero('videojuegos');

        $handle = fopen($fichero, 'w');
        if ($handle === false) {
            throw new \Exception('No se ha podido abrir el fichero CSV para escritura');
        }

        fputcsv($handle, ['id', 'titulo', 'descripcion', 'genero', 'precio']);

        foreach ($videojuegos as $videojuego) {
            fputcsv($handle, $videojuego->toArray());
        }

        fclose($handle);
    }
}
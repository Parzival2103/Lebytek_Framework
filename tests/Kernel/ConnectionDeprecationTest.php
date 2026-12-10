<?php

declare(strict_types=1);

use Lebytek\Framework\Kernel\Config\Config;
use Lebytek\Framework\Kernel\Database\Connection;
use Lebytek\Framework\Kernel\Exceptions\AppException;

test('Connection no emite deprecaciones al armar las opciones PDO', function (): void {
    $deprecations = [];
    set_error_handler(static function (int $level, string $message) use (&$deprecations): bool {
        $deprecations[] = $message;

        return true;
    }, E_DEPRECATED);

    try {
        Connection::reset();
        // Puerto sin servidor: las opciones se evalúan antes de intentar conectar.
        Connection::configure(['host' => '127.0.0.1', 'port' => 1]);
        Connection::getInstance();
    } catch (AppException) {
        // Se esperaba: no hay servidor MySQL en ese puerto.
    } finally {
        restore_error_handler();
        // Restaura la configuración del harness para el resto de las pruebas.
        Connection::configure((array) Config::get('database', []));
        Connection::reset();
    }

    assert_same([], $deprecations);
});

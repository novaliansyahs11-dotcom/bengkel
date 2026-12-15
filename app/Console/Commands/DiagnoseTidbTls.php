<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PDO;
use Throwable;

class DiagnoseTidbTls extends Command
{
    protected $signature = 'bengkel:diagnose-tidb-tls';

    protected $description = 'Diagnose the TiDB MySQL TLS configuration without exposing credentials';

    public function handle(): int
    {
        $config = config('database.connections.mysql');
        $options = $config['options'] ?? [];
        $sslCaConstant = PHP_VERSION_ID >= 80500 && class_exists('\Pdo\Mysql', false)
            ? \Pdo\Mysql::ATTR_SSL_CA
            : \PDO::MYSQL_ATTR_SSL_CA;
        $sslVerifyConstant = PHP_VERSION_ID >= 80500 && class_exists('\Pdo\Mysql', false)
            ? \Pdo\Mysql::ATTR_SSL_VERIFY_SERVER_CERT
            : \PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT;
        $sslCa = $options[$sslCaConstant] ?? null;

        $this->line('PDO MySQL extension: '.(extension_loaded('pdo_mysql') ? 'loaded' : 'missing'));
        $this->line('DB connection: '.config('database.default'));
        $this->line('DB host: '.($config['host'] ?? 'missing'));
        $this->line('DB port: '.($config['port'] ?? 'missing'));
        $this->line('DB database: '.($config['database'] ?? 'missing'));
        $this->line('DB URL override: '.(empty($config['url']) ? 'disabled' : 'configured'));
        $this->line('SSL CA path: '.$this->safeValue($sslCa));
        $this->line('SSL CA readable: '.(is_string($sslCa) && is_readable($sslCa) ? 'yes' : 'no'));
        $this->line('SSL verify server cert: '.(isset($options[$sslVerifyConstant]) && $options[$sslVerifyConstant] ? 'yes' : 'no'));

        if (!extension_loaded('pdo_mysql')) {
            $this->error('pdo_mysql is not loaded.');
            return self::FAILURE;
        }

        if (!is_string($sslCa) || !is_readable($sslCa)) {
            $this->error('SSL CA is missing or unreadable.');
            return self::FAILURE;
        }

        try {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                $config['host'],
                $config['port'],
                $config['database']
            );
            $pdo = PHP_VERSION_ID >= 80400
                ? \PDO::connect($dsn, $config['username'], $config['password'], $options)
                : new \PDO($dsn, $config['username'], $config['password'], $options);
            $pdo->query('SELECT 1');
            $this->info('Direct PDO SSL connection: success');
        } catch (Throwable $e) {
            $this->error('Direct PDO SSL connection: failed');
            $this->line('PDO exception class: '.get_class($e));
            $this->line('PDO exception code: '.($e->getCode() ?: 'none'));
            return self::FAILURE;
        }

        try {
            DB::connection()->select('SELECT 1');
            $this->info('Laravel PDO connection: success');
        } catch (Throwable $e) {
            $this->error('Laravel PDO connection: failed');
            $this->line('Laravel exception class: '.get_class($e));
            $this->line('Laravel exception code: '.($e->getCode() ?: 'none'));
            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    private function safeValue(mixed $value): string
    {
        return is_string($value) ? $value : 'missing';
    }
}

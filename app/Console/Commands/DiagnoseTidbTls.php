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
            return $this->failSafely('pdo_mysql extension is not loaded.');
        }

        if (!is_string($sslCa) || !is_readable($sslCa)) {
            return $this->failSafely('SSL CA file is missing or unreadable.');
        }

        $failed = false;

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
            $this->reportFailure('Direct PDO SSL connection', $e);
            $failed = true;
        }

        try {
            DB::connection('mysql')->select('SELECT 1');
            $this->info('Laravel PDO connection: success');
        } catch (Throwable $e) {
            $this->reportFailure('Laravel PDO connection', $e);
            $failed = true;
        }

        return $failed ? self::FAILURE : self::SUCCESS;
    }

    private function failSafely(string $stage, ?Throwable $exception = null): int
    {
        $this->reportFailure($stage, $exception);

        return self::FAILURE;
    }

    private function reportFailure(string $stage, ?Throwable $exception = null): void
    {
        $this->error($stage.': failed');

        if ($exception !== null) {
            $this->line('Exception class: '.get_class($exception));
            $this->line('Safe cause: '.$this->safeFailureReason($exception));
        } else {
            $this->line('Safe cause: '.$stage);
        }
    }

    private function safeFailureReason(Throwable $exception): string
    {
        $code = (string) $exception->getCode();
        $errorInfo = $exception instanceof \PDOException ? $exception->errorInfo : null;
        $driverCode = is_array($errorInfo) && isset($errorInfo[1]) ? (string) $errorInfo[1] : '';
        $message = strtolower($exception->getMessage());

        if (str_contains($message, 'insecure transport') || $driverCode === '1105' || $code === '1105') {
            return 'TiDB rejected the connection; verify TLS settings and the TiDB endpoint.';
        }

        if (str_contains($message, 'ssl') || str_contains($message, 'tls') || $driverCode === '2026' || $code === '2026') {
            return 'TLS negotiation failed; verify the CA Secret File, certificate validity, and TLS support.';
        }

        if ($driverCode === '1045' || $code === '1045') {
            return 'Database authentication was rejected; verify the Render database credentials.';
        }

        if (in_array($driverCode, ['2002', '2003', '2005', '2006', '2013'], true)
            || in_array($code, ['2002', '2003', '2005', '2006', '2013'], true)) {
            return 'Database host is unreachable or the connection timed out; verify endpoint and network availability.';
        }

        if ($code !== '' && $code !== '0') {
            return 'Connection failed with error code '.$code.'.';
        }

        return 'Connection failed; inspect Render logs and database availability.';
    }

    private function safeValue(mixed $value): string
    {
        return is_string($value) ? $value : 'missing';
    }
}

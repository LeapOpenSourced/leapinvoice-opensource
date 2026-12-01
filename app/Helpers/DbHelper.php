<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

trait DbHelper
{
    //

    protected function connectToPerfexDatabase()
    {
        $dsn = Session::get('tenant.dsn', null);
        if (str_starts_with($dsn, 'mysql://') || str_starts_with($dsn, 'mysqli://')) {
            $parts = parse_url($dsn);
            $dbDriver = $parts['scheme'];
            $username = $parts['user'] ?? 'root';
            $password = $parts['pass'] ?? '';
            $host = $parts['host'] ?? '127.0.0.1';
            $port = $parts['port'] ?? 3306;
            $dbname = ltrim($parts['path'], '/');
        } elseif (str_starts_with($dsn, 'mysqli:') || str_starts_with($dsn, 'mysql:')) {
            $dbDriver = explode(':', $dsn)[0];
            $params = explode(';', substr($dsn, strlen($dbDriver) + 1));
            $host = '127.0.0.1';
            $dbname = '';
            $username = 'root';
            $password = '';
            foreach ($params as $param) {
                [$key, $value] = explode('=', $param);
                if ($key === 'host') {
                    $host = $value;
                }
                if ($key === 'dbname') {
                    $dbname = $value;
                }
            }
        }

        $connectionName = 'tenant_'.md5($dsn);
        // Add connection to Laravel at runtime
        config([
            "database.connections.$connectionName" => [
                'driver' => 'mysql',
                'host' => config('app.perfex.host') ?? $host,
                'port' => config('app.perfex.port') ?? 3306,
                'database' => config('app.perfex.db') ?? $dbname,
                'username' => config('app.perfex.user') ?? $username,
                'password' => config('app.perfex.password') ?? $password,
                'charset' => 'utf8',
                'collation' => 'utf8_unicode_ci',
                'prefix' => '',
                'strict' => false,
            ],
        ]);

        return DB::connection($connectionName);
    }

    protected function getPaymentModes($toArray = false, $perPage = 0)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');
        if ($toArray) {
            return $db->table($slug.'_tblpayment_modes')->get()->toArray();
        }

        if ($perPage > 0) {
            return $db->table($slug.'_tblpayment_modes')->paginate($perPage);
        }

        return $db->table($slug.'_tblpayment_modes')->get();
    }

    protected function getPaymentMode($mode, $temp_slug = null)
    {
        $db = $this->connectToPerfexDatabase();
        $slug = Session::get('tenant.slug');

        if ($temp_slug) {
            $slug = $temp_slug;
        }

        return $db->table($slug.'_tblpayment_modes')
            ->where('id', $mode)
            ->first();
    }

    protected function getPaymentModeName($mode, $temp_slug = null)
    {
        $db = $this->connectToPerfexDatabase();

        $slug = $temp_slug;

        $query = $db->table($slug.'_tblpayment_modes');

        return $query
            ->where(function ($q) use ($mode) {
                $q->where('name', 'LIKE', '%'.$mode.'%')
                    ->orWhere('description', 'LIKE', '%'.$mode.'%');
            })
            ->first();
    }
}

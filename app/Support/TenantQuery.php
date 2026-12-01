<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Query builder for per-tenant tables. Every read, update and delete is
 * filtered by tenant_slug, and every insert is stamped with it.
 *
 * A null slug fails closed: tenant_slug is NOT NULL, so nothing matches
 * and inserts are rejected by the database.
 */
class TenantQuery extends Builder
{
    public const COLUMN = 'tenant_slug';

    protected ?string $tenantSlug = null;

    public static function table(string $table, ?string $slug, ?string $alias = null): self
    {
        $connection = DB::connection();
        $query = new self($connection, $connection->getQueryGrammar(), $connection->getPostProcessor());
        $query->tenantSlug = $slug === null ? null : (string) $slug;

        $query->from($alias ? "{$table} as {$alias}" : $table);
        $query->where(($alias ?? $table).'.'.self::COLUMN, '=', $query->tenantSlug);

        return $query;
    }

    public function insert(array $values)
    {
        return parent::insert($this->stampTenant($values));
    }

    public function insertOrIgnore(array $values)
    {
        return parent::insertOrIgnore($this->stampTenant($values));
    }

    public function insertGetId(array $values, $sequence = null)
    {
        return parent::insertGetId($this->stampTenant($values), $sequence);
    }

    public function upsert(array $values, array|string $uniqueBy, ?array $update = null)
    {
        return parent::upsert($this->stampTenant($values), $uniqueBy, $update);
    }

    /**
     * Sub-queries built from this one (nested wheres, clones for counts)
     * are plain builders; only the root query carries the tenant.
     */
    public function newQuery()
    {
        return new Builder($this->connection, $this->grammar, $this->processor);
    }

    private function stampTenant(array $values): array
    {
        if ($values === [] || $this->tenantSlug === null) {
            return $values;
        }

        if (! is_array(reset($values))) {
            return array_merge($values, [self::COLUMN => $this->tenantSlug]);
        }

        return array_map(
            fn (array $row) => array_merge($row, [self::COLUMN => $this->tenantSlug]),
            $values
        );
    }
}

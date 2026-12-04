<?php

namespace App\Http\Filters\V1;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class QueryFilter
{
    protected Builder $builder;

    protected array $sortable = [];

    public function __construct(protected Request $request)
    {
    }

    /**
     * Apply every filter method whose name
     * matches a query parameter.
     */
    public function apply(Builder $builder): Builder
    {
        $this->builder = $builder;

        foreach ($this->request->all() as $name => $value) {
            $method = Str::camel($name);

            if (method_exists($this, $method)) {
                $this->$method($value);
            }
        }

        return $this->builder;
    }

    /**
     * ?sort=name
     * ?sort=-createdAt
     * ?sort=name,-createdAt
     */
    protected function sort($value): void
    {
        $sortAttributes = explode(',', $value);

        foreach ($sortAttributes as $sortAttribute) {
            $direction = 'asc';

            // A leading minus means descending order
            if (str_starts_with($sortAttribute, '-')) {
                $direction = 'desc';
                $sortAttribute = substr($sortAttribute, 1);
            }

            // Ignore anything that is not on the whitelist
            if (
                ! in_array($sortAttribute, $this->sortable, true)
                && ! array_key_exists($sortAttribute, $this->sortable)
            ) {
                continue;
            }

            // Translate the public name to the real column name
            $columnName = $this->sortable[$sortAttribute] ?? $sortAttribute;

            $this->builder->orderBy($columnName, $direction);
        }
    }
}

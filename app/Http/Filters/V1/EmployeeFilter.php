<?php

namespace App\Http\Filters\V1;

class EmployeeFilter extends QueryFilter
{
    protected array $sortable = [
        'name',
        'email',
        'phone',
        'position',
        'department',
        'status',
        'created_at',
        'updated_at',
    ];
    /**
     * ?createdAt=2026-08-19
     * ?createdAt=2026-08-01,2026-08-31
     */
    public function createdAt($value)
    {
        $dates = explode(',', $value);

        if (count($dates) > 1) {
            return $this->builder->whereBetween('created_at', $dates);
        }

        return $this->builder->whereDate('created_at', $value);
    }
    /**
     * ?updatedAt=2026-08-19
     * ?updatedAt=2026-08-01,2026-08-31
     */
    public function updatedAt($value)
    {
        $dates = explode(',', $value);

        if (count($dates) > 1) {
            return $this->builder->whereBetween('updated_at', $dates);
        }

        return $this->builder->whereDate('updated_at', $value);
    }

    /**
     * ?status=active
     * ?status=active,inactive
     */
    public function status($value)
    {
        return $this->builder->whereIn(
            'status',
            explode(',', $value)
        );
    }

    /**
     * ?name=John
     * ?name=*John*
     */
    public function name($value)
    {
        $likeStr = str_replace('*', '%', $value);

        return $this->builder->where('name', 'like', $likeStr);
    }

    /**
     * ?department=IT
     * ?department=IT,HR
     */
    public function department($value)
    {
        return $this->builder->whereIn(
            'department',
            explode(',', $value)
        );
    }

    /**
     * ?position=Manager
     * ?position=Manager,Staff
     */
    public function position($value)
    {
        return $this->builder->whereIn(
            'position',
            explode(',', $value)
        );
    }
}
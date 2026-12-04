<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class APIController extends Controller
{
    use ApiResponse, AuthorizesRequests;
    public function include(string $relationship): bool
    {
        $param = request()->get('include');

        if (! isset($param)) {
            return false;
        }

        $includeValues = explode(',', strtolower($param));

        return in_array(strtolower($relationship), $includeValues);
    }
    public function isAbleTo(string $ability, $model = null): bool
    {
        try {
            $this->authorize($ability, $model);
            return true;
        } catch (AuthorizationException $e) {
            return false;
        }
    }
}


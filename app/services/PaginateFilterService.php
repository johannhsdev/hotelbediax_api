<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class PaginateFilterService
{

    /**
     * Colecciones paginadas y filtradas.
     *
     * @param Request $request
     * @param Builder $query
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function apply(Request $request, Builder $query, array $filters = [])
    {
        foreach ($filters as $filter => $callback) {
            if ($request->filled($filter)) {
                $callback($query, $request->input($filter));
            }
        }

        $perPage = (int) $request->get('per_page', 10);
        $perPage = max(1, min($perPage, 100)); // ✅ límite razonable

        return $query->paginate($perPage);
    }

}

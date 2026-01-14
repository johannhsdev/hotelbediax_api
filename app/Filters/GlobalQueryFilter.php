<?php

namespace App\Filters;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class GlobalQueryFilter
{
    protected Request $request;
    protected Builder $builder;

    /**
     * Mapa global (keys del frontend -> método)
     * Puedes crecerlo con lo común a toda la API.
     */
    protected array $filterMethodsMap = [
        //Destinos
        'd_name'        => 'filterDestionationName',
        'd_description' => 'filterDestionationDescription',
        'd_country_code' => 'filterDestionationCountryCode',
        'd_type' => 'filterDestionationType',
    ];

    /**
     * Permite inyectar filtros específicos por controlador
     * sin modificar la clase (clean y escalable).
     */
    public function __construct(Request $request, array $extraMap = [])
    {
        $this->request = $request;

        // extraMap tiene prioridad si repite keys
        $this->filterMethodsMap = array_merge($this->filterMethodsMap, $extraMap);
    }

    public function apply(Builder $builder): Builder
    {
        $this->builder = $builder;

        foreach ($this->filterMethodsMap as $requestKey => $methodName) {
            if ($this->request->filled($requestKey) && method_exists($this, $methodName)) {
                $value = $this->request->input($requestKey);
                $this->{$methodName}($value);
            }
        }

        return $this->builder;
    }

    //Destinos
    protected function filterDestionationName($value): void
    {
        $v = trim($value);
        $this->builder->where('name', 'like', "%{$v}%");
    }

    protected function filterDestionationDescription($value): void
    {
        $v = trim($value);
        $this->builder->where('description', 'like', "%{$v}%");
    }

    protected function filterDestionationCountryCode($value): void
    {
        $this->builder->where('country_code', $value);
    }

    protected function filterDestionationType($value): void
    {
        $this->builder->where('type', $value);
    }



}

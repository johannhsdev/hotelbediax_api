<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Filters\GlobalQueryFilter;
use App\Services\PaginateFilterService;
use App\Traits\ApiPaginationResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\DestionationResource;
use App\Http\Resources\DestionationCollection;
use App\Models\Destionation;
use App\Http\Requests\DestionationStoreRequest;
use App\Http\Requests\DestionationUpdateRequest;

class DestionationController extends Controller
{

use ApiPaginationResponse;

    public function __construct(
        private PaginateFilterService $paginateFilterService,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        try {
            $query = Destionation::orderByDesc('id');

            //Filtros globales
            (new GlobalQueryFilter($request))->apply($query);

            //Paginacion
            $paginator = $this->paginateFilterService->apply($request, $query);

            $destionations = DestionationResource::collection($paginator->items());

            return response()->json(
                $this->paginatedResponse($paginator, [
                    'destionations' => $destionations,
                ]),
                Response::HTTP_OK,
            );

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error al obtener los servicios médicos',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DestionationStoreRequest $request)
    {
        try
        {

            $destionation_data = [
                'name' => $request->name,
                'description' => $request->description,
                'country_code' => $request->country_code,
                'type' => $request->type
            ];

            $destionation = Destionation::create($destionation_data);

            return response()->json([
                'message' => 'Destino creado exitosamente',
                'destionation' => $destionation
            ], Response::HTTP_CREATED);

        } catch (Exception $e) {
            return response()->json(
                ['message' => 'Error al registrar destino', 'error' => $e->getMessage()],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {

            $destionation = Destionation::findOrFail($id);
            return new DestionationResource($destionation);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error al obtener el ver el destino',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DestionationUpdateRequest $request, string $id)
    {
        try {
            $destionation = Destionation::find($id);

            $destionation->update([
                'name' => $request->name,
                'description' => $request->description,
                'country_code' => $request->country_code,
                'type' => $request->type
            ]);

            return response()->json([
                'message' => 'Destino actualziado exitosamente',
                'destionation' => $destionation
            ], Response::HTTP_OK);

        } catch (Exception $e) {
            return response()->json(
                ['message' => 'Error al actualizar destino', 'error' => $e->getMessage()],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $destionation = Destionation::find($id);

            $destionation->delete();

            return response()->json([
                'message' => 'Destino eliminado correctamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al eliminar el destino',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Exports\ReporteExport;
use App\Services\SeizureActService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class SeizureActController extends Controller
{
    public function __construct(private SeizureActService $seizureActService){}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $rules = [
                'page' => 'nullable|integer',
                'perPage' => 'nullable|integer'
            ];
            $this->validatorMake($request->all(), $rules);

            $data = $this->seizureActService->list();

            return response()->json($data->response()->getData(true), Response::HTTP_OK);
        } catch (ValidationException $e) {
            return response()->json([
                'code' => 422,
                'message' => $e->getMessage(),
                'data' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        } catch (Exception $e) {
            return response()->json([
                'code' => 500,
                'message' => 'Error interno',
                'data' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
    
    public function create(Request $request)
    {
        try {
            $rules = [
                'financial_entity' => 'nullable',
                'agency' => 'nullable',
                'date' => 'nullable',
                'city' => 'nullable',
                'department' => 'nullable',
                'first_name' => 'nullable',
                'last_name' => 'nullable',
                'document_number' => 'nullable',
                'phone' => 'nullable',
            ];
            
            $this->validatorMake($request->all(), $rules);

            $data = $this->seizureActService->create($request->all(), $request->items);

            return response()->json(
                [
                    'data' => $data
                ], 
                Response::HTTP_OK
            );
        } catch (ValidationException $e) {
            return response()->json([
                'code' => 422,
                'message' => $e->getMessage(),
                'data' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        } catch (Exception $e) {
            return response()->json([
                'code' => 500,
                'message' => 'Error interno',
                'data' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

}

<?php

namespace App\Http\Controllers;

use App\Exports\ReporteExport;
use App\Services\CashMovementService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class CashMovementController extends Controller
{
    public function __construct(private CashMovementService $cashMovementService){}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $rules = [
                'page' => 'nullable|integer',
                'perPage' => 'nullable|integer',
                'cash_register_id' => 'nullable|integer',
            ];
            $this->validatorMake($request->all(), $rules);

            $data = $this->cashMovementService->list(
                $request->date_created_start, 
                $request->date_created_end, 
                intval($request->cash_register_id),
                intval($request->perPage)
            );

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
    
    public function cancel(Request $request, $id)
    {
        try {
            $rules = [
                'page' => 'nullable|integer',
                'perPage' => 'nullable|integer',
            ];
            $this->validatorMake($request->all(), $rules);

            $data = $this->cashMovementService->cancel(intval($id));

            return response()->json(
                $data, 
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

    public function exportList(Request $request) {
        try {
            $rules = [
                'page' => 'nullable|integer',
                'perPage' => 'nullable|integer'
            ];
            $this->validatorMake($request->all(), $rules);

            $dataArray = $this->cashMovementService->list(
                $request->date_created_start, 
                $request->date_created_end, 
                null,
                intval($request->perPage, 
                true)
            );
            // return $dataArray->resolve();
            $headings = [
                'Descripcion',
                'Monto',
                'Tipo',
                'Fecha',
                'Comprobante',
            ];
            $selectedColumns = [
                'description',
                'amount',
                'type',
                'datetime_created',
                'secuencial_number',
            ];
    
            $path = 'reportes/reporte.xlsx';
            Excel::store(new ReporteExport($dataArray->resolve(), $headings, $selectedColumns), $path, 'public');
            $url = Storage::url($path);
            return response()->json([
                'data' => url('/') . $url,
            ], 200);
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

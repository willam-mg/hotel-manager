<?php

namespace App\Http\Controllers;

use App\Http\Resources\CashRegisterResource;
use App\Models\CashRegister;
use App\Services\SystemSettingService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class SystemSettingController extends Controller
{
    public function __construct(private SystemSettingService $systemSettingService){}

    public function index(Request $request)
    {
        try {
            $rules = [
                'page' => 'nullable|integer',
                'perPage' => 'nullable|integer'
            ];
            $this->validatorMake($request->all(), $rules);

            $data = $this->systemSettingService->list();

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

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $rules = [
                'key' => 'required|string',
                'value' => 'required|string',
                'module' => 'required|string',
                'is_editable' => 'required|string',
                'description' => 'nullable|string',
            ];
            $this->validatorMake($request->all(), $rules);
            
            $cashRegister = $this->systemSettingService->create($request->all());

            return response()->json([
                'message' => 'Created Successfully',
                'data' => $cashRegister,
            ], Response::HTTP_CREATED);
        } catch (ValidationException $e) {
            return response()->json([
                'code' => Response::HTTP_UNPROCESSABLE_ENTITY,
                'message' => $e->getMessage(),
                'data' => []
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (Exception $e) {
            return response()->json([
                'code' => 500,
                'message' => $e->getMessage(),
                'data' => []
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json([
            'data' => $this->systemSettingService->find($id),
            'message' => 'Success'
        ], Response::HTTP_OK);
    }
    
    /**
     * Display the specified resource.
     */
    public function showCurrent()
    {
        return response()->json([
            'data' => $this->systemSettingService->findCurrent(),
            'message' => 'Success'
        ], Response::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $rules = [
                'key' => 'nullable|string',
                'value' => 'nullable|string',
                'module' => 'nullable|string',
                'is_editable' => 'nullable',
                'description' => 'nullable|string',
            ];
            
            $this->validatorMake($request->all(), $rules);

            $cashRegister = $this->systemSettingService->update($id, $request->all());

            return response()->json([
                'message' => 'Updated Successfully',
                'data' => $cashRegister,
            ], Response::HTTP_OK);
        } catch (ValidationException $e) {
            return response()->json([
                'code' => 422,
                'message' => $e->getMessage(),
                'data' => []
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (Exception $e) {
            return response()->json([
                'code' => 500,
                'message' => $e->getMessage(),
                'data' => []
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
    
}

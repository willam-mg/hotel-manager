<?php

namespace App\Http\Controllers;

use App\Services\ServicePaymentService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class ServicePaymentController extends Controller
{

    public function __construct(private ServicePaymentService $servicePaymentService) {}

    /**
     * Store a newly created resource in storage.
     */
    public function payment(Request $request)
    {
        try {
            $rules = [
                'service_name' => 'required|string',
                'amount' => 'required|numeric',
                'currency' => 'required|string',
                'payer_name' => 'required|string',
                'payer_document' => 'required|string',
                'detail' => 'nullable|string',
            ];
            $this->validatorMake($request->all(), $rules);
            
            $admin = $this->servicePaymentService->payment($request->all(), $request->detail);

            return response()->json([
                'message' => 'Created Successfully',
                'data' => $admin,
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
}

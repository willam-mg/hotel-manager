<?php

namespace App\Http\Controllers;

use App\Services\ExchangeFractioningService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class ExchangeFractioningController extends Controller
{

    public function __construct(private ExchangeFractioningService $exchangeFractioningService) {}

    /**
     * Store a newly created resource in storage.
     */
    public function create(Request $request)
    {
        try {
            $rules = [
                'currency' => 'required|string',
                'amount' => 'required|numeric|min:1',
                'pieces_number' => 'required|numeric|min:1',
                'amount_to_deliver' => 'required|numeric|min:1',
                'pieces_to_deliver' => 'required|numeric|min:1',
                'applicant_name' => 'required|string',
                'identity_card' => 'required|string',
            ];
            $this->validatorMake($request->all(), $rules);
            
            $admin = $this->exchangeFractioningService->create($request->all());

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

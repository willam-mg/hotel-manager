<?php

namespace App\Http\Controllers;

use App\Services\ForeignExchangeService;
use App\Services\TransactionService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class ForeignExchangeController extends Controller
{

    public function __construct(private ForeignExchangeService $foreignExchangeService) {}

    /**
     * Store a newly created resource in storage.
     */
    public function purchase(Request $request)
    {
        try {
            $rules = [
                'amount_bob' => 'required|numeric',
                'amount_usd' => 'required|numeric',
                'exchange_rate' => 'required|numeric',
                'client_name' => 'nullable',
                'detail' => 'nullable|string',
            ];
            $this->validatorMake($request->all(), $rules);
            
            $foreignExchange = $this->foreignExchangeService->purchase($request->all(), $request->detail);

            return response()->json([
                'message' => 'Created Successfully',
                'data' => $foreignExchange,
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
    
    public function sell(Request $request)
    {
        try {
            $rules = [
                'amount_bob' => 'required|numeric',
                'amount_usd' => 'required|numeric',
                'exchange_rate' => 'required|numeric',
                'client_name' => 'nullable',
                'detail' => 'nullable|string',
            ];
            $this->validatorMake($request->all(), $rules);
            
            $foreignExchange = $this->foreignExchangeService->sell($request->all(), $request->detail);

            return response()->json([
                'message' => 'Created Successfully',
                'data' => $foreignExchange,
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

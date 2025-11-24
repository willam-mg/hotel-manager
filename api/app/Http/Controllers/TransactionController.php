<?php

namespace App\Http\Controllers;

use App\Services\TransactionService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{

    public function __construct(private TransactionService $transactionService) {}

    /**
     * Store a newly created resource in storage.
     */
    public function deposit(Request $request)
    {
        try {
            $rules = [
                'account_id' => 'required|numeric',
                'account_number' => 'required|string',
                'account_holder_id' => 'required|numeric',
                'amount' => 'required|numeric|min:1',
                'currency' => 'required|string',
                'payer_name' => 'nullable|string',
                'payer_type_document' => 'nullable|string',
                'payer_document' => 'nullable|string',
                'payer_phone' => 'nullable|string',
                'detail' => 'nullable|string',
            ];
            $this->validatorMake($request->all(), $rules);
            
            $admin = $this->transactionService->deposit($request->all(), $request->detail);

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

    public function depositPlazoFijo(Request $request)
    {
        try {
            $rules = [
                'account_id' => 'required|numeric',
                'account_number' => 'required|string',
                'account_holder_id' => 'required|numeric',
                'amount' => 'required|numeric|min:1',
                'currency' => 'required|string',
                'payer_name' => 'nullable|string',
                'payer_type_document' => 'nullable|string',
                'payer_document' => 'nullable|string',
                'payer_phone' => 'nullable|string',
                'type_payment_plazo_fijo' => 'nullable|string',
                'interest_rate' => 'nullable|string',
                'term_months' => 'nullable|string',
                'total_interest' => 'nullable|string',
                'monthly_interest' => 'nullable|string',
                'final_amount' => 'nullable|string',
                'final_amount_with_monthly_interest' => 'nullable|string',
            ];
            $this->validatorMake($request->all(), $rules);
            
            $admin = $this->transactionService->depositPlazoFijo($request->all());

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
    
    public function withdraw(Request $request)
    {
        try {
            $rules = [
                'account_id' => 'required|numeric',
                'account_number' => 'required|string',
                'account_holder_id' => 'required|numeric',
                'amount' => 'required|numeric|min:1',
                'currency' => 'required|string',
                'confirmed' => 'nullable|boolean',
                'detail' => 'nullable|string',
            ];
            $this->validatorMake($request->all(), $rules);
            
            $admin = $this->transactionService->withdraw($request->all(), $request->detail, $request->confirmed);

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

    public function confirmTransaction($id, Request $request) {
        try {
            $transaction = $this->transactionService->confirmTransaction(intval($id), $request->detail);

            return response()->json([
                'message' => 'Created Successfully',
                'data' => $transaction,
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

<?php

namespace App\Http\Controllers;

use App\Services\LoanService;
use App\Services\TransactionService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class LoanController extends Controller
{

    public function __construct(private LoanService $loanService) {}

    /**
     * Store a newly created resource in storage.
     */
    public function payment(Request $request)
    {
        try {
            $rules = [
                'loan_number' => 'nullable|string',
                'account_holder_id' => 'required|numeric',
                'loan_installment_id' => 'required|numeric',
                'amount_due' => 'nullable|numeric|min:1',
                'amount_paid' => 'required|numeric|min:1',
                'currency' => 'nullable',
                'payer_name' => 'nullable',
                'payer_document' => 'nullable',
                'detail' => 'nullable|string', 
                'type_payment' => 'nullable|string', 
            ];
            $this->validatorMake($request->all(), $rules);
            
            $admin = $this->loanService->payment($request->all(), $request->detail);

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

    public function getLoanByNumber(Request $request)
    {
        try {
            $rules = [
                'loan_number' => 'required',
            ];
            $this->validatorMake($request->all(), $rules);
            
            return response()->json([
                'data' => $this->loanService->getLoanByNumber($request->loan_number),
                'message' => 'Success'
            ], Response::HTTP_OK);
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

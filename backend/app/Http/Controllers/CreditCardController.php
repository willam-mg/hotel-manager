<?php

namespace App\Http\Controllers;

use App\Services\CreditCardService;
use App\Services\TransferService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class CreditCardController extends Controller
{

    public function __construct(private CreditCardService $creditService) {}

    
    public function payment(Request $request)
    {
        try {
            $rules = [
                'credit_card_id' => 'required|numeric',
                'account_id' => 'required|numeric',
                'payment_type' => 'required',
                'amount' => 'required|numeric|min:1',
                'amount_other' => 'nullable|numeric|min:1',
                'detail' => 'nullable|string',
            ];
            $this->validatorMake($request->all(), $rules);
            
            $admin = $this->creditService->payment($request->all(), $request->detail);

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
                'credit_card_id' => 'required|numeric',
                'account_id' => 'required|numeric',
                'account_holder_id' => 'required|numeric',
                'amount' => 'required|numeric|min:1',
            ];
            $this->validatorMake($request->all(), $rules);
            
            $admin = $this->creditService->withdraw($request->all());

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
                'number' => 'required',
            ];
            $this->validatorMake($request->all(), $rules);
            
            return response()->json([
                'data' => $this->creditService->getLoanByNumber($request->number),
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
    
    public function withdrawConfirm($id, Request $request)
    {
        try {
            return response()->json([
                'data' => $this->creditService->withdrawConfirm(intval($id), $request->detail),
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

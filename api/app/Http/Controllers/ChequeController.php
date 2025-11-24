<?php

namespace App\Http\Controllers;

use App\Services\ChequeService;
use App\Services\TransferService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class ChequeController extends Controller
{

    public function __construct(private ChequeService $chequeService) {}

    /**
     * Store a newly created resource in storage.
     */
    public function cashed(Request $request)
    {
        try {
            $rules = [
                'account_id' => 'required',
                'cheque_number' => 'required',
                'currency' => 'required',
                'amount' => 'required',
            ];
            $this->validatorMake($request->all(), $rules);
            
            $transfer = $this->chequeService->cashed(
                $request->account_id,
                $request->cheque_number,
                $request->currency,
                $request->amount
            );

            return response()->json([
                'message' => 'Created Successfully',
                'data' => $transfer,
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
    
    public function emited(Request $request)
    {
        try {
            $rules = [
                'account_id' => 'required',
                'account_destination_id' => 'nullable',
                'cheque_number' => 'required',
                'currency' => 'required',
                'amount' => 'required',
                'payer_name' => 'nullable',
                'payer_document' => 'nullable',
            ];
            $this->validatorMake($request->all(), $rules);
            
            $cheque = $this->chequeService->emited(
                $request->account_id,
                $request->account_destination_id,
                $request->cheque_number,
                $request->currency,
                $request->amount,
                $request->payer_name,
                $request->payer_document
            );

            return response()->json([
                'message' => 'Created Successfully',
                'data' => $cheque,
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

    public function certificate(Request $request)
    {
        try {
            $rules = [
                'account_id' => 'required',
                'cheque_number' => 'required',
                'currency' => 'required',
                'amount' => 'required',
            ];
            $this->validatorMake($request->all(), $rules);
            
            $cheque = $this->chequeService->certificate(
                $request->account_id,
                $request->cheque_number,
                $request->currency,
                $request->amount
            );

            return response()->json([
                'message' => 'Created Successfully',
                'data' => $cheque,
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

    public function confirmPayment($id, Request $request) {
        try {
            $transaction = $this->chequeService->confirmPayment(intval($id), $request->detail);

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
    
    public function confirm($id) {
        try {
            $transaction = $this->chequeService->confirm(intval($id));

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

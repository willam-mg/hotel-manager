<?php

namespace App\Http\Controllers;

use App\Services\MoneyTransferService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class MoneyTransferController extends Controller
{

    public function __construct(private MoneyTransferService $moneyTransferService) {}

    /**
     * Store a newly created resource in storage.
     */
    public function sending(Request $request)
    {
        try {
            $rules = [
                'sender_name' => 'required|string',
                'sender_document' => 'required|string',
                'receiver_name' => 'required|string',
                'receiver_document' => 'required|string',
                'pickup_city' => 'required|string',
                'pickup_province' => 'required|string',
                'reference_code' => 'required|string',
                'amount' => 'required|numeric',
                'currency' => 'required|string',
                'comision' => 'nullable|numeric',
                'detail' => 'nullable|string',
            ];
            $this->validatorMake($request->all(), $rules);
            
            $admin = $this->moneyTransferService->sending($request->all(), $request->detail);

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

    public function payment(Request $request)
    {
        try {
            $rules = [
                'reference_code' => 'required|string',
                'detail' => 'nullable|string',
            ];
            $this->validatorMake($request->all(), $rules);
            
            $admin = $this->moneyTransferService->payment($request->all(), $request->detail);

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

    public function getMoneyTransfer($referenceCode)
    {
        try {
            $moneyTransfer = $this->moneyTransferService->getMoneyTransfer($referenceCode);

            return response()->json([
                'message' => 'Created Successfully',
                'data' => $moneyTransfer,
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

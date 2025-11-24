<?php

namespace App\Http\Controllers;

use App\Services\TransferService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class TransferController extends Controller
{

    public function __construct(private TransferService $transferService) {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $rules = [
                'account_origin_id' => 'required|numeric',
                'account_destination_id' => 'required|numeric',
                'account_holder_origin_id' => 'required|numeric',
                'account_holder_destination_id' => 'required|numeric',
                'currency' => 'required|string',
                'amount' => 'nullable|numeric|min:1',
                'detail' => 'nullable|string',
            ];
            $this->validatorMake($request->all(), $rules);
            
            $transfer = $this->transferService->createTransfer(
                $request->account_origin_id,
                $request->account_holder_origin_id,
                $request->account_destination_id,
                $request->account_holder_destination_id,
                $request->currency,
                $request->amount,
                $request->detail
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
}

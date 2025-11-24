<?php

namespace App\Http\Controllers;

use App\Services\FormRegistrationService;
use App\Services\TransactionService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class FormRegistrationController extends Controller
{

    public function __construct(private FormRegistrationService $formRegistrationService) {}

    /**
     * Store a newly created resource in storage.
     */
    public function createFormPc001(Request $request)
    {
        try {
            $rules = [
                'full_name' => 'nullable|string|max:255',
                'identity_card' => 'nullable|string|max:50',
                'civil_status' => 'nullable|string|max:50',
                'address' => 'nullable|string|max:255',
                'landline' => 'nullable|string|max:20',
                'mobile' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:255',
                'income_type' => 'nullable|string|max:100',
                'workplace' => 'nullable|string|max:255',
                'workplace_address' => 'nullable|string|max:255',
                'monthly_income' => 'nullable|numeric|min:0',
                'funds_origin' => 'nullable|string|max:1000',
                'funds_destination' => 'nullable|string|max:1000',
                'cash_register_id' => 'nullable|numeric',
            ];
            $this->validatorMake($request->all(), $rules);
            
            $forCreated = $this->formRegistrationService->registerFormPc001($request->all());

            return response()->json([
                'message' => 'Created Successfully',
                'data' => $forCreated,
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

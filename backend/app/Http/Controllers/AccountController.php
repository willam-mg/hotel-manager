<?php

namespace App\Http\Controllers;

use App\Services\AccountService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class AccountController extends Controller
{

    public function __construct(private AccountService $accountService) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $rules = [
                'page' => 'nullable|integer',
                'perPage' => 'nullable|integer',
                'account_number' => 'nullable|integer',
                'type' => 'nullable'
            ];
            $this->validatorMake($request->all(), $rules);

            $data = $this->accountService->list($request->account_number, $request->type, $request->perPage??10);

            return response()->json($data->response()->getData(true), Response::HTTP_OK);
        } catch (ValidationException $e) {
            return response()->json([
                'code' => 422,
                'message' => $e->getMessage(),
                'data' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        } catch (Exception $e) {
            return response()->json([
                'code' => 500,
                'message' => 'Error interno',
                'data' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }    

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json([
            'data' => $this->accountService->find($id),
            'message' => 'Success'
        ], Response::HTTP_OK);
    }
}

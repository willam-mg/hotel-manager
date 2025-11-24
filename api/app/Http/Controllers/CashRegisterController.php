<?php

namespace App\Http\Controllers;

use App\Http\Resources\CashRegisterResource;
use App\Models\CashRegister;
use App\Services\CashRegisterService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class CashRegisterController extends Controller
{
    public function __construct(private CashRegisterService $cashRegisterService){}
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $rules = [
                'page' => 'nullable|integer',
                'perPage' => 'nullable|integer'
            ];
            $this->validatorMake($request->all(), $rules);

            $data = $this->cashRegisterService->list($request->perPage);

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
    
    public function myCashRegisters(int $cashierId, Request $request)
    {
        try {
            $rules = [
                'page' => 'nullable|integer',
                'perPage' => 'nullable|integer'
            ];
            $this->validatorMake($request->all(), $rules);

            $data = $this->cashRegisterService->myCashRegisters($cashierId, intval($request->perPage));

            return response()->json($data, Response::HTTP_OK);
            // return response()->json($data->response()->getData(true), Response::HTTP_OK);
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
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $rules = [
                'opening_amount' => 'required|numeric',
                'closing_amount' => 'nullable|numeric',
                'status' => 'required|string',
                'opened_at' => 'required|date',
                'closed_at' => 'nullable|date',
                'observations' => 'nullable|string',
                'currency' => 'required|string',
            ];
            $this->validatorMake($request->all(), $rules);
            
            $cashRegister = $this->cashRegisterService->create($request->all());

            return response()->json([
                'message' => 'Created Successfully',
                'data' => $cashRegister,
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

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json([
            'data' => $this->cashRegisterService->find($id),
            'message' => 'Success'
        ], Response::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $rules = [
                'name' => 'required|string',
                'role' => 'required|string',
                'area' => 'nullable|string',
                'photo_src' => 'nullable',
            ];
            
            $this->validatorMake($request->all(), $rules);

            $cashRegister = $this->cashRegisterService->update($id, $request->all());

            return response()->json([
                'message' => 'Updated Successfully',
                'data' => $cashRegister,
            ], Response::HTTP_OK);
        } catch (ValidationException $e) {
            return response()->json([
                'code' => 422,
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $this->cashRegisterService->delete($id);
            return response()->json([
                'data' => 'Eliminado'
            ], Response::HTTP_OK);
        } catch (ValidationException $e) {
            return response()->json([
                'code' => 422,
                'message' => $e->getMessage(),
                'data' => $e->getMessage()
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (Exception $e) {
            return response()->json([
                'code' => 500,
                'message' => 'Error interno',
                'data' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function restore(string $id)
    {
        try {
            $this->cashRegisterService->restore($id);
            return response()->json([
                'data' => 'Restored'
            ], Response::HTTP_OK);
        } catch (ValidationException $e) {
            return response()->json([
                'code' => 422,
                'message' => $e->getMessage(),
                'data' => $e->getMessage()
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (Exception $e) {
            return response()->json([
                'code' => 500,
                'message' => 'Error interno',
                'data' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function openCashRegister(Request $request) {
        try {
            $rules = [
                'opening_amount' => 'required|numeric',
                'currency' => 'required|string',
            ];
            $this->validatorMake($request->all(), $rules);
            
            $cashRegister = $this->cashRegisterService->openCashRegister($request->opening_amount, $request->currency);

            return response()->json([
                'message' => 'Created Successfully',
                'data' => $cashRegister,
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
    
    public function addAmountCashRegister(Request $request) {
        try {
            $rules = [
                'cash_register_id' => 'required|numeric',
                'amount' => 'required|numeric',
            ];
            $this->validatorMake($request->all(), $rules);
            
            $cashRegister = $this->cashRegisterService->addAmountCashRegister($request->cash_register_id, $request->amount);

            return response()->json([
                'message' => 'Guardado exitosamente',
                'data' => $cashRegister,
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
    
    public function withdrawAmountCashRegister(Request $request) {
        try {
            $rules = [
                'cash_register_id' => 'required|numeric',
                'amount' => 'required|numeric',
            ];
            $this->validatorMake($request->all(), $rules);
            
            $cashRegister = $this->cashRegisterService->withdrawAmountCashRegister($request->cash_register_id, $request->amount);

            return response()->json([
                'message' => 'Guardado exitosamente',
                'data' => $cashRegister,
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

    public function closeCashRegister(Request $request) {
        try {
            $rules = [
                'cash_register_id' => 'required|numeric',
                'closing_amount' => 'required|numeric',
                'observations' => 'required|string',
            ];
            $this->validatorMake($request->all(), $rules);
            
            $cashRegister = $this->cashRegisterService->closeCashRegister($request->cash_register_id, $request->closing_amount, $request->observations);

            return response()->json([
                'message' => 'Guardado exitosamente',
                'data' => $cashRegister,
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

    public function getCashRegisterOpened($currency) {
        try {

            $cashRegister = $this->cashRegisterService->getOpened($currency);

            return response()->json([
                'message' => 'Encontrado exitosamente',
                'data' => $cashRegister,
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

    public function declare(Request $request)
    {
        try {
            $rules = [
                'cash_register_id' => 'required|numeric',
                'amount' => 'required|numeric',
            ];
            $this->validatorMake($request->all(), $rules);

            $cashRegister = $this->cashRegisterService->declare($request->cash_register_id, $request->amount);

            return response()->json([
                'message' => 'Declarado exitosamente',
                'data' => CashRegisterResource::make($cashRegister),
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
    
    public function close(Request $request)
    {
        try {
            $rules = [
                'cash_register_id' => 'required|numeric',
            ];
            $this->validatorMake($request->all(), $rules);

            $cashRegister = $this->cashRegisterService->close($request->cash_register_id);

            return response()->json([
                'message' => 'Declarado exitosamente',
                'data' => CashRegisterResource::make($cashRegister),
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

    public function difference(Request $request)
    {
        try {
            $rules = [
                'cash_register_id' => 'required|numeric',
                'real_amount' => 'required|numeric',
                'type' => 'required|string',
                'reason' => 'required|string',
            ];
            $this->validatorMake($request->all(), $rules);

            $cashDifference = $this->cashRegisterService->registerDifference(
                $request->cash_register_id, 
                $request->real_amount,
                $request->type,
                $request->reason
            );

            return response()->json([
                'message' => 'Declarado exitosamente',
                'data' => $cashDifference,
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
    
    /**
     * Guarda el conteo de monedas y billetes del cajero.
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function cashCount(Request $request)
    {
        try {
            $rules = [
                'cash_register_id' => 'required|numeric',
                'dataCashCount' => 'required',
                'currency' => 'required',
            ];
            $this->validatorMake($request->all(), $rules);

            $dataConverted = [];
            foreach ($request->dataCashCount as $denomination => $values) {
                $dataConverted[] = [
                    'denomination' => $denomination,
                    'currency' => $request->currency,
                    'quantity' => $values['quantity'],
                    'total' => $values['total'],
                ];
            }

            $cashCounts = $this->cashRegisterService->cashCount(
                $request->cash_register_id, 
                $dataConverted,
            );

            return response()->json([
                'message' => 'Guardado exitosamente',
                'data' => $cashCounts,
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

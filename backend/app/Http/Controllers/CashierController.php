<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CashierService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CashierController extends Controller
{
    public function __construct(private CashierService $cashierService) {}
    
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

            $data = $this->cashierService->list(intval($request->perPage));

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
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $rules = [
                'email' => [
                    'required',
                    'email',
                    // Rule::unique('users')->whereNull('deleted_at'),
                ],
                'password' => 'required|string|min:6',
                'name' => 'required|string',
                'phone' => 'nullable',
                'address' => 'nullable|string',
                'photo_src' => 'nullable|image|max:2048', // 2MB máximo
            ];
            $this->validatorMake($request->all(), $rules);
            
            $admin = $this->cashierService->create($request->except('photo_src'), $request->photo_src);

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

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json([
            'data' => $this->cashierService->find($id),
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
                'phone' => 'nullable',
                'address' => 'nullable|string',
                'photo_src' => 'nullable',
            ];
            
            $this->validatorMake($request->all(), $rules);

            $admin = $this->cashierService->update($id, $request->except('photo_src'), $request->photo_src);

            return response()->json([
                'message' => 'Updated Successfully',
                'data' => $admin,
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

    public function changePassword(Request $request, string $id)
    {
        try {
            $rules = [
                'password' => 'required|string',
            ];
            
            $this->validatorMake($request->all(), $rules);

            $admin = $this->cashierService->changePassword($id, $request->password);

            return response()->json([
                'message' => 'Updated Successfully',
                'data' => $admin,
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
            $this->cashierService->delete($id);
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
            $this->cashierService->restore($id);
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
}

<?php
namespace App\Services;

use App\Http\Resources\AdminResource;
use App\Models\Admin;
use App\Models\User;
use App\Services\Helpers\FileUploadService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminService
{
    public function __construct(private FileUploadService $fileUploadService) {}

    public function list(int $perPage = 10): AnonymousResourceCollection
    {
        $dataResult = Admin::paginate($perPage);
        return AdminResource::collection($dataResult);
    }

    public function find(int $id): ?AdminResource
    {
        return new AdminResource(Admin::findOrFail($id));
    }

    public function create(Array $data, $photo = null): AdminResource
    {
        try {
            $user = User::where('email', $data['email'])->first();

            DB::beginTransaction();
            if (!$user) {
                $user = User::create([
                    'email' => $data['email'],
                    'password' => Hash::make('password'),
                ]);
            }

            $data['user_id'] = $user->id;
            $admin = Admin::create($data);

            if ($photo) {
                $admin->photo_src = $this->fileUploadService->saveImage($photo, $admin->id, 'admin');
                $admin->save();
            }
            DB::commit();
            return new AdminResource($admin);
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    public function update(int $id, Array $data, $photo = null): AdminResource
    {
        try {
            $admin = Admin::findOrFail($id);

            DB::beginTransaction();
            $admin->update($data);
            
            if ($photo) {
                $admin->photo_src = $this->fileUploadService->saveImage($photo, $admin->id, 'admin', $admin->photo_src);
                $admin->save();
            }
            DB::commit();
            return new AdminResource($admin);
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    public function changePassword(int $id, string $password): AdminResource
    {
        try {
            $admin = Admin::findOrFail($id);
            $user = $admin->user;
            DB::beginTransaction();

            $user->password = Hash::make($password);
            $user->save();
            
            DB::commit();
            return new AdminResource($admin);
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    public function delete(int $id): void
    {
        try {
            $admin = Admin::findOrFail($id);
            DB::beginTransaction();
            $admin->delete();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    public function restore(int $id): void
    {
        try {
            $branchOffice = Admin::withTrashed()->findOrfail($id);        
            DB::beginTransaction();
            $branchOffice->restore();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }
}

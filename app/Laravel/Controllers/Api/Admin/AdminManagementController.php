<?php

namespace App\Laravel\Controllers\Api\Admin;

/*
 * Request Validator
 */

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\Admin;
use App\Laravel\Requests\Api\AdminCreateRequest;
use App\Laravel\Requests\Api\AdminUpdateRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;

use App\Laravel\Transformers\{AdminTransformer, TransformerManager};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/* App Classes
 */

class AdminManagementController extends Controller
{
    use ResponseGenerator;

    protected $data, $guard, $response, $response_code, $transformer;

    public function __construct()
    {
        parent::__construct();
        $this->transformer = new TransformerManager;
        $this->guard = "api-admin";
        $this->response = array(
            "msg" => "Bad Request.",
            "status" => FALSE,
            'status_code' => "BAD_REQUEST"
        );
        $this->response_code = 400;
    }

    public function index(PageRequest $request)
    {
        $per_page = $request->input('per_page', 10);
        $admins = Admin::orderBy('updated_at', "DESC")
            ->paginate($per_page);

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "ADMIN_LIST";
        $this->response['msg'] = "Admin list.";
        $this->response = array_merge($this->response, $this->response_pagination($admins));
        $this->response['data'] = $this->transformer->transform($admins, new AdminTransformer, 'collection');
        $this->response_code = 200;

        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function deleted(PageRequest $request)
    {
        $per_page = $request->input('per_page', 10);
        $admins = Admin::onlyTrashed()->paginate($per_page);

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "ADMIN_TRASHED_LIST";
        $this->response['msg'] = "Admin Trashed list.";
        $this->response = array_merge($this->response, $this->response_pagination($admins));
        $this->response['data'] = $this->transformer->transform($admins, new AdminTransformer, 'collection');
        $this->response_code = 200;

        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function show(PageRequest $request, $id = null)
    {
        $admin = Admin::find($id);

        if (!$admin) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "ADMIN_NOT_FOUND";
            $this->response['msg'] = "Admin not found.";
            $this->response_code = 404;

            goto callback;
        }

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "ADMIN_DETAIL";
        $this->response['msg'] = "Admin detail.";
        $this->response['data'] = $this->transformer->transform($admin, new AdminTransformer, 'item');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function store(AdminCreateRequest $request)
    {
        DB::beginTransaction();

        try {
            $admin = new Admin;
            $admin->full_name = strtoupper($request->input('full_name'));
            $admin->email = strtolower($request->input('email'));
            $admin->password = bcrypt($request->input('password'));

            $admin->save();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "ADMIN_CREATED";
            $this->response['msg'] = "Admin was successfully created.";
            $this->response_code = 201;
        } catch (\Throwable $th) {
            DB::rollback();

            Log::info("ERROR: ", array($th));

            $this->response['status'] = FALSE;
            $this->response['status_code'] = "SERVER_ERROR";
            $this->response['msg'] = "Server Error: Code #{$th->getMessage()}";
            $this->response_code = 500;
        }

        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function update(AdminUpdateRequest $request, $id = null)
    {
        $admin = Admin::find($id);

        if (!$admin) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "ADMIN_NOT_FOUND";
            $this->response['msg'] = "Admin not found.";
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {
            if ($request->filled('full_name')) {
                $admin->full_name = mb_strtoupper($request->input('full_name'));
            }
            if ($request->filled('email')) {
                $admin->email = strtolower($request->input('email'));
            }
            if ($request->filled('password')) {
                $admin->password = bcrypt($request->input('password'));
            }

            $admin->save();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "ADMIN_UPDATED";
            $this->response['msg'] = "Admin was successfully updated.";
            $this->response['data'] = $this->transformer->transform($admin, new AdminTransformer, 'item');
            $this->response_code = 200;
        } catch (\Throwable $th) {
            DB::rollback();

            Log::info("ERROR: ", array($th));

            $this->response['status'] = FALSE;
            $this->response['status_code'] = "SERVER_ERROR";
            $this->response['msg'] = "Server Error: Code #{$th->getMessage()}";
            $this->response_code = 500;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function destroy(PageRequest $request, $id = null)
    {
        $admin = Admin::find($id);

        if (!$admin) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "ADMIN_NOT_FOUND";
            $this->response['msg'] = "Admin not found.";
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {
            $admin->delete();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "ADMIN_DELETED";
            $this->response['msg'] = "Admin was successfully deleted.";
            $this->response_code = 200;
        } catch (\Throwable $th) {
            DB::rollback();

            Log::info("ERROR: ", array($th));

            $this->response['status'] = FALSE;
            $this->response['status_code'] = "SERVER_ERROR";
            $this->response['msg'] = "Server Error: Code #{$th->getMessage()}";
            $this->response_code = 500;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function restore(PageRequest $request, $id = null)
    {
        $admin = Admin::onlyTrashed()->find($id);

        if (!$admin) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "ADMIN_NOT_FOUND";
            $this->response['msg'] = "Admin not found.";
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {
            $admin->restore();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "ADMIN_RESTORED";
            $this->response['msg'] = "Admin was successfully restored.";
            $this->response_code = 200;
        } catch (\Throwable $th) {
            DB::rollback();

            Log::info("ERROR: ", array($th));

            $this->response['status'] = FALSE;
            $this->response['status_code'] = "SERVER_ERROR";
            $this->response['msg'] = "Server Error: Code #{$th->getMessage()}";
            $this->response_code = 500;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }
}

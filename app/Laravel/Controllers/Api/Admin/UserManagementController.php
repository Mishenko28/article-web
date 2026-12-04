<?php

namespace App\Laravel\Controllers\Api\Admin;

/*
 * Request Validator
 */

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\User;
use App\Laravel\Requests\Api\UserCreateRequest;
use App\Laravel\Requests\Api\UserUpdateRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;

use App\Laravel\Transformers\{UserTransformer, TransformerManager};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/* App Classes
 */

class UserManagementController extends Controller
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
        $users = User::orderBy('updated_at', "DESC")
            ->paginate($per_page);

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "USER_LIST";
        $this->response['msg'] = "User list.";
        $this->response = array_merge($this->response, $this->response_pagination($users));
        $this->response['data'] = $this->transformer->transform($users, new UserTransformer, 'collection');
        $this->response_code = 200;

        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function deleted(PageRequest $request)
    {
        $per_page = $request->input('per_page', 10);
        $users = User::onlyTrashed()->paginate($per_page);

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "USER_TRASHED_LIST";
        $this->response['msg'] = "User Trashed list.";
        $this->response = array_merge($this->response, $this->response_pagination($users));
        $this->response['data'] = $this->transformer->transform($users, new UserTransformer, 'collection');
        $this->response_code = 200;

        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function show(PageRequest $request, $id = null)
    {
        $user = User::find($id);

        if (!$user) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "USER_NOT_FOUND";
            $this->response['msg'] = "User not found.";
            $this->response_code = 404;

            goto callback;
        }

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "USER_DETAIL";
        $this->response['msg'] = "User detail.";
        $this->response['data'] = $this->transformer->transform($user, new UserTransformer, 'item');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function store(UserCreateRequest $request)
    {
        DB::beginTransaction();

        try {
            $user = new User;
            $user->first_name = strtoupper($request->input('first_name'));
            $user->middle_name = strtoupper($request->input('middle_name'));
            $user->last_name = strtoupper($request->input('last_name'));
            $user->email = strtolower($request->input('email'));
            $user->password = bcrypt($request->input('password'));

            $user->save();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "USER_CREATED";
            $this->response['msg'] = "User was successfully created.";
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

    public function update(UserUpdateRequest $request, $id = null)
    {
        $user = User::find($id);

        if (!$user) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "USER_NOT_FOUND";
            $this->response['msg'] = "User not found.";
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {
            if ($request->filled('first_name')) {
                $user->first_name = strtoupper($request->input('first_name'));
            }
            if ($request->filled('middle_name')) {
                $user->middle_name = strtoupper($request->input('middle_name'));
            }
            if ($request->filled('last_name')) {
                $user->last_name = strtoupper($request->input('last_name'));
            }
            if ($request->filled('email')) {
                $user->email = strtolower($request->input('email'));
            }
            if ($request->filled('password')) {
                $user->password = bcrypt($request->input('password'));
            }

            $user->save();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "USER_UPDATED";
            $this->response['msg'] = "User was successfully updated.";
            $this->response['data'] = $this->transformer->transform($user, new UserTransformer, 'item');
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
        $user = User::find($id);

        if (!$user) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "USER_NOT_FOUND";
            $this->response['msg'] = "User not found.";
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {
            $user->delete();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "USER_DELETED";
            $this->response['msg'] = "User was successfully deleted.";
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
        $user = User::onlyTrashed()->find($id);

        if (!$user) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "USER_NOT_FOUND";
            $this->response['msg'] = "User not found.";
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {
            $user->restore();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "USER_RESTORED";
            $this->response['msg'] = "User was successfully restored.";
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

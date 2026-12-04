<?php

namespace App\Laravel\Controllers\Api\Admin;

/*
 * Request Validator
 */

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;

use App\Laravel\Transformers\{AdminTransformer, TransformerManager};

/* App Classes
 */

class AuthenticationController extends Controller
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

    public function login(PageRequest $request)
    {
        $password  = $request->input('password');
        $email =  strtolower($request->input('email'));

        if (!$token = auth($this->guard)->attempt(['email' => $email, 'password' => $password])) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "UNAUTHORIZED";
            $this->response['msg'] = "Invalid account credentials.";
            $this->response_code = 401;
            goto  callback;
        }

        $admin =  auth($this->guard)->user();

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "LOGIN_SUCCESS";
        $this->response['msg'] = "Hi {$admin->full_name}!";
        $this->response['token'] = $token;
        $this->response['token_type'] = "Bearer";
        $this->response['data'] = $this->transformer->transform($admin, new AdminTransformer, 'item');

        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function logout(PageRequest $request)
    {
        $admin = auth($this->guard)->user();
        if ($admin) {
            auth($this->guard)->logout();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "LOGOUT_SUCCESS";
            $this->response['msg'] = "Session closed.";
            $this->response_code = 200;
            goto callback;
        }

        $this->response['status_code'] = "UNAUTHORIZED";
        $this->response['msg'] = "No session found.";

        $this->response_code = 401;


        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function check_login(PageRequest $request)
    {
        $admin = auth($this->guard)->user();

        if (!$admin) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "UNAUTHORIZED";
            $this->response['msg'] = "Invalid/Expired token. Do refresh token.";
            $this->response_code = 401;
            goto  callback;
        }

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "LOGIN_SUCCESS";
        $this->response['msg'] = "Welcome {$admin->full_name}!";
        $this->response['data'] = $this->transformer->transform($admin, new AdminTransformer, 'item');

        $this->response_code = 200;
        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function refresh_token(PageRequest $request)
    {
        /** 
         * @var \PHPOpenSourceSaver\JWTAuth\JWTGuard $guard
         **/
        $guard = auth($this->guard);
        $new_token = $guard->refresh();

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "ACCESS_TOKEN_UPDATED";
        $this->response['msg'] = "New access token assigned.";
        $this->response['token'] = $new_token;
        $this->response['token_type'] = "Bearer";

        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }
}

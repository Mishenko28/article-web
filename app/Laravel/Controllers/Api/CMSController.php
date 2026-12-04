<?php

namespace App\Laravel\Controllers\Api;

/*
 * Request Validator
 */

use App\Laravel\Models\CMS;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;

use App\Laravel\Transformers\{CMSTransformer, TransformerManager};

/* App Classes
 */

class CMSController extends Controller
{
    use ResponseGenerator;

    protected $data, $guard, $response, $response_code, $transformer;

    public function __construct()
    {
        parent::__construct();
        $this->transformer = new TransformerManager;
        $this->guard = "api";
        $this->response = array(
            "msg" => "Bad Request.",
            "status" => FALSE,
            'status_code' => "BAD_REQUEST"
        );
        $this->response_code = 400;
    }

    public function index(PageRequest $request)
    {
        $cms = CMS::all();

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "CMS_LIST";
        $this->response['msg'] = "CMS list.";
        $this->response['data'] = $this->transformer->transform($cms, new CMSTransformer, 'collection');
        $this->response_code = 200;

        return response()->json($this->api_response($this->response), $this->response_code);
    }
}

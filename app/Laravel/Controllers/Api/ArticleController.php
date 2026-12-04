<?php

namespace App\Laravel\Controllers\Api;

/*
 * Request Validator
 */

use App\Laravel\Models\Article;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;

use App\Laravel\Transformers\{ArticleTransformer, TransformerManager};

/* App Classes
 */

class ArticleController extends Controller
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
        $cms = Article::all();

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "ARTICLE_LIST";
        $this->response['msg'] = "Article list.";
        $this->response['data'] = $this->transformer->transform($cms, new ArticleTransformer, 'collection');
        $this->response_code = 200;

        return response()->json($this->api_response($this->response), $this->response_code);
    }
}

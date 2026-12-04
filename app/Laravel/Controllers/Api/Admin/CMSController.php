<?php

namespace App\Laravel\Controllers\Api\Admin;

/*
 * Request Validator
 */

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\CMS;
use App\Laravel\Requests\Api\CMSRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;

use App\Laravel\Transformers\{CMSTransformer, TransformerManager};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
        $cms = CMS::orderBy('updated_at', "DESC")
            ->paginate($per_page);

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "CMS_LIST";
        $this->response['msg'] = "CMS list.";
        $this->response = array_merge($this->response, $this->response_pagination($cms));
        $this->response['data'] = $this->transformer->transform($cms, new CMSTransformer, 'collection');
        $this->response_code = 200;

        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function deleted(PageRequest $request)
    {
        $per_page = $request->input('per_page', 10);
        $cms = CMS::onlyTrashed()->paginate($per_page);

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "CMS_TRASHED_LIST";
        $this->response['msg'] = "CMS Trashed list.";
        $this->response = array_merge($this->response, $this->response_pagination($cms));
        $this->response['data'] = $this->transformer->transform($cms, new CMSTransformer, 'collection');
        $this->response_code = 200;

        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function show(PageRequest $request, $id = null)
    {
        $cms = CMS::find($id);

        if (!$cms) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "CMS_NOT_FOUND";
            $this->response['msg'] = "CMS not found.";
            $this->response_code = 404;

            goto callback;
        }

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "CMS_DETAIL";
        $this->response['msg'] = "CMS detail.";
        $this->response['data'] = $this->transformer->transform($cms, new CMSTransformer, 'item');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function store(CMSRequest $request)
    {
        DB::beginTransaction();

        try {
            $cms = new CMS;
            $cms->section = $request->input('section');
            $cms->content = $request->input('content');
            $cms->page = $request->input('page');

            $cms->save();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "CMS_CREATED";
            $this->response['msg'] = "CMS was successfully created.";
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

    public function update(CMSRequest $request, $id = null)
    {
        $cms = CMS::find($id);

        if (!$cms) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "CMS_NOT_FOUND";
            $this->response['msg'] = "CMS not found.";
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {
            if ($request->filled('section')) {
                $cms->section = $request->input('section');
            }
            if ($request->filled('content')) {
                $cms->content = $request->input('content');
            }
            if ($request->filled('page')) {
                $cms->page = $request->input('page');
            }

            $cms->save();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "CMS_UPDATED";
            $this->response['msg'] = "CMS was successfully updated.";
            $this->response['data'] = $this->transformer->transform($cms, new CMSTransformer, 'item');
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
        $cms = CMS::find($id);

        if (!$cms) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "CMS_NOT_FOUND";
            $this->response['msg'] = "CMS not found.";
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {
            $cms->delete();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "CMS_DELETED";
            $this->response['msg'] = "CMS was successfully deleted.";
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
        $cms = CMS::onlyTrashed()->find($id);

        if (!$cms) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "CMS_NOT_FOUND";
            $this->response['msg'] = "CMS not found.";
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {
            $cms->restore();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "CMS_RESTORED";
            $this->response['msg'] = "CMS was successfully restored.";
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

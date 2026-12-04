<?php

namespace App\Laravel\Controllers\Api\User;

/*
 * Request Validator
 */

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\Article;
use App\Laravel\Requests\Api\ArticleCreateRequest;
use App\Laravel\Requests\Api\ArticleUpdateRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;

use App\Laravel\Transformers\{ArticleTransformer, TransformerManager};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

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
        $per_page = $request->input('per_page', 10);
        $user = auth($this->guard)->user();

        $articles = Article::where('user_id', $user->id)
            ->orderBy('updated_at', "DESC")
            ->paginate($per_page);

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "ARTICLE_LIST";
        $this->response['msg'] = "Article list.";
        $this->response = array_merge($this->response, $this->response_pagination($articles));
        $this->response['data'] = $this->transformer->transform($articles, new ArticleTransformer, 'collection');
        $this->response_code = 200;

        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function deleted(PageRequest $request)
    {
        $per_page = $request->input('per_page', 10);
        $user = auth($this->guard)->user();

        $articles = Article::onlyTrashed()
            ->where('user_id', $user->id)
            ->orderBy('updated_at', "DESC")
            ->paginate($per_page);

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "ARTICLE_TRASHED_LIST";
        $this->response['msg'] = "Article Trashed list.";
        $this->response = array_merge($this->response, $this->response_pagination($articles));
        $this->response['data'] = $this->transformer->transform($articles, new ArticleTransformer, 'collection');
        $this->response_code = 200;

        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function show(PageRequest $request, $id = null)
    {
        $user = auth($this->guard)->user();
        $article = Article::where('user_id', $user->id)->find($id);

        if (!$article) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "ARTICLE_NOT_FOUND";
            $this->response['msg'] = "Article not found.";
            $this->response_code = 404;

            goto callback;
        }

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "ARTICLE_DETAIL";
        $this->response['msg'] = "Article detail.";
        $this->response['data'] = $this->transformer->transform($article, new ArticleTransformer, 'item');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function store(ArticleCreateRequest $request)
    {
        $user = auth($this->guard)->user();

        DB::beginTransaction();

        try {
            $article = new Article();
            $article->user_id = $user->id;
            $article->name = $request->input('name');
            $article->description = $request->input('description');
            $article->content = $request->input('content');
            $article->category = $request->input('category');
            $article->read_time = $request->input('read_time');
            $article->is_active = false;

            if ($request->hasFile('cover_image')) {
                $article->cover_image =  $request->file('cover_image')->store('articles/covers', 'public');
            }

            $article->save();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "ARTICLE_CREATED";
            $this->response['msg'] = "Article was successfully created.";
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

    public function update(ArticleUpdateRequest $request, $id = null)
    {
        $user = auth($this->guard)->user();
        $article = Article::where('user_id', $user->id)->find($id);

        if (!$article) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "ARTICLE_NOT_FOUND";
            $this->response['msg'] = "Article not found.";
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {
            if ($request->filled('name')) {
                $article->name = $request->input('name');
            }
            if ($request->filled('description')) {
                $article->description = $request->input('description');
            }
            if ($request->filled('content')) {
                $article->content = $request->input('content');
            }
            if ($request->filled('category')) {
                $article->category = $request->input('category');
            }
            if ($request->filled('read_time')) {
                $article->read_time = $request->input('read_time');
            }

            if ($request->hasFile('cover_image')) {
                if ($article->cover_image) {
                    Storage::disk('public')->delete($article->cover_image);
                }

                $article->cover_image =  $request->file('cover_image')->store('articles/covers', 'public');
            }

            $article->save();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "ARTICLE_UPDATED";
            $this->response['msg'] = "Article was successfully updated.";
            $this->response['data'] = $this->transformer->transform($article, new ArticleTransformer, 'item');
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
        $user = auth($this->guard)->user();
        $article = Article::where('user_id', $user->id)->find($id);

        if (!$article) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "ARTICLE_NOT_FOUND";
            $this->response['msg'] = "Article not found.";
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {
            $article->delete();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "ARTICLE_DELETED";
            $this->response['msg'] = "Article was successfully deleted.";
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
        $user = auth($this->guard)->user();
        $article = Article::onlyTrashed()
            ->where('user_id', $user->id)
            ->find($id);

        if (!$article) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "ARTICLE_NOT_FOUND";
            $this->response['msg'] = "Article not found.";
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();

        try {
            $article->restore();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "ARTICLE_RESTORED";
            $this->response['msg'] = "Article was successfully restored.";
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

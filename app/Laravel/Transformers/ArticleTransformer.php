<?php

namespace App\Laravel\Transformers;

use App\Laravel\Models\Article;
use League\Fractal\TransformerAbstract;

use App\Laravel\Traits\ResponseGenerator;

class ArticleTransformer extends TransformerAbstract
{
    use ResponseGenerator;

    public function transform(Article $article)
    {
        return [
            'id' => $article->id ?: 0,
            'user_id' => $article->user_id ?: 0,
            'name' => $article->name ?: "",
            'category' => $article->category ?: "",
            'description' => $article->description ?: "",
            'content' => $article->content ?: "",
            'cover_image' => $article->cover_image ?: "",
            'is_active' => $article->is_active ?: 0,
            'is_featured' => $article->is_featured ?: 0,
            'read_time' => $article->read_time ?: 0,
            'views' => $article->views ?: 0,
            'date_created' => $this->date_response($article->created_at),
            'date_modified' => $this->date_response($article->updated_at),
            'image' => $this->image_response($article->directory, $article->filename)
        ];
    }
}

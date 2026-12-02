<div class="col-md-4 card border-0 article-card">
    <div class="d-flex overflow-hidden shadow justify-content-center align-items-center image-container">
        <img src="{{ $article->cover_image ? asset('storage/' . $article->cover_image) : asset('assets/images/article_placeholder.png') }}"
            class="img-fluid hover-zoom" alt="{{ $article->name }}">
    </div>
    <div class="d-flex flex-column px-0 card-body">
        <p class="mb-2 text-primary small">
            {{ strtoupper($article->category) }}</p>
        <h3 class="card-title fw-bold font-title text-truncate">{{ $article->name }}</h3>
        <p class="card-text text-muted overflow-hidden article-excerpt">
            {{ $article->description }}
        </p>
        <div class="d-flex flex-wrap gap-2 mb-3 align-items-center">
            <div class="d-flex gap-2 align-items-center">
                <img src="{{ $article->user && $article->user->avatar_path ? asset('storage/' . $article->user->avatar_path) : asset('assets/images/default_avatar.jpg') }}"
                    alt="{{ trim($article->user?->first_name . ' ' . $article->user?->last_name) }}" width="400"
                    height="400" class="border rounded-circle avatar">
                <span
                    class="fw-medium">{{ trim($article->user?->first_name . ' ' . $article->user?->last_name) }}</span>
            </div>
            <div>
                <span class="text-muted small">{{ $article->created_at->format('F j, Y') }}</span>
                @if ($article->read_time)
                    <span>-</span>
                    <span class="text-muted small"><i class="bi bi-clock"></i>
                        {{ $article->read_time . ' min read' }}</span>
                @endif
            </div>
        </div>
        <a href="{{ route('web.article', $article) }}" class="btn btn-link me-auto">Read more</a>
    </div>
</div>

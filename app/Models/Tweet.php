<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Tweet extends Model
{
    use HasFactory;

    public const LOG_TYPES = [
        'build' => 'Build Log',
        'bug' => 'Bug Hunt',
        'learning' => 'Learning Note',
        'atcoder' => 'AtCoder Log',
        'release' => 'Release',
        'solved' => 'Solved',
    ];

    public const VISIBILITIES = [
        'public' => 'Public',
        'private' => 'Private',
    ];

    public const RESULT_STATUSES = [
        'not_tried' => 'Not tried',
        'tried' => 'Tried',
        'accepted' => 'Accepted',
    ];

    public const REVIEW_STATUSES = [
        'unreviewed' => 'Unreviewed',
        'needs_review' => 'Needs review',
        'reviewed' => 'Reviewed',
    ];

    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'worked_on' => 'date',
        'next_review_on' => 'date',
    ];

    public static function getAllOrderByUpdated_at()
    {
        return self::orderBy('updated_at', 'desc')->get();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function users()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class)->withTimestamps();
    }

    public function scopeVisibleTo(Builder $query, ?User $user): Builder
    {
        return $query->where(function (Builder $query) use ($user) {
            $query->where('visibility', 'public');

            if ($user) {
                $query->orWhere('user_id', $user->id);
            }
        });
    }

    public function scopeSearch(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['keyword'] ?? null, function (Builder $query, string $keyword) {
                $query->where(function (Builder $query) use ($keyword) {
                    $query->where('title', 'like', "%{$keyword}%")
                        ->orWhere('body', 'like', "%{$keyword}%")
                        ->orWhere('project_name', 'like', "%{$keyword}%")
                        ->orWhere('problem_title', 'like', "%{$keyword}%");
                });
            })
            ->when($filters['log_type'] ?? null, fn (Builder $query, string $type) => $query->where('log_type', $type))
            ->when($filters['project_name'] ?? null, fn (Builder $query, string $project) => $query->where('project_name', 'like', "%{$project}%"))
            ->when($filters['result_status'] ?? null, fn (Builder $query, string $status) => $query->where('result_status', $status))
            ->when($filters['review_status'] ?? null, fn (Builder $query, string $status) => $query->where('review_status', $status))
            ->when($filters['tag'] ?? null, function (Builder $query, string $tag) {
                $query->whereHas('tags', fn (Builder $query) => $query->where('slug', $tag)->orWhere('name', $tag));
            });
    }

    public function getDisplayTitleAttribute(): string
    {
        return $this->title ?: $this->tweet;
    }

    public function getDisplayBodyAttribute(): string
    {
        return $this->body ?: (string) $this->description;
    }

    public function getLogTypeLabelAttribute(): string
    {
        return self::LOG_TYPES[$this->log_type] ?? 'Build Log';
    }

    public function getResultStatusLabelAttribute(): ?string
    {
        return $this->result_status ? (self::RESULT_STATUSES[$this->result_status] ?? $this->result_status) : null;
    }

    public function getReviewStatusLabelAttribute(): ?string
    {
        return $this->review_status ? (self::REVIEW_STATUSES[$this->review_status] ?? $this->review_status) : null;
    }
}

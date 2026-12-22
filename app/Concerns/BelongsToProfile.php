<?php

namespace App\Concerns;

use App\Models\User;
use App\Support\Profile;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToProfile
{
    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function profile(): Profile
    {
        return $this->user ? Profile::of($this->user) : Profile::household();
    }

    /**
     * @param  Builder<static>  $query
     */
    #[Scope]
    protected function forProfile(Builder $query, Profile $profile): void
    {
        $query->where($this->qualifyColumn('user_id'), $profile->user?->id);
    }
}

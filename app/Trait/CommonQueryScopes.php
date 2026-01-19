<?php

namespace App\Trait;

use Illuminate\Database\Eloquent\Builder;

trait CommonQueryScopes
{
    /**
     * Scope: Search by title
     * Usage: Model::searchByTitle($value)
     */
    public function scopeSearchByTitle(Builder $query, ?string $title)
    {
        // 🔹 If no title is passed, do nothing
        if (!$title) {
            return $query;
        }

        return $query->where('title', 'LIKE', '%' . $title . '%');
    }

    /**
     * Scope: Filter by date
     * Usage: Model::filterByDate($date)
     */
    public function scopeFilterByDate(Builder $query, ?string $date)
    {
        // 🔹 If no date is passed, do nothing
        if (!$date) {
            return $query;
        }

        return $query->whereDate('event_date', $date);
    }
}

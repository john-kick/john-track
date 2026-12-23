<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['summary', 'description', 'status', 'gh-pr', 'position'])]
class Ticket extends Model
{
    public function reference(): string
    {
        return "jt-{$this->id}";
    }

    /**
     * @param  Builder<Ticket>  $query
     * @return Builder<Ticket>
     */
    public function scopeInBoardOrder(Builder $query): Builder
    {
        return $query->orderBy('position')->orderBy('id');
    }
}

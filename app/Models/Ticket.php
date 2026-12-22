<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['ticket-id', 'summary', 'status', 'position'])]
class Ticket extends Model {

    public function scopeInBoardOrder(Builder $query): Builder
    {
        return $query->orderBy('position')->orderBy('id');
    }
}
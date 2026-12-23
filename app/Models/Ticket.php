<?php

namespace App\Models;

use Database\Factories\TicketFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['summary', 'description', 'status', 'gh_pr', 'position'])]
class Ticket extends Model
{
    /** @use HasFactory<TicketFactory> */
    use HasFactory;

    public const string STATE_TODO = 'todo';

    public const string STATE_IN_PROGRESS = 'in-progress';

    public const string STATE_DONE = 'done';

    /** @var string[] */
    public const array STATES = [
        self::STATE_TODO,
        self::STATE_IN_PROGRESS,
        self::STATE_DONE,
    ];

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

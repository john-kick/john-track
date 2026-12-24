<?php

namespace Tests\Feature;

use App\Models\Ticket;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class TicketsTest extends TestCase
{
    use RefreshDatabase;

    private const array DEFAULT_TICKET_DATA = [
        'summary' => 'Test Ticket',
        'description' => 'This is a test ticket',
        'status' => 'todo',
        'position' => 0,
    ];

    public function test_create_valid_ticket(): void
    {
        $ticket = Ticket::create(self::DEFAULT_TICKET_DATA)->refresh();
        $this->assertInstanceOf(Ticket::class, $ticket);
        $this->assertSame('jt-1', $ticket->reference());
    }

    public function test_ticket_defaults(): void
    {
        $ticket = Ticket::create(['summary' => 'Test ticket'])->refresh();
        $this->assertInstanceOf(Ticket::class, $ticket);

        $this->assertSame('Test ticket', $ticket->summary);
        $this->assertSame(null, $ticket->description);
        $this->assertSame(Ticket::STATE_TODO, $ticket->status);
        $this->assertSame(null, $ticket->gh_pr);
        $this->assertSame(0, $ticket->position);
    }

    #[DataProvider('data_provider_invalid_tickets')]
    public function test_create_invalid_ticket(array $ticketData, string $expectedExeceptionMessage): void
    {
        $this->expectException(QueryException::class);
        $this->expectExceptionMessageIsOrContains($expectedExeceptionMessage);
        Ticket::create($ticketData);
    }

    public function test_tickets_are_given_in_correct_order_to_the_board(): void
    {
        $created = Ticket::factory()
            ->count(3)
            ->sequence(
                ['position' => 10],
                ['position' => 0],
                ['position' => 0],
            )
            ->create(['status' => Ticket::STATE_TODO]);

        $ids = Ticket::inBoardOrder()->pluck('id')->all();

        // Sorted first by position, then by ID
        $this->assertSame(
            [$created[1]->id, $created[2]->id, $created[0]->id],
            $ids,
        );
    }

    public function test_column_order(): void
    {
        $this->assertArraysAreEqual(
            ['todo', 'in-progress', 'done'],
            array_column(config('board.columns'), 'status')
        );
    }

    public static function data_provider_invalid_tickets(): iterable
    {
        yield 'No summary' => [
            'ticketData' => [
                'description' => 'This is a test ticket',
                'status' => 'todo',
                'position' => 0,
            ],
            'expectedExeceptionMessage' => 'NOT NULL constraint failed: tickets.summary',
        ];

        yield 'Empty summary' => [
            'ticketData' => [
                'summary' => '',
                'description' => 'This is a test ticket',
                'status' => 'todo',
                'position' => 0,
            ],
            'expectedExeceptionMessage' => 'CHECK constraint failed: tickets_summary_nonempty',
        ];

        yield 'Whitespace-only summary' => [
            'ticketData' => [
                'summary' => "\t\n",
                'description' => 'This is a test ticket',
                'status' => 'todo',
                'position' => 0,
            ],
            'expectedExeceptionMessage' => 'CHECK constraint failed: tickets_summary_nonempty',
        ];

        foreach ([
            'Non-breaking space' => "\u{00A0}",
            'Em space' => "\u{2003}",
        ] as $name => $space) {
            yield "$name only in summary" => [
                'ticketData' => ['summary' => $space],
                'expectedExeceptionMessage' => 'CHECK constraint failed: tickets_summary_nonempty',
            ];
        }

        foreach ([
            'Line feed' => "\n",
            'Carriage return' => "\r",
            'CRLF' => "\r\n",
            'Unicode line separator' => "\u{2028}",
        ] as $name => $lineBreak) {
            yield "$name in summary" => [
                'ticketData' => ['summary' => "First line{$lineBreak}Second line"],
                'expectedExeceptionMessage' => 'CHECK constraint failed: tickets_summary_single_line',
            ];
        }

        yield 'Invalid status' => [
            'ticketData' => [
                'summary' => 'Test ticket',
                'description' => 'This is a test ticket',
                'status' => 'invalid-status',
                'position' => 0,
            ],
            'expectedExeceptionMessage' => 'CHECK constraint failed: status',
        ];

        yield 'Invalid position (decimal)' => [
            'ticketData' => [
                'summary' => 'Test ticket',
                'description' => 'This is a test ticket',
                'status' => 'todo',
                'position' => 1.5,
            ],
            'expectedExeceptionMessage' => 'CHECK constraint failed: typeof(position) = \'integer\'',
        ];

        yield 'Invalid position (string)' => [
            'ticketData' => [
                'summary' => 'Test ticket',
                'description' => 'This is a test ticket',
                'status' => 'todo',
                'position' => 'zero',
            ],
            'expectedExeceptionMessage' => 'CHECK constraint failed: typeof(position) = \'integer\'',
        ];
    }
}

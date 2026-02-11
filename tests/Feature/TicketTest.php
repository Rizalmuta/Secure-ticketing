<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Tests\TestCase;

class TicketTest extends TestCase
{
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    /**
     * Test creating a new ticket
     */
    public function test_create_ticket(): void
    {
        $ticketData = [
            'title' => 'Test Ticket',
            'description' => 'This is a test ticket description that needs to be at least 10 characters long',
            'priority' => 'high',
            'status' => 'open',
        ];

        $response = $this->actingAs($this->user)->post(route('tickets.store'), $ticketData);

        $response->assertRedirect(route('tickets.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('tickets', [
            'title' => 'Test Ticket',
            'user_id' => $this->user->id,
            'priority' => 'high',
        ]);
    }

    /**
     * Test viewing detail ticket
     */
    public function test_view_ticket_detail(): void
    {
        $ticket = Ticket::factory()->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->get(route('tickets.show', $ticket));

        $response->assertStatus(200);
        $response->assertSee($ticket->title);
        $response->assertSee($ticket->description);
    }

    /**
     * Test updating a ticket
     */
    public function test_update_ticket(): void
    {
        $ticket = Ticket::factory()->create(['user_id' => $this->user->id]);

        $updatedData = [
            'title' => 'Updated Title',
            'description' => 'This is an updated description that is longer than 10 characters',
            'priority' => 'low',
            'status' => 'in_progress',
        ];

        $response = $this->actingAs($this->user)->put(
            route('tickets.update', $ticket),
            $updatedData
        );

        $response->assertRedirect(route('tickets.show', $ticket));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'title' => 'Updated Title',
            'priority' => 'low',
            'status' => 'in_progress',
        ]);
    }

    /**
     * Test deleting a ticket
     */
    public function test_delete_ticket(): void
    {
        $ticket = Ticket::factory()->create(['user_id' => $this->user->id]);
        $ticketId = $ticket->id;

        $response = $this->actingAs($this->user)->delete(route('tickets.destroy', $ticket));

        $response->assertRedirect(route('tickets.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('tickets', ['id' => $ticketId]);
    }

    /**
     * Test store validation - missing title
     */
    public function test_store_validation_missing_title(): void
    {
        $ticketData = [
            'description' => 'This is a test ticket description',
            'priority' => 'high',
        ];

        $response = $this->actingAs($this->user)->post(route('tickets.store'), $ticketData);

        $response->assertSessionHasErrors('title');
    }

    /**
     * Test store validation - short description
     */
    public function test_store_validation_short_description(): void
    {
        $ticketData = [
            'title' => 'Test',
            'description' => 'Short',
            'priority' => 'high',
        ];

        $response = $this->actingAs($this->user)->post(route('tickets.store'), $ticketData);

        $response->assertSessionHasErrors('description');
    }

    /**
     * Test store validation - invalid priority
     */
    public function test_store_validation_invalid_priority(): void
    {
        $ticketData = [
            'title' => 'Test Ticket',
            'description' => 'This is a test ticket description that is long enough',
            'priority' => 'invalid_priority',
        ];

        $response = $this->actingAs($this->user)->post(route('tickets.store'), $ticketData);

        $response->assertSessionHasErrors('priority');
    }
}

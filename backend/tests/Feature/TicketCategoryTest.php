<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

class TicketCategoryTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create a test user
        $this->user = User::factory()->create();
    }

    /**
     * Test index method - list all ticket categories
     */
    public function test_can_list_ticket_categories(): void
    {
        // Create some test categories
        $categories = TicketCategory::factory()->count(3)->create([
            'created_by' => $this->user->id
        ]);

        $response = $this->getJson('/api/ticket-categories');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        '*' => [
                            'id',
                            'name',
                            'created_by',
                            'created_at',
                            'updated_at',
                            'creator' => [
                                'id',
                                'name',
                                'email'
                            ]
                        ]
                    ]
                ]);

        $this->assertCount(3, $response->json('data'));
    }

    /**
     * Test index method with filters
     */
    public function test_can_filter_ticket_categories_by_name(): void
    {
        // Create categories with different names
        $category1 = TicketCategory::factory()->create([
            'name' => 'Technical Support',
            'created_by' => $this->user->id
        ]);
        
        $category2 = TicketCategory::factory()->create([
            'name' => 'Billing Issue',
            'created_by' => $this->user->id
        ]);

        $response = $this->getJson('/api/ticket-categories?name=Technical');

        $response->assertStatus(200);
        $data = $response->json('data');
        
        $this->assertCount(1, $data);
        $this->assertEquals('Technical Support', $data[0]['name']);
    }

    /**
     * Test index method with created_by filter
     */
    public function test_can_filter_ticket_categories_by_creator(): void
    {
        $user2 = User::factory()->create();
        
        // Create categories by different users
        $category1 = TicketCategory::factory()->create([
            'created_by' => $this->user->id
        ]);
        
        $category2 = TicketCategory::factory()->create([
            'created_by' => $user2->id
        ]);

        $response = $this->getJson('/api/ticket-categories?created_by=' . $this->user->id);

        $response->assertStatus(200);
        $data = $response->json('data');
        
        $this->assertCount(1, $data);
        $this->assertEquals($this->user->id, $data[0]['created_by']);
    }

    /**
     * Test store method - create new ticket category
     */
    public function test_can_create_ticket_category(): void
    {
        $categoryData = [
            'name' => 'New Category'
        ];

        $response = $this->postJson('/api/ticket-categories', $categoryData);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'id',
                        'name',
                        'created_by',
                        'created_at',
                        'updated_at',
                        'creator'
                    ],
                    'message'
                ])
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'name' => 'New Category'
                    ],
                    'message' => 'Category created successfully'
                ]);

        $this->assertDatabaseHas('ticket_categories', [
            'name' => 'New Category'
        ]);
    }

    /**
     * Test store method validation - name is required
     */
    public function test_cannot_create_ticket_category_without_name(): void
    {
        $response = $this->postJson('/api/ticket-categories', []);

        $response->assertStatus(422)
                ->assertJsonStructure([
                    'error' => [
                        'type',
                        'status',
                        'message',
                        'timestamp',
                        'validation_errors' => [
                            '*' => [
                                'field',
                                'message'
                            ]
                        ]
                    ]
                ])
                ->assertJson([
                    'error' => [
                        'type' => 'ValidationException',
                        'status' => 422,
                        'validation_errors' => [
                            [
                                'field' => 'name',
                                'message' => 'The category name is required.'
                            ]
                        ]
                    ]
                ]);
    }

    /**
     * Test store method validation - name must be unique
     */
    public function test_cannot_create_ticket_category_with_duplicate_name(): void
    {
        // Create existing category
        TicketCategory::factory()->create([
            'name' => 'Existing Category',
            'created_by' => $this->user->id
        ]);

        $response = $this->postJson('/api/ticket-categories', [
            'name' => 'Existing Category'
        ]);

        $response->assertStatus(422)
                ->assertJsonStructure([
                    'error' => [
                        'type',
                        'status',
                        'message',
                        'timestamp',
                        'validation_errors' => [
                            '*' => [
                                'field',
                                'message'
                            ]
                        ]
                    ]
                ])
                ->assertJson([
                    'error' => [
                        'type' => 'ValidationException',
                        'status' => 422
                    ]
                ]);
    }

    /**
     * Test show method - display specific ticket category
     */
    public function test_can_show_ticket_category(): void
    {
        $category = TicketCategory::factory()->create([
            'created_by' => $this->user->id
        ]);

        $response = $this->getJson('/api/ticket-categories/' . $category->id);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'id',
                        'name',
                        'created_by',
                        'created_at',
                        'updated_at',
                        'creator',
                        'tickets'
                    ]
                ])
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'id' => $category->id,
                        'name' => $category->name,
                        'created_by' => $this->user->id
                    ]
                ]);
    }

    /**
     * Test show method with tickets relationship
     */
    public function test_show_ticket_category_includes_tickets(): void
    {
        $category = TicketCategory::factory()->create([
            'created_by' => $this->user->id
        ]);

        // Create some tickets for this category
        $tickets = \App\Models\Ticket::factory()->count(3)->create([
            'category_id' => $category->id,
            'created_by' => $this->user->id
        ]);

        $response = $this->getJson('/api/ticket-categories/' . $category->id);

        $response->assertStatus(200);
        $data = $response->json('data');
        
        $this->assertArrayHasKey('tickets', $data);
        $this->assertCount(3, $data['tickets']);
    }

    /**
     * Test show method - category not found
     */
    public function test_returns_404_for_nonexistent_category(): void
    {
        $response = $this->getJson('/api/ticket-categories/999');

        $response->assertStatus(404);
    }

    /**
     * Test update method - update existing ticket category
     */
    public function test_can_update_ticket_category(): void
    {
        $category = TicketCategory::factory()->create([
            'created_by' => $this->user->id
        ]);

        $updateData = [
            'name' => 'Updated Category Name'
        ];

        $response = $this->putJson('/api/ticket-categories/' . $category->id, $updateData);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'id',
                        'name',
                        'created_by',
                        'created_at',
                        'updated_at',
                        'creator'
                    ],
                    'message'
                ])
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'id' => $category->id,
                        'name' => 'Updated Category Name',
                        'created_by' => $this->user->id
                    ],
                    'message' => 'Category updated successfully'
                ]);

        $this->assertDatabaseHas('ticket_categories', [
            'id' => $category->id,
            'name' => 'Updated Category Name'
        ]);
    }

    /**
     * Test update method validation - name is required
     */
    public function test_cannot_update_ticket_category_without_name(): void
    {
        $category = TicketCategory::factory()->create([
            'created_by' => $this->user->id
        ]);

        $response = $this->putJson('/api/ticket-categories/' . $category->id, []);

        $response->assertStatus(422)
                ->assertJsonStructure([
                    'error' => [
                        'type',
                        'status',
                        'message',
                        'timestamp',
                        'validation_errors' => [
                            '*' => [
                                'field',
                                'message'
                            ]
                        ]
                    ]
                ])
                ->assertJson([
                    'error' => [
                        'type' => 'ValidationException',
                        'status' => 422
                    ]
                ]);
    }

    /**
     * Test update method validation - name must be unique (excluding current record)
     */
    public function test_cannot_update_ticket_category_with_duplicate_name(): void
    {
        $category1 = TicketCategory::factory()->create([
            'name' => 'Category One',
            'created_by' => $this->user->id
        ]);
        
        $category2 = TicketCategory::factory()->create([
            'name' => 'Category Two',
            'created_by' => $this->user->id
        ]);

        $response = $this->putJson('/api/ticket-categories/' . $category2->id, [
            'name' => 'Category One'
        ]);

        $response->assertStatus(422)
                ->assertJsonStructure([
                    'error' => [
                        'type',
                        'status',
                        'message',
                        'timestamp',
                        'validation_errors' => [
                            '*' => [
                                'field',
                                'message'
                            ]
                        ]
                    ]
                ])
                ->assertJson([
                    'error' => [
                        'type' => 'ValidationException',
                        'status' => 422
                    ]
                ]);
    }

    /**
     * Test destroy method - delete ticket category
     */
    public function test_can_delete_ticket_category(): void
    {
        $category = TicketCategory::factory()->create([
            'created_by' => $this->user->id
        ]);

        $response = $this->deleteJson('/api/ticket-categories/' . $category->id);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data',
                    'message'
                ])
                ->assertJson([
                    'success' => true,
                    'data' => null,
                    'message' => 'Category deleted successfully'
                ]);

        $this->assertDatabaseMissing('ticket_categories', [
            'id' => $category->id
        ]);
    }

    /**
     * Test destroy method - category not found
     */
    public function test_returns_404_when_deleting_nonexistent_category(): void
    {
        $response = $this->deleteJson('/api/ticket-categories/999');

        $response->assertStatus(404);
    }

    /**
     * Test pagination
     */
    public function test_can_paginate_ticket_categories(): void
    {
        // Create more categories than the default pagination limit
        TicketCategory::factory()->count(25)->create([
            'created_by' => $this->user->id
        ]);

        $response = $this->getJson('/api/ticket-categories?page=2');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        '*' => [
                            'id',
                            'name',
                            'created_by',
                            'created_at',
                            'updated_at',
                            'creator'
                        ]
                    ]
                ]);

        $data = $response->json('data');
        $this->assertGreaterThan(0, count($data));
    }
} 
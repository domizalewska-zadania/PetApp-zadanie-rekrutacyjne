<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PetControllerTest extends TestCase
{
    public function test_store_creates_pet_and_returns_201(): void
    {
        Http::fake([
            '*/pet' => Http::response([
                'id' => 123,
                'name' => 'Burek',
                'photoUrls' => ['https://example.com/burek.jpg'],
                'status' => 'available',
            ], 200),
        ]);

        $response = $this->postJson('/api/pets', $this->payload());

        $response->assertStatus(201)
            ->assertJsonFragment([
                'id' => 123,
                'name' => 'Burek',
            ]);

        Http::assertSent(function ($request) {
            return $request->method() === 'POST'
                && str_ends_with($request->url(), '/pet')
                && $request['name'] === 'Burek';
        });
    }

    public function test_store_fails_validation_without_required_fields(): void
    {
        Http::fake();

        $this->postJson('/api/pets', ['status' => 'available'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'photoUrls']);

        Http::assertNothingSent();
    }

    public function test_show_returns_single_pet(): void
    {
        Http::fake([
            '*/pet/123' => Http::response([
                'id' => 123,
                'name' => 'Burek',
                'status' => 'available',
            ], 200),
        ]);

        $this->getJson('/api/pets/123')
            ->assertOk()
            ->assertJsonFragment([
                'id' => 123,
                'name' => 'Burek',
            ]);

        Http::assertSent(fn ($request) => $request->method() === 'GET'
            && str_ends_with($request->url(), '/pet/123'));
    }

    public function test_update_modifies_existing_pet(): void
    {
        Http::fake([
            '*/pet' => Http::response([
                'id' => 123,
                'name' => 'Reksio',
                'status' => 'sold',
            ], 200),
        ]);

        $this->putJson('/api/pets/123', $this->payload([
            'name' => 'Reksio',
            'status' => 'sold',
        ]))
            ->assertOk()
            ->assertJsonFragment([
                'id' => 123,
                'name' => 'Reksio',
            ]);

        Http::assertSent(function ($request) {
            return $request->method() === 'PUT'
                && str_ends_with($request->url(), '/pet')
                && $request['id'] === 123
                && $request['name'] === 'Reksio';
        });
    }

    public function test_update_fails_validation_with_invalid_status(): void
    {
        Http::fake();

        $this->putJson('/api/pets/123', ['status' => 'flying'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['status']);

        Http::assertNothingSent();
    }

    public function test_destroy_deletes_pet_and_returns_204(): void
    {
        Http::fake([
            '*/pet/123' => Http::response(null, 200),
        ]);

        $this->deleteJson('/api/pets/123')->assertNoContent();

        Http::assertSent(fn ($request) => $request->method() === 'DELETE'
            && str_ends_with($request->url(), '/pet/123'));
    }

    public function test_show_propagates_404_from_upstream(): void
    {
        Http::fake([
            '*/pet/999' => Http::response(['message' => 'Pet not found'], 404),
        ]);

        $this->getJson('/api/pets/999')
            ->assertStatus(404)
            ->assertJsonFragment(['status' => 404]);
    }

    public function test_update_propagates_500_from_upstream(): void
    {
        Http::fake([
            '*/pet' => Http::response('boom', 500),
        ]);

        $this->putJson('/api/pets/123', $this->payload())
            ->assertStatus(500);
    }

    public function test_find_by_status_returns_pets(): void
    {
        Http::fake([
            '*/pet/findByStatus*' => Http::response([
                ['id' => 1, 'name' => 'Burek', 'status' => 'available'],
                ['id' => 2, 'name' => 'Reksio', 'status' => 'available'],
            ], 200),
        ]);

        $this->getJson('/api/pets/findByStatus/available')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Burek'])
            ->assertJsonFragment(['name' => 'Reksio']);

        Http::assertSent(function ($request) {
            return $request->method() === 'GET'
                && str_contains($request->url(), '/pet/findByStatus')
                && $request['status'] === 'available';
        });
    }

    public function test_find_by_status_rejects_invalid_status_without_calling_upstream(): void
    {
        Http::fake();

        $this->getJson('/api/pets/findByStatus/flying')
            ->assertNotFound();

        Http::assertNothingSent();
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Burek',
            'photoUrls' => ['https://example.com/burek.jpg'],
            'status' => 'available',
        ], $overrides);
    }
}

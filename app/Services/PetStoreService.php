<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PetStoreService implements PetStoreInterface
{
    public function store(array $payload): array
    {
        return Http::acceptJson()
            ->asJson()
            ->post($this->baseUrl() . '/pet', $payload)
            ->throw()
            ->json();
    }

    public function update(array $payload): array
    {
        return Http::acceptJson()
            ->asJson()
            ->put($this->baseUrl() . '/pet', $payload)
            ->throw()
            ->json();
    }

    public function delete(int $id): void
    {
        Http::acceptJson()
            ->delete($this->baseUrl() . '/pet/' . $id)
            ->throw();
    }

    public function findByStatus(string $status): array
    {
        return Http::acceptJson()
            ->get($this->baseUrl() . '/pet/findByStatus', ['status' => $status])
            ->throw()
            ->json();
    }

    public function find(int $id): array
    {
        return Http::acceptJson()
            ->get($this->baseUrl() . '/pet/' . $id)
            ->throw()
            ->json();
    }

    private function baseUrl(): string
    {
        return config('pet-app.base_url');
    }
}

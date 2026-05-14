<?php

namespace App\Services;

interface PetStoreInterface
{
    public function find(int $id): array;

    public function findByStatus(string $status): array;

    public function store(array $payload): array;

    public function update(array $payload): array;

    public function delete(int $id): void;
}

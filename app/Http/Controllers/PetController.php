<?php
namespace App\Http\Controllers;

use App\Http\Requests\PetRequest;
use App\Http\Requests\PetUpdateRequest;
use App\Services\PetStoreInterface;
use Illuminate\Http\JsonResponse;

class PetController extends Controller
{
    public function __construct(
        private PetStoreInterface $petStore,
    ) {}

    public function store(PetRequest $request): JsonResponse
    {
        return response()->json(
            $this->petStore->store($request->validated()),
            201
        );
    }

    public function show(int $id): JsonResponse
    {
        return response()->json($this->petStore->find($id));
    }

    public function update(PetUpdateRequest $request, int $id): JsonResponse
    {
        $payload = array_merge($request->validated(), ['id' => $id]);

        return response()->json($this->petStore->update($payload));
    }

    public function destroy(int $id): JsonResponse
    {
        $this->petStore->delete($id);

        return response()->json(null, 204);
    }

    public function findByStatus(string $status): JsonResponse
    {
        return response()->json($this->petStore->findByStatus($status));
    }
}

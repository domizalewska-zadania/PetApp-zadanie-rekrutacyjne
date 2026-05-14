<?php
namespace App\Exceptions;

use App\Http\Resources\ErrorHandlerResource;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PetAppException extends Exception
{
/**
* @param string $message
*/
public function __construct(string $message = "Błąd podczas łączenia API")
{
    parent::__construct($message,503);
}

    /**
     * @param Request $request
     * @return JsonResponse
     */

public function render(Request $request): JsonResponse
{
    return ErrorHandlerResource::make($this)->response()->setStatusCode(code: 503);
}
}

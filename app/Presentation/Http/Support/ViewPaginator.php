<?php

declare(strict_types=1);

namespace App\Presentation\Http\Support;

use App\Application\Shared\DTOs\PaginatedResult;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;

/** Mengubah PaginatedResult (bebas framework) menjadi paginator untuk <x-pagination>. */
final class ViewPaginator
{
    /** @param class-string<JsonResource> $resource */
    public static function make(PaginatedResult $result, string $resource, Request $request): LengthAwarePaginator
    {
        return new LengthAwarePaginator(
            array_map(fn (object $entity): array => (new $resource($entity))->resolve($request), $result->items),
            $result->total,
            $result->perPage,
            $result->currentPage,
            ['path' => $request->url(), 'query' => $request->query()],
        );
    }
}

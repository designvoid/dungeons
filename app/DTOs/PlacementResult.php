<?php

namespace App\DTOs;

class PlacementResult
{
    public function __construct(
        public readonly bool $valid,
        public readonly array $edges = [],
        public readonly ?string $reason = null,
    ) {}

    public static function invalid(string $reason): self
    {
        return new self(false, [], $reason);
    }

    public static function success(array $edges): self
    {
        return new self(true, $edges);
    }
}

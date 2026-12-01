<?php

namespace App\MCP\Core;

interface ToolRegistryInterface
{
    public function list(): array;

    public function resolve(string $name): ?object;
}

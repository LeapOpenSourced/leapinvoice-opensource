<?php

namespace App\MCP\Registry;

use App\MCP\Core\ToolRegistryInterface;
use App\MCP\Tools\CreateCustomerTool;
use App\MCP\Tools\CreateExpenseTool;
use App\MCP\Tools\CreateInvoiceTool;
use App\MCP\Tools\ListExpenseTool;
use App\MCP\Tools\ListInvoicesTool;

class ToolRegistry implements ToolRegistryInterface
{
    protected array $tools = [
        CreateInvoiceTool::class,
        ListInvoicesTool::class,
        ListExpenseTool::class,

        CreateCustomerTool::class,
        CreateExpenseTool::class,
    ];

    public function list(): array
    {
        return collect($this->tools)->map(function ($toolClass) {
            $tool = app($toolClass);

            return [
                'name' => $tool->name(),
                'description' => $tool->description(),
                'inputSchema' => $tool->schema(),
            ];
        })->values()->toArray();
    }

    public function resolve(string $name): ?object
    {
        foreach ($this->tools as $toolClass) {
            $tool = app($toolClass);

            if ($tool->name() === $name) {
                return $tool;
            }
        }

        return null;
    }
}

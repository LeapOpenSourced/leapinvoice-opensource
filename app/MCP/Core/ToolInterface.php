<?php

namespace App\MCP\Core;

interface ToolInterface
{
    //

    public function name();

    public function description();

    public function schema();

    public function execute(array $input, $context): array;
}

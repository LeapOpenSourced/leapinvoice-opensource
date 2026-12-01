<?php

namespace App\Http\Controllers;

use App\MCP\Context\UserContext;
use App\MCP\Core\ToolRegistryInterface;
use Illuminate\Http\Request;

class McpController extends Controller
{
    //
    public ToolRegistryInterface $tools;

    public function __construct(
        protected ToolRegistryInterface $toolRegistryInterface
    ) {
        $this->tools = $toolRegistryInterface;
    }

    public function tools($id)
    {
        return response()->json([
            'jsonrpc' => '2.0',
            'id' => $id,
            'result' => [
                'tools' => $this->tools->list(),
            ],
        ]);
    }

    public function handle(Request $request)
    {
        $payload = $request->json()->all();

        $method = data_get($payload, 'method');
        $id = data_get($payload, 'id');

        // auth check ONLY for tool execution
        if ($method === 'tools/call' && ! $request->user()) {
            return response()->json([
                'jsonrpc' => '2.0',
                'id' => $id,
                'error' => [
                    'code' => -32603,
                    'message' => 'Unauthenticated',
                ],
            ], 401);
        }

        return match ($method) {

            'initialize' => response()->json([
                'jsonrpc' => '2.0',
                'id' => $id,
                'result' => [
                    'protocolVersion' => '2024-11-05',
                    'serverInfo' => [
                        'name' => 'leap-mcp',
                        'version' => '1.0.0',
                    ],
                    'capabilities' => [
                        'tools' => new \stdClass,
                    ],
                ],
            ]),

            'tools/list' => $this->tools($id),

            'tools/call' => $this->call($request),

            default => response()->json([
                'jsonrpc' => '2.0',
                'id' => $id,
                'error' => [
                    'code' => -32601,
                    'message' => 'Unknown method',
                    'data' => $method,
                ],
            ], 200),
        };
    }

    public function call(Request $request)
    {
        $payload = $request->json()->all();

        $id = data_get($payload, 'id');

        $validated = validator($payload, [
            'params.name' => ['required', 'string'],
            'params.arguments' => ['nullable', 'array'],
        ])->validate();

        $tool = $this->tools->resolve($validated['params']['name']);

        if (! $tool) {
            return response()->json([
                'jsonrpc' => '2.0',
                'id' => $id,
                'error' => [
                    'code' => -32601,
                    'message' => 'Tool not found.',
                ],
            ], 404);
        }

        $context = UserContext::fromRequest($request);

        try {
            $result = $tool->execute(
                $validated['params']['arguments'] ?? [],
                $context
            );

            return response()->json([
                'jsonrpc' => '2.0',
                'id' => $id,
                'result' => $result,
            ]);

        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'jsonrpc' => '2.0',
                'id' => $id,
                'error' => [
                    'code' => -32603,
                    'message' => $e->getMessage(),
                ],
            ], 500);
        }
    }
}

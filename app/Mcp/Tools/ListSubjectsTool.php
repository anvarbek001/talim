<?php

namespace App\Mcp\Tools;

use App\Mcp\Tools\Concerns\ChecksAudience;
use App\Models\Grade;
use App\Models\Science;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description("Platformadagi fanlar va sinflar ro'yxati (id bilan). Bo'lim yoki test yaratishdan oldin kerakli science_id va grade_id ni shu yerdan oling.")]
#[IsReadOnly]
class ListSubjectsTool extends Tool
{
    use ChecksAudience;

    public function handle(Request $request): Response|ResponseFactory
    {
        if ($request->user()?->isUniversityUser()) {
            return Response::error("OTM hisoblari bu bo'limdan foydalana olmaydi.");
        }

        return Response::structured([
            'sciences' => Science::query()->orderBy('title')->get(['id', 'title'])->toArray(),
            'grades' => Grade::query()->orderBy('id')->get(['id', 'title'])->toArray(),
        ]);
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [];
    }
}

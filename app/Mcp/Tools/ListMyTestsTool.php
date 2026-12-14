<?php

namespace App\Mcp\Tools;

use App\Mcp\Tools\Concerns\ChecksAudience;
use App\Models\TopicTest;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description("O'qituvchining mavzu testlari ro'yxati. test_id berilsa — o'sha testning barcha savollari, variantlari va to'g'ri javoblari qaytadi.")]
#[IsReadOnly]
class ListMyTestsTool extends Tool
{
    use ChecksAudience;

    public function handle(Request $request): Response|ResponseFactory
    {
        $teacher = $this->teacherFrom($request);

        if (! $teacher) {
            return Response::error("Bu amal faqat o'qituvchilar uchun.");
        }

        $filters = $request->validate([
            'test_id' => ['nullable', 'integer'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        if (isset($filters['test_id'])) {
            $test = TopicTest::query()
                ->where('user_id', $teacher->id)
                ->with(['topic:id,title', 'questions.options'])
                ->find($filters['test_id']);

            if (! $test) {
                return Response::error('Bunday test topilmadi yoki u sizniki emas.');
            }

            return Response::structured([
                'test_id' => $test->id,
                'title' => $test->title,
                'topic' => $test->topic?->title,
                'duration_minutes' => $test->duration_minutes,
                'questions' => $test->questions->map(fn ($question) => [
                    'question' => $question->question,
                    'options' => $question->options->pluck('option_text')->values()->all(),
                    'correct_index' => $question->options->values()->search(fn ($option) => (bool) $option->is_correct),
                ])->values()->all(),
            ]);
        }

        $search = trim((string) ($filters['search'] ?? ''));

        $tests = TopicTest::query()
            ->where('user_id', $teacher->id)
            ->when($search !== '', fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->with(['science:id,title', 'grade:id,title', 'topic:id,title'])
            ->withCount('questions')
            ->latest()
            ->limit(100)
            ->get();

        return Response::structured([
            'tests' => $tests->map(fn (TopicTest $test) => [
                'test_id' => $test->id,
                'title' => $test->title,
                'science' => $test->science?->title,
                'grade' => $test->grade?->title,
                'topic' => $test->topic?->title,
                'questions_count' => $test->questions_count,
                'duration_minutes' => $test->duration_minutes,
            ])->values()->all(),
        ]);
    }

    public function shouldRegister(Request $request): bool
    {
        return $this->isTeacher($request->user());
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'test_id' => $schema->integer()->description("Bitta testning to'liq savollarini olish uchun (ixtiyoriy)."),
            'search' => $schema->string()->description('Test nomidan qidirish (ixtiyoriy).'),
        ];
    }
}

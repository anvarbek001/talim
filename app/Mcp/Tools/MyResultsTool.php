<?php

namespace App\Mcp\Tools;

use App\Mcp\Tools\Concerns\ChecksAudience;
use App\Mcp\Tools\Concerns\DescribesAttempts;
use App\Models\TestAttempt;
use App\Services\StudentStatisticsService;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description("O'quvchining o'z test natijalari: umumiy statistika va oxirgi urinishlar. attempt_id berilsa — o'sha urinishdagi xato javoblar (savol, tanlangan va to'g'ri variant), ularni tushuntirib berish uchun.")]
#[IsReadOnly]
class MyResultsTool extends Tool
{
    use ChecksAudience;
    use DescribesAttempts;

    public function __construct(protected StudentStatisticsService $statistics) {}

    public function handle(Request $request): Response|ResponseFactory
    {
        $student = $this->studentFrom($request);

        if (! $student) {
            return Response::error("Bu amal faqat o'quvchilar uchun.");
        }

        $filters = $request->validate(['attempt_id' => ['nullable', 'integer']]);

        if (isset($filters['attempt_id'])) {
            $attempt = TestAttempt::query()
                ->where('user_id', $student->id)
                ->where('status', 'submitted')
                ->with('testable')
                ->find($filters['attempt_id']);

            if (! $attempt) {
                return Response::error('Bunday urinish topilmadi.');
            }

            return Response::structured($this->attemptSummary($attempt) + ['mistakes' => $this->mistakes($attempt)]);
        }

        $stats = $this->statistics->forUser($student->id);

        return Response::structured([
            'attempts_submitted' => $stats['attempts_submitted'],
            'attempts_in_progress' => $stats['attempts_in_progress'],
            'average_percent' => $stats['average_percent'],
            'by_type' => $stats['by_type']->all(),
            'recent_attempts' => $stats['recent_attempts']->map(fn (TestAttempt $attempt) => $this->attemptSummary($attempt))->values()->all(),
        ]);
    }

    public function shouldRegister(Request $request): bool
    {
        return $this->isStudent($request->user());
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'attempt_id' => $schema->integer()->description('Bitta urinishning xato javoblari uchun (ixtiyoriy).'),
        ];
    }
}

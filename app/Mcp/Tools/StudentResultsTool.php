<?php

namespace App\Mcp\Tools;

use App\Mcp\Tools\Concerns\ChecksAudience;
use App\Mcp\Tools\Concerns\DescribesAttempts;
use App\Models\TestAttempt;
use App\Services\TeacherStudentService;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description("O'qituvchining testlarini ishlagan o'quvchilar natijalari: har bir o'quvchi bo'yicha o'rtacha foiz va urinishlar soni. student_id berilsa — o'sha o'quvchining oxirgi urinishlari va xato javoblari.")]
#[IsReadOnly]
class StudentResultsTool extends Tool
{
    use ChecksAudience;
    use DescribesAttempts;

    public function __construct(protected TeacherStudentService $teacherStudents) {}

    public function handle(Request $request): Response|ResponseFactory
    {
        $teacher = $this->teacherFrom($request);

        if (! $teacher) {
            return Response::error("Bu amal faqat o'qituvchilar uchun.");
        }

        $filters = $request->validate(['student_id' => ['nullable', 'integer']]);
        $students = $this->teacherStudents->studentsForTeacher($teacher->id);

        if (isset($filters['student_id'])) {
            $row = $students->first(fn (array $row) => $row['student']?->id === (int) $filters['student_id']);

            if (! $row) {
                return Response::error("Bu o'quvchi sizning testlaringizni ishlamagan.");
            }

            return Response::structured([
                'student_id' => $row['student']->id,
                'name' => $row['student']->name,
                'average_percent' => $row['average_percent'],
                'attempts' => $row['attempts']->take(10)->map(fn (TestAttempt $attempt) => $this->attemptSummary($attempt) + [
                    'mistakes' => $this->mistakes($attempt, 15),
                ])->values()->all(),
            ]);
        }

        return Response::structured([
            'students' => $students->take(100)->map(fn (array $row) => [
                'student_id' => $row['student']?->id,
                'name' => $row['student']?->name,
                'attempts_count' => $row['attempts_count'],
                'average_percent' => $row['average_percent'],
                'last_activity' => $row['last_activity']?->format('Y-m-d H:i'),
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
            'student_id' => $schema->integer()->description("Bitta o'quvchining batafsil natijalari uchun (ixtiyoriy)."),
        ];
    }
}

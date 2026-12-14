<?php

namespace App\Mcp\Tools;

use App\Mcp\Tools\Concerns\ChecksAudience;
use App\Models\Section;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description("O'qituvchining o'z bo'limlari va ulardagi mavzular (id bilan). Fan, sinf yoki nom bo'yicha filtrlash mumkin. Test yaratishda topic_id shu yerdan olinadi.")]
#[IsReadOnly]
class ListMyCurriculumTool extends Tool
{
    use ChecksAudience;

    public function handle(Request $request): Response|ResponseFactory
    {
        $teacher = $this->teacherFrom($request);

        if (! $teacher) {
            return Response::error("Bu amal faqat o'qituvchilar uchun.");
        }

        $filters = $request->validate([
            'science_id' => ['nullable', 'integer'],
            'grade_id' => ['nullable', 'integer'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim((string) ($filters['search'] ?? ''));

        $sections = Section::query()
            ->where('user_id', $teacher->id)
            ->when($filters['science_id'] ?? null, fn ($query, $scienceId) => $query->where('science_id', $scienceId))
            ->when($filters['grade_id'] ?? null, fn ($query, $gradeId) => $query->where('grade_id', $gradeId))
            ->when($search !== '', fn ($query) => $query->where(fn ($inner) => $inner
                ->where('title', 'like', "%{$search}%")
                ->orWhereHas('topics', fn ($topics) => $topics->where('title', 'like', "%{$search}%"))))
            ->with(['science:id,title', 'grade:id,title', 'topics:id,section_id,title'])
            ->orderBy('science_id')->orderBy('grade_id')->orderBy('title')
            ->limit(100)
            ->get();

        return Response::structured([
            'sections' => $sections->map(fn (Section $section) => [
                'section_id' => $section->id,
                'title' => $section->title,
                'science' => $section->science?->title,
                'grade' => $section->grade?->title,
                'price' => (int) $section->price,
                'topics' => $section->topics->map(fn ($topic) => ['topic_id' => $topic->id, 'title' => $topic->title])->values()->all(),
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
            'science_id' => $schema->integer()->description('Fan id (ixtiyoriy).'),
            'grade_id' => $schema->integer()->description('Sinf id (ixtiyoriy).'),
            'search' => $schema->string()->description("Bo'lim yoki mavzu nomidan qidirish (ixtiyoriy)."),
        ];
    }
}

<?php

namespace App\Mcp\Tools;

use App\Mcp\Tools\Concerns\ChecksAudience;
use App\Models\Grade;
use App\Models\Science;
use App\Models\Section;
use App\Services\SectionService;
use App\Services\TopicService;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description("Yangi bo'lim va uning mavzularini yaratadi, yoki section_id berilsa mavjud bo'limga mavzular qo'shadi. Yangi bo'lim bepul (narx 0) yaratiladi — narxni o'qituvchi saytda o'zi belgilaydi.")]
class CreateSectionWithTopicsTool extends Tool
{
    use ChecksAudience;

    public function __construct(
        protected SectionService $sectionService,
        protected TopicService $topicService,
    ) {}

    public function handle(Request $request): Response|ResponseFactory
    {
        $teacher = $this->teacherFrom($request);

        if (! $teacher) {
            return Response::error("Bu amal faqat o'qituvchilar uchun.");
        }

        $data = $request->validate([
            'section_id' => ['nullable', 'integer', Rule::exists('sections', 'id')->where('user_id', $teacher->id)],
            'science_id' => ['required_without:section_id', 'nullable', 'integer', Rule::exists(Science::class, 'id')],
            'grade_id' => ['required_without:section_id', 'nullable', 'integer', Rule::exists(Grade::class, 'id')],
            'section_title' => ['required_without:section_id', 'nullable', 'string', 'min:3', 'max:255'],
            'section_description' => ['nullable', 'string', 'max:2000'],
            'topics' => ['required', 'array', 'min:1', 'max:20'],
            'topics.*.title' => ['required', 'string', 'min:3', 'max:255'],
            'topics.*.description' => ['nullable', 'string', 'max:2000'],
        ], [
            'section_id.exists' => "Bunday bo'lim topilmadi yoki u sizniki emas.",
            'science_id.required_without' => "Yangi bo'lim uchun science_id kerak (list-subjects-tool dan oling).",
            'grade_id.required_without' => "Yangi bo'lim uchun grade_id kerak.",
            'section_title.required_without' => "Yangi bo'lim nomini kiriting.",
        ]);

        $existing = isset($data['section_id']) ? Section::query()->findOrFail($data['section_id']) : null;

        $section = DB::transaction(function () use ($data, $existing) {
            $section = $existing ?? $this->sectionService->create([
                'science_id' => $data['science_id'],
                'grade_id' => $data['grade_id'],
                'section_title' => trim($data['section_title']),
                'section_description' => $data['section_description'] ?? null,
                'price' => 0,
            ]);

            foreach ($data['topics'] as $topic) {
                $this->topicService->create([
                    'science_id' => $section->science_id,
                    'grade_id' => $section->grade_id,
                    'topic_title' => trim($topic['title']),
                    'topic_description' => $topic['description'] ?? null,
                ], $section->id);
            }

            return $section;
        });

        $section->load('topics:id,section_id,title');

        return Response::structured([
            'message' => $existing
                ? "\"{$section->title}\" bo'limiga ".count($data['topics']).' ta mavzu qo\'shildi.'
                : "\"{$section->title}\" bo'limi ".count($data['topics']).' ta mavzu bilan yaratildi.',
            'section_id' => $section->id,
            'topics' => $section->topics->map(fn ($topic) => ['topic_id' => $topic->id, 'title' => $topic->title])->values()->all(),
            'url' => route('topics.index'),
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
            'section_id' => $schema->integer()->description("Mavjud bo'limga mavzu qo'shish uchun uning id si. Berilmasa yangi bo'lim yaratiladi."),
            'science_id' => $schema->integer()->description("Fan id (yangi bo'lim uchun majburiy)."),
            'grade_id' => $schema->integer()->description("Sinf id (yangi bo'lim uchun majburiy)."),
            'section_title' => $schema->string()->description("Yangi bo'lim nomi."),
            'section_description' => $schema->string()->description("Bo'lim tavsifi (ixtiyoriy)."),
            'topics' => $schema->array()
                ->items($schema->object([
                    'title' => $schema->string()->description('Mavzu nomi.')->required(),
                    'description' => $schema->string()->description('Mavzu tavsifi (ixtiyoriy).'),
                ]))
                ->description("Qo'shiladigan mavzular (1–20 ta).")
                ->required(),
        ];
    }
}

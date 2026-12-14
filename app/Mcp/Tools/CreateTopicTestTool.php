<?php

namespace App\Mcp\Tools;

use App\Mcp\Tools\Concerns\ChecksAudience;
use App\Models\Topic;
use App\Services\TopicTestService;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description("O'qituvchining mavzusiga yangi test yaratadi. Har bir savolda 2–6 ta variant va bitta to'g'ri javob (correct_index, 0 dan boshlanadi) bo'ladi. topic_id ni list-my-curriculum-tool dan oling.")]
class CreateTopicTestTool extends Tool
{
    use ChecksAudience;

    public function __construct(protected TopicTestService $topicTestService) {}

    public function handle(Request $request): Response|ResponseFactory
    {
        $teacher = $this->teacherFrom($request);

        if (! $teacher) {
            return Response::error("Bu amal faqat o'qituvchilar uchun.");
        }

        $data = $request->validate([
            'topic_id' => ['required', 'integer', Rule::exists('topics', 'id')->where('user_id', $teacher->id)],
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:180'],
            'questions' => ['required', 'array', 'min:1', 'max:50'],
            'questions.*.question' => ['required', 'string', 'min:3', 'max:2000'],
            'questions.*.options' => ['required', 'array', 'min:2', 'max:6'],
            'questions.*.options.*' => ['required', 'string', 'max:255'],
            'questions.*.correct_index' => ['required', 'integer', 'min:0'],
        ], [
            'topic_id.exists' => 'Bunday mavzu topilmadi yoki u sizniki emas.',
        ]);

        $questions = [];
        foreach (array_values($data['questions']) as $index => $question) {
            $options = array_values(array_map(fn ($option) => ['text' => trim((string) $option)], $question['options']));

            if (! array_key_exists((int) $question['correct_index'], $options)) {
                throw ValidationException::withMessages([
                    "questions.{$index}.correct_index" => ($index + 1)."-savolda correct_index variantlar ichida bo'lishi kerak (0–".(count($options) - 1).').',
                ]);
            }

            $questions[] = ['text' => trim($question['question']), 'options' => $options, 'correct' => (int) $question['correct_index']];
        }

        $topic = Topic::query()->findOrFail($data['topic_id']);

        $topicTest = $this->topicTestService->create([
            'science_id' => $topic->science_id,
            'grade_id' => $topic->grade_id,
            'section_id' => $topic->section_id,
            'topic_id' => $topic->id,
            'title' => trim($data['title']),
            'description' => $data['description'] ?? null,
            'duration_minutes' => (int) $data['duration_minutes'],
            'questions' => $questions,
        ], $teacher->id);

        return Response::structured([
            'message' => "\"{$topicTest->title}\" testi ".count($questions)." ta savol bilan \"{$topic->title}\" mavzusiga saqlandi.",
            'test_id' => $topicTest->id,
            'url' => route('tests.index'),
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
            'topic_id' => $schema->integer()->description('Test biriktiriladigan mavzu id si.')->required(),
            'title' => $schema->string()->description('Test nomi.')->required(),
            'description' => $schema->string()->description('Test tavsifi (ixtiyoriy).'),
            'duration_minutes' => $schema->integer()->description('Test davomiyligi, daqiqada (1–180).')->required(),
            'questions' => $schema->array()
                ->items($schema->object([
                    'question' => $schema->string()->description('Savol matni.')->required(),
                    'options' => $schema->array()->items($schema->string())->description('Javob variantlari (2–6 ta).')->required(),
                    'correct_index' => $schema->integer()->description("To'g'ri variant indeksi (0 dan boshlanadi).")->required(),
                ]))
                ->description('Savollar (1–50 ta).')
                ->required(),
        ];
    }
}

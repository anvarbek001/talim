<?php

namespace App\Services;

use App\Models\Topic;
use App\Repositories\Contracts\TopicRepositoryInterface;
use Exception;
use Illuminate\Support\Facades\Auth;

class TopicService
{
    public function __construct(
        protected TopicRepositoryInterface $topicRepo
    ) {}

    public function all()
    {
        return $this->topicRepo->all();
    }

    public function create(array $data, int $section_id)
    {
        if (! $section_id) {
            throw new Exception("Ma'lumotlarda xatolik qaytadan urunib ko'ring", 400);
        }

        return $this->topicRepo->create([
            'user_id' => Auth::user()->id,
            'science_id' => $data['science_id'],
            'grade_id' => $data['grade_id'],
            'section_id' => $section_id,
            'title' => $data['topic_title'],
            'description' => $data['topic_description'] ?? null,
        ]);
    }

    public function update(array $data, int $id)
    {
        $topic = $this->topicRepo->find($id);

        if (! $topic) {
            throw new Exception('Mavzu topilmadi', 404);
        }

        if ($topic->user_id !== Auth::id() && ! Auth::user()->hasRole('admin')) {
            throw new Exception('Bu mavzu ustida amaliyot bajara olmaysiz', 403);
        }

        return $this->topicRepo->update($topic, [
            'science_id' => $data['science_id'],
            'grade_id' => $data['grade_id'],
            'section_id' => $data['section_id'],
            'title' => $data['topic_title'],
            'description' => $data['topic_description'] ?? null,
        ]);
    }

    public function delete(Topic $topic)
    {
        if (! $topic) {
            throw new Exception('Mavzu topilmadi', 404);
        }

        if ($topic->user_id != Auth::id()) {
            throw new Exception('Bu mavzu ustida amaliyot bajara olmaysiz', 404);
        }

        return $this->topicRepo->delete($topic);
    }
}

<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\CreateSectionWithTopicsTool;
use App\Mcp\Tools\CreateTopicTestTool;
use App\Mcp\Tools\ListMyCurriculumTool;
use App\Mcp\Tools\ListMyTestsTool;
use App\Mcp\Tools\ListSubjectsTool;
use App\Mcp\Tools\MyResultsTool;
use App\Mcp\Tools\StudentResultsTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;
use Laravel\Mcp\Server\Tool;

#[Name('DarsQil')]
#[Version('1.0.0')]
#[Instructions(<<<'TXT'
DarsQil — o'zbek tilidagi ta'lim platformasi. Foydalanuvchi bilan o'zbek tilida (lotin yozuvida) gaplashing.

O'qituvchi uchun:
- Bo'lim/mavzu yaratishdan oldin list-subjects-tool bilan science_id va grade_id ni, list-my-curriculum-tool bilan mavjud bo'limlarni aniqlang — takroriy bo'lim yaratmang.
- Test yaratishda (create-topic-test-tool) savollarni avval foydalanuvchiga ko'rsatib, tasdiqlatib keyin saqlang. Savollar mavzuga mos, aniq va bitta to'g'ri javobli bo'lsin.
- O'quvchilar natijalarini (student-results-tool) tahlil qilganda faqat o'qituvchiga foydali xulosa bering; o'quvchi ma'lumotlarini boshqa joyga yubormang.

O'quvchi uchun:
- my-results-tool bilan natijalar va xato javoblarni oling, xatolarni sodda tushuntiring va nimani takrorlashni maslahat bering. Test javoblarini oldindan aytib bermang.

To'lovlar, test yechish va hisob sozlamalari faqat saytda bajariladi.
TXT)]
class DarsQilServer extends Server
{
    /**
     * Asboblar foydalanuvchi roliga qarab ko'rsatiladi (har bir asbobning shouldRegister usuli).
     *
     * @var array<int, class-string<Tool>>
     */
    protected array $tools = [
        ListSubjectsTool::class,
        ListMyCurriculumTool::class,
        CreateSectionWithTopicsTool::class,
        CreateTopicTestTool::class,
        ListMyTestsTool::class,
        StudentResultsTool::class,
        MyResultsTool::class,
    ];

    protected array $resources = [];

    protected array $prompts = [];
}

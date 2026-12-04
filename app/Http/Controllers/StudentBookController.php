<?php

namespace App\Http\Controllers;

use App\Services\BookService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Auth;

class StudentBookController extends Controller implements HasMiddleware
{
    public function __construct(protected BookService $bookServ) {}

    public static function middleware(): array
    {
        return ['auth'];
    }

    public function index(Request $request)
    {
        $catalog = $this->bookServ->catalog(Auth::id(), [
            'q' => trim((string) $request->query('q', '')),
            'teacher' => (int) $request->query('teacher') ?: null,
        ]);

        $teachers = $this->bookServ->catalogTeachers();

        return view('student.books.index', compact('catalog', 'teachers'));
    }
}

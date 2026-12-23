<?php

use App\Models\Book;
use App\Models\Purchase;
use App\Models\User;
use App\Services\PurchaseService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Facades\Storage;

function makeBook(User $teacher, int $price = 0): Book
{
    $book = Book::create(['user_id' => $teacher->id, 'title' => 'Test kitobi', 'price' => $price]);
    $book->files()->create(['file_path' => "books/{$book->id}/kitob.pdf", 'original_name' => 'kitob.pdf']);

    return $book;
}

test('student catalog lists books from multiple teachers', function () {
    $teacherA = User::factory()->teacher()->create();
    $teacherB = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();

    $bookA = Book::create(['user_id' => $teacherA->id, 'title' => 'Kitob A', 'price' => 0]);
    $bookA->files()->create(['file_path' => "books/{$bookA->id}/a.pdf", 'original_name' => 'a.pdf']);

    $bookB = Book::create(['user_id' => $teacherB->id, 'title' => 'Kitob B', 'price' => 0]);
    $bookB->files()->create(['file_path' => "books/{$bookB->id}/b.pdf", 'original_name' => 'b.pdf']);

    $response = $this->actingAs($student)->get(route('student-books.index'));

    $response->assertOk();
    $response->assertSee('Kitob A');
    $response->assertSee('Kitob B');
});

test('a student is blocked from an unpurchased paid book and sees the locked view', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    $book = makeBook($teacher, 10000);

    $response = $this->actingAs($student)->get(route('books.view', $book));

    $response->assertOk();
    $response->assertSee('Sotib olish');
});

test('a student can open a free book without purchasing', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    $book = makeBook($teacher, 0);

    $response = $this->actingAs($student)->get(route('books.view', $book));

    $response->assertOk();
    $response->assertDontSee('Sotib olish');
});

test('a student can open a book after purchasing it', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    $student->forceFill(['balance' => 10000])->save();
    $book = makeBook($teacher, 10000);

    $this->actingAs($student)->post(route('student-purchases.store', ['book', $book->id]));

    $response = $this->actingAs($student)->get(route('books.view', $book));

    $response->assertOk();
    $response->assertDontSee('Sotib olish');
});

test('the owning teacher can view their own priced book without purchasing', function () {
    $teacher = User::factory()->teacher()->create();
    $book = makeBook($teacher, 10000);

    $response = $this->actingAs($teacher)->get(route('books.view', $book));

    $response->assertOk();
    $response->assertDontSee('Sotib olish');
});

test('the stream route returns 403 for a student without access', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    $book = makeBook($teacher, 10000);

    $response = $this->actingAs($student)->get(route('books.stream', [$book, $book->files->first()]));

    $response->assertForbidden();
});

test('the stream route returns 404 when the book file does not belong to the book', function () {
    $teacher = User::factory()->teacher()->create();
    $bookA = makeBook($teacher, 0);
    $bookB = makeBook($teacher, 0);

    $response = $this->actingAs($teacher)->get(route('books.stream', [$bookA, $bookB->files->first()]));

    $response->assertNotFound();
});

test('the stream response uses inline disposition for a free book', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    $book = makeBook($teacher, 0);

    Storage::disk('local')->put($book->files->first()->file_path, '%PDF-1.4 fake');

    $response = $this->actingAs($student)->get(route('books.stream', [$book, $book->files->first()]));

    $response->assertOk();
    $response->assertHeader('Content-Type', 'application/pdf');
    expect($response->headers->get('Content-Disposition'))->toContain('inline');
    expect($response->headers->get('Content-Disposition'))->not->toContain('attachment');
});

test('purchasing the same book twice does not create a duplicate purchase', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    $student->forceFill(['balance' => 10000])->save();
    $book = makeBook($teacher, 10000);

    $this->actingAs($student)->post(route('student-purchases.store', ['book', $book->id]));
    $this->actingAs($student)->post(route('student-purchases.store', ['book', $book->id]));

    expect(Purchase::where('user_id', $student->id)->where('purchasable_id', $book->id)->where('purchasable_type', Book::class)->count())->toBe(1);
});

test('a teacher should stay in the teacher workspace when viewing a book they can access', function () {
    $this->seed(RolePermissionSeeder::class);

    $owner = User::factory()->teacher()->create();
    $owner->assignRole('teacher');

    $viewer = User::factory()->create();
    $viewer->assignRole('teacher');

    $book = makeBook($owner, 0);

    $response = $this->actingAs($viewer)->get(route('books.view', $book));

    $response->assertOk();
    // Kitob sahifasi sarlavhasi kitob nomi bo'ladi — shuning uchun o'qituvchi
    // ish joyi menyusidagi bosh sahifa havolasi bo'yicha tekshiriladi.
    $response->assertSee($book->title);
    $response->assertSee('href="'.route('dashboard').'"', false);
    $response->assertDontSee(route('student_dashboard'), false);
});

test('a teacher can edit their own uploaded book', function () {
    $teacher = User::factory()->teacher()->create();
    $book = makeBook($teacher, 10000);

    $editResponse = $this->actingAs($teacher)->get(route('books.edit', $book));
    $editResponse->assertOk();
    $editResponse->assertSee('Kitobni tahrirlash');

    $updateResponse = $this->actingAs($teacher)->put(route('books.update', $book), [
        'title' => 'Yangilangan kitob nomi',
        'description' => 'Yangilangan tavsif',
        'price' => 15000,
    ]);

    $updateResponse->assertRedirect(route('books.mine'));
    $this->assertDatabaseHas('books', [
        'id' => $book->id,
        'user_id' => $teacher->id,
        'title' => 'Yangilangan kitob nomi',
        'description' => 'Yangilangan tavsif',
        'price' => 15000,
    ]);
});

test('a student without enough balance cannot purchase a book', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    $book = makeBook($teacher, 10000);

    $response = $this->actingAs($student)->post(route('student-purchases.store', ['book', $book->id]));

    $response->assertSessionHas('error');
    expect(Purchase::where('user_id', $student->id)->where('purchasable_id', $book->id)->exists())->toBeFalse();
});

test('the catalog hides the buy buttons for a book covered by an active teacher subscription', function () {
    $this->seed(RolePermissionSeeder::class);
    $teacher = User::factory()->teacher()->create(['subscription_price' => 20000]);
    $teacher->assignRole('teacher');
    $student = User::factory()->student()->create();
    $student->forceFill(['balance' => 20000])->save();
    $book = makeBook($teacher, 15000);

    $this->actingAs($student)->post(route('student-purchases.store', ['teacher', $teacher->id]));

    $response = $this->actingAs($student)->get(route('student-books.index'));

    $response->assertOk();
    $response->assertDontSee('Sotib olish');
});

test('the catalog shows the buy buttons again once a book purchase has expired', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    $student->forceFill(['balance' => 10000])->save();
    $book = makeBook($teacher, 10000);

    $this->actingAs($student)->post(route('student-purchases.store', ['book', $book->id]));
    Purchase::where('user_id', $student->id)->where('purchasable_id', $book->id)->update(['expires_at' => now()->subDay()]);

    $response = $this->actingAs($student)->get(route('student-books.index'));

    $response->assertOk();
    $response->assertSee('Sotib olish');
});

test('a student cannot purchase a free book', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    $book = makeBook($teacher, 0);

    app(PurchaseService::class)->purchase($student, $book);
})->throws(Exception::class, 'Bu material bepul — xarid qilish shart emas');

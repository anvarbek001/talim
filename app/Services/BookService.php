<?php

namespace App\Services;

use App\Models\Book;
use App\Models\User;
use App\Repositories\Contracts\BookRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BookService
{
    public function __construct(
        protected BookRepositoryInterface $bookRepo,
        protected PurchaseService $purchaseServ,
    ) {}

    /**
     * @param  array{q?: string}  $filters
     */
    public function myBooks(int $userId, array $filters = []): LengthAwarePaginator
    {
        return $this->bookRepo->forUser($userId, $filters);
    }

    /**
     * @param  array{q?: string, teacher_id?: int}  $filters
     */
    public function all(array $filters = []): LengthAwarePaginator
    {
        return $this->bookRepo->all($filters);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateBook(Book $book, array $data, ?array $uploadedFiles = null, array $deleteFileIds = []): Book
    {
        return DB::transaction(function () use ($book, $data, $uploadedFiles, $deleteFileIds) {
            $updated = $this->bookRepo->update($book, [
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'price' => $data['price'] ?? 0,
            ]);

            // Delete selected existing files
            if (! empty($deleteFileIds)) {
                $filesToDelete = $book->files()->whereIn('id', $deleteFileIds)->get();
                foreach ($filesToDelete as $f) {
                    Storage::disk('local')->delete(ltrim($f->file_path, '/'));
                    $f->delete();
                }
            }

            // Add newly uploaded files, if any
            if (! empty($uploadedFiles)) {
                foreach ($uploadedFiles as $file) {
                    if (! $file) {
                        continue;
                    }
                    $path = $file->store("books/{$book->id}", 'local');
                    $book->files()->create([
                        'file_path' => $path,
                        'original_name' => $file->getClientOriginalName(),
                    ]);
                }
            }

            return $updated;
        });
    }

    public function deleteBook(Book $book): bool
    {
        return DB::transaction(function () use ($book) {
            foreach ($book->files as $file) {
                Storage::disk('local')->delete($file->file_path);
            }

            return $this->bookRepo->delete($book);
        });
    }

    public function createBook(array $data, int $userId): Book
    {
        return DB::transaction(function () use ($data, $userId) {
            $book = $this->bookRepo->create([
                'user_id' => $userId,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'price' => $data['price'] ?? 0,
            ]);

            foreach ($data['book_files'] as $file) {
                $path = $file->store("books/{$book->id}", 'local');
                $book->files()->create([
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                ]);
            }

            return $book;
        });
    }

    /**
     * O'quvchi uchun kitoblar katalogi — o'qituvchi (muallif) ismi, keyin kitob nomi bo'yicha tartiblangan.
     *
     * @param  array{q?: string, teacher?: int|null}  $filters
     */
    public function catalog(int $userId, array $filters = []): LengthAwarePaginator
    {
        $search = $filters['q'] ?? null;
        $teacherId = $filters['teacher'] ?? null;
        $subscriptions = $this->purchaseServ->activeTeacherSubscriptions($userId);

        return Book::with(['user', 'purchases' => fn ($query) => $query->where('user_id', $userId)])
            ->withCount('files')
            ->when($search, fn ($query, $search) => $query->where(
                fn ($sub) => $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
            ))
            ->when($teacherId, fn ($query, $teacherId) => $query->where('user_id', $teacherId))
            ->orderBy(User::select('name')->whereColumn('users.id', 'books.user_id'))
            ->orderBy('title')
            ->paginate(12)
            ->withQueryString()
            ->through(function (Book $book) use ($subscriptions) {
                $boughtDirectly = $book->purchases->contains(fn ($purchase) => $purchase->isActive());
                $viaSubscription = $book->price > 0 && ! $boughtDirectly && $subscriptions->has($book->user_id);

                return [
                    'id' => $book->id,
                    'title' => $book->title,
                    'description' => $book->description,
                    'author' => $book->user->name,
                    'teacher' => $book->user,
                    'subscription' => $subscriptions->get($book->user_id),
                    'files_count' => $book->files_count,
                    'price' => $book->price,
                    'purchased' => $book->price <= 0 || $boughtDirectly || $viaSubscription,
                    'via_subscription' => $viaSubscription,
                    'created_at' => $book->created_at,
                ];
            });
    }

    /**
     * Kitob joylagan o'qituvchilar — katalogdagi o'qituvchi filtri uchun.
     *
     * @return Collection<int, User>
     */
    public function catalogTeachers(): Collection
    {
        return User::whereHas('books')->orderBy('name')->get(['id', 'name']);
    }

    public function assertOwnerOrAdmin(Book $book, ?User $user = null): void
    {
        $user ??= auth()->user();

        abort_unless(
            $user && ((int) $book->user_id === (int) $user->id || $user->hasRole('admin')),
            403,
        );
    }

    public function find(int $id): ?Book
    {
        return $this->bookRepo->find($id);
    }

    /**
     * Whether $user may open the book's PDFs: either they own it, or they
     * have purchase access to it (or it's free), or they are an authenticated
     * teacher/admin browsing the catalog workspace.
     */
    public function canView(Book $book, ?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if ((int) $book->user_id === (int) $user->id) {
            return true;
        }

        if ($user->hasRole('teacher') || $user->hasRole('admin')) {
            return true;
        }

        return $this->purchaseServ->hasAccess($user, $book);
    }
}

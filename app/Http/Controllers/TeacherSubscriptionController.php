<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * O'qituvchi paneli → "Obuna": oylik obuna narxini belgilash va obunachilarni ko'rish.
 */
class TeacherSubscriptionController extends Controller
{
    public function index(Request $request): View
    {
        $teacher = $request->user();
        abort_unless($teacher->hasRole('teacher'), 403);

        $subscriptions = Purchase::where('purchasable_type', User::class)
            ->where('purchasable_id', $teacher->id)
            ->with('user')
            ->latest('updated_at')
            ->get();

        $activeSubscriptions = $subscriptions->filter(fn (Purchase $purchase) => $purchase->isActive());

        return view('teacher.subscription.index', [
            'teacher' => $teacher,
            'subscriptions' => $subscriptions,
            'activeCount' => $activeSubscriptions->count(),
            'monthlyIncome' => (int) $activeSubscriptions->sum('price'),
            // Obuna faqat pullik materiallarni ochadi — bepullari hammaga ochiq, ular sanalmaydi.
            'sectionsCount' => $teacher->sections()->where('price', '>', 0)->count(),
            'booksCount' => $teacher->books()->where('price', '>', 0)->count(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasRole('teacher'), 403);

        $validated = $request->validate([
            'subscription_price' => 'required|integer|min:0|max:10000000',
        ], [
            'subscription_price.required' => 'Obuna narxini kiriting (obuna taklif qilmasangiz 0 kiriting).',
            'subscription_price.integer' => "Narx butun son bo'lishi kerak.",
            'subscription_price.min' => "Narx manfiy bo'lishi mumkin emas.",
            'subscription_price.max' => 'Narx juda katta.',
        ]);

        $teacher = $request->user();
        $teacher->update($validated);

        $hasPaidMaterials = $teacher->sections()->where('price', '>', 0)->exists()
            || $teacher->books()->where('price', '>', 0)->exists();

        return redirect()->route('teacher-subscription.index')
            ->with('success', (int) $validated['subscription_price'] > 0
                ? __("Obuna narxi saqlandi — o'quvchilar endi sizga obuna bo'la oladi.")
                : __("Obuna o'chirildi — o'quvchilar sizga obuna bo'la olmaydi."))
            ->with('warning', (int) $validated['subscription_price'] > 0 && ! $hasPaidMaterials
                ? __("Diqqat: hozir pullik bo'lim yoki kitobingiz yo'q, obuna o'quvchiga qo'shimcha hech narsa ochmaydi. Avval bo'lim yoki kitobga narx qo'ying.")
                : null);
    }
}

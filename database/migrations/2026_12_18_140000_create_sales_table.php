<?php

use App\Models\TeacherEarning;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sotuvlar daftari: har bir to'lov Click, soliq, o'qituvchi va platforma
     * o'rtasida qanday taqsimlangani. Eski sotuvlar ham ko'chiriladi.
     */
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('buyer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->morphs('purchasable');
            $table->unsignedInteger('price');
            $table->unsignedInteger('click_fee');
            $table->unsignedInteger('tax');
            $table->unsignedInteger('teacher_amount')->default(0);
            // Eski sotuvlarda o'qituvchiga 100% berilgan — Click va soliq platforma zimmasida qolgan (manfiy son).
            $table->integer('platform_amount');
            $table->string('source', 20);
            $table->timestamps();

            $table->index('created_at');
        });

        $this->importTeacherSales();
        $this->importOtherPurchases();
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }

    protected function importTeacherSales(): void
    {
        DB::table('teacher_earnings')->chunkById(500, function ($earnings): void {
            DB::table('sales')->insert($earnings->map(fn (object $earning): array => $this->row(
                $earning, $earning->buyer_id, $earning->price, $earning->source, $earning->created_at, $earning->teacher_id, $earning->amount,
            ))->all());
        });
    }

    /**
     * Platforma tariflari va o'qituvchi hisobiga pul o'tkazilmagan xaridlar. Click orqali
     * to'langan har bir yangilanish alohida sotuv; balansdan olingan xaridning faqat oxirgisi saqlangan.
     */
    protected function importOtherPurchases(): void
    {
        DB::table('purchases')
            ->where('price', '>', 0)
            ->whereNotIn('id', DB::table('teacher_earnings')->whereNotNull('purchase_id')->select('purchase_id'))
            ->chunkById(500, function ($purchases): void {
                foreach ($purchases as $purchase) {
                    $payments = DB::table('click_transactions')
                        ->where(['type' => 'purchase', 'status' => 'paid', 'user_id' => $purchase->user_id])
                        ->where(['purchasable_type' => $purchase->purchasable_type, 'purchasable_id' => $purchase->purchasable_id])
                        ->get();

                    $rows = $payments->isEmpty()
                        ? [$this->row($purchase, $purchase->user_id, $purchase->price, TeacherEarning::SOURCE_BALANCE, $purchase->created_at)]
                        : $payments->map(fn (object $payment): array => $this->row(
                            $purchase, $purchase->user_id, $payment->amount, TeacherEarning::SOURCE_CLICK, $payment->updated_at,
                        ))->all();

                    DB::table('sales')->insert($rows);
                }
            });
    }

    /**
     * @return array<string, mixed>
     */
    protected function row(object $item, ?int $buyerId, int|float|string $price, string $source, ?string $soldAt, ?int $teacherId = null, int $teacherAmount = 0): array
    {
        $price = (int) $price;
        $clickFee = (int) round($price * 0.02);
        $tax = (int) round($price * 0.01);

        return [
            'buyer_id' => $buyerId,
            'teacher_id' => $teacherId,
            'purchasable_type' => $item->purchasable_type,
            'purchasable_id' => $item->purchasable_id,
            'price' => $price,
            'click_fee' => $clickFee,
            'tax' => $tax,
            'teacher_amount' => $teacherAmount,
            'platform_amount' => $price - $clickFee - $tax - $teacherAmount,
            'source' => $source,
            'created_at' => $soldAt,
            'updated_at' => $soldAt,
        ];
    }
};

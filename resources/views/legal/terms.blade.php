@extends('legal.layout')

@section('title', 'Foydalanish shartlari')
@section('description', "DarsQil ta'lim platformasidan foydalanish qoidalari: hisob, kontent, mualliflik huquqi va javobgarlik.")

@section('content')
    <p>
        Ushbu shartlar darsqil.uz platformasidan (keyingi o'rinlarda — «Platforma») foydalanish
        qoidalarini belgilaydi. Ro'yxatdan o'tish yoki Platformadan foydalanish orqali siz ushbu
        shartlarga, <a href="{{ route('legal.privacy') }}">Maxfiylik siyosati</a>ga va pullik xizmatlar uchun
        <a href="{{ route('legal.offer') }}">Ommaviy oferta</a>ga rozilik bildirasiz.
    </p>

    <h2>1. Hisob</h2>
    <ul>
        <li>Ro'yxatdan o'tishda to'g'ri ma'lumot kiriting va rolingizni (o'quvchi yoki o'qituvchi) to'g'ri tanlang.</li>
        <li>Bir kishi bitta hisobdan foydalanadi; hisobni boshqalarga berish yoki sotish taqiqlanadi.</li>
        <li>Parolingiz xavfsizligi uchun o'zingiz javob berasiz. Hisobingizdan begona foydalanilganini sezsangiz, darhol parolni o'zgartiring va bizga xabar bering.</li>
    </ul>

    <h2>2. O'qituvchilar uchun qoidalar</h2>
    <ul>
        <li>Faqat o'zingizga tegishli yoki tarqatish huquqi bor materiallarni joylang (darslar, kitoblar, testlar, videolar).</li>
        <li>Materiallar to'g'ri, ta'limga oid va o'quvchilar yoshiga mos bo'lishi kerak.</li>
        <li>Boshqalarning mualliflik huquqini buzuvchi materiallar ogohlantirishsiz o'chiriladi.</li>
        <li>O'quvchilar natijalari va shaxsiy ma'lumotlarini faqat o'qitish maqsadida ishlating va uchinchi shaxslarga bermang.</li>
    </ul>

    <h2>3. O'quvchilar uchun qoidalar</h2>
    <ul>
        <li>Testlarni o'zingiz ishlang — boshqa birovning o'rniga ishlash yoki javoblarni tarqatish taqiqlanadi.</li>
        <li>Sotib olingan materiallarni yuklab olib tarqatish, ekrandan yozib olish yoki qayta sotish taqiqlanadi.</li>
    </ul>

    <h2>4. Taqiqlangan harakatlar</h2>
    <ul>
        <li>haqoratli, zo'ravonlik, kamsitish yoki qonunga zid kontent joylash;</li>
        <li>Platformaning ishlashiga xalaqit berish, himoyani chetlab o'tishga urinish, avtomatlashtirilgan so'rovlar bilan yuklash;</li>
        <li>boshqa foydalanuvchilarning ma'lumotlarini ruxsatsiz yig'ish;</li>
        <li>reklama, spam yoki firibgarlik maqsadida Platformadan foydalanish.</li>
    </ul>

    <h2>5. Sun'iy intellekt (SI)</h2>
    <p>
        SI yordamchisi sinov rejimida ishlaydi va kunlik foydalanish cheklovi bor. SI tayyorlagan
        test, reja yoki izohlar xato bo'lishi mumkin — ulardan foydalanishdan oldin tekshiring.
        SI'ga shaxsiy ma'lumotlarni yozmang.
    </p>

    <h2>6. Mualliflik huquqi</h2>
    <p>
        Platforma dizayni, nomi va dasturiy ta'minoti Platforma egasiga tegishli. O'qituvchilar
        joylagan materiallarga mualliflik huquqi ularning o'zida qoladi; Platforma ularni faqat
        xizmat ko'rsatish doirasida ko'rsatish huquqiga ega.
    </p>

    <h2>7. Hisobni cheklash va o'chirish</h2>
    <p>
        Ushbu shartlar buzilganda Platforma hisobni ogohlantirish bilan yoki jiddiy holatlarda darhol
        cheklashi yoki bloklashi mumkin. Siz hisobingizni istalgan vaqtda profil sozlamalaridan
        o'chirishingiz mumkin.
    </p>

    <h2>8. Javobgarlikni cheklash</h2>
    <p>
        Platforma «boricha» taqdim etiladi. Biz uzluksiz ishlashga harakat qilamiz, lekin texnik
        uzilishlar, uchinchi tomon xizmatlari (YouTube, Google, to'lov tizimlari) nosozliklari va
        foydalanuvchilar joylagan materiallar mazmuni uchun javob bermaymiz.
    </p>

    <h2>9. Shartlarning o'zgarishi</h2>
    <p>
        Shartlar yangilanganda yangi tahrir shu sahifada e'lon qilinadi. Platformadan foydalanishni
        davom ettirish yangi tahrirga rozilik bildirishni anglatadi.
    </p>
@endsection

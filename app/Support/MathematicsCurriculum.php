<?php

namespace App\Support;

use App\Enums\InteractiveTopic;

/**
 * 5–11-sinf matematika o'quv dasturi.
 */
class MathematicsCurriculum extends Curriculum
{
    protected const CHAPTERS = [
        5 => [
            ['title' => 'Natural sonlar va ular ustida amallar', 'lessons' => [
                1 => ['topic' => InteractiveTopic::PlaceValue, 'title' => "Natural sonlar va nol. O'nli sanoq sistemasi"],
                2 => ['topic' => InteractiveTopic::SegmentTriangle, 'title' => 'Kesma. Kesmaning uzunligi. Uchburchak'],
                3 => ['topic' => InteractiveTopic::LineRayPlane, 'title' => "Tekislik, to'g'ri chiziq va nur", 'start' => ['figure' => 'ray']],
                4 => ['topic' => InteractiveTopic::NumberRay, 'title' => 'Sonlar nuri. Shkalalar'],
                5 => ['topic' => InteractiveTopic::NumberComparison, 'title' => 'Natural sonlarni taqqoslash', 'start' => ['kind' => 'natural']],
                6 => ['topic' => InteractiveTopic::AdditionLaws, 'title' => "Natural sonlarni qo'shish va uning xossalari"],
                7 => ['topic' => InteractiveTopic::ColumnArithmetic, 'title' => 'Natural sonlarni ayirish', 'start' => ['operation' => 'minus', 'kind' => 'natural']],
                8 => ['topic' => InteractiveTopic::LetterExpressions, 'title' => 'Sonli va harfli ifodalar'],
                9 => ['topic' => InteractiveTopic::LinearEquation, 'title' => 'Tenglama', 'start' => ['a' => 1, 'b' => 3, 'c' => 0, 'd' => 8]],
                10 => ['topic' => InteractiveTopic::MultiplicationArray, 'title' => "Natural sonlarni ko'paytirish va uning xossalari"],
                11 => ['topic' => InteractiveTopic::DistributiveLaw, 'title' => "Ko'paytirishning taqsimot qonuni"],
                12 => ['topic' => InteractiveTopic::DivisionSharing, 'title' => "Natural sonlarni bo'lish", 'start' => ['total' => 24, 'groups' => 4]],
                13 => ['topic' => InteractiveTopic::DivisionSharing, 'title' => "Qoldiqli bo'lish", 'start' => ['total' => 23, 'groups' => 5]],
                14 => ['topic' => InteractiveTopic::LikeTerms, 'title' => 'Ifodalarni soddalashtirish'],
                15 => ['topic' => InteractiveTopic::SquareCube, 'title' => 'Daraja. Sonning kvadrati va kubi'],
                16 => ['topic' => InteractiveTopic::OperationOrder, 'title' => 'Amallarni bajarish tartibi'],
            ]],
            ['title' => 'Geometrik shakllar va kattaliklar', 'lessons' => [
                17 => ['topic' => InteractiveTopic::Protractor, 'title' => 'Burchak. Burchakning turlari', 'start' => ['angle' => 120]],
                18 => ['topic' => InteractiveTopic::Protractor, 'title' => "Burchaklarni o'lchash. Transportir", 'start' => ['angle' => 55]],
                19 => ['topic' => InteractiveTopic::RectangleArea, 'title' => "To'g'ri to'rtburchak va kvadrat. Perimetr va yuza"],
                20 => ['topic' => InteractiveTopic::AreaUnits, 'title' => "Yuzalarni o'lchash birliklari (ar, gektar)"],
                21 => ['topic' => InteractiveTopic::BoxVolume, 'title' => "To'g'ri burchakli parallelepiped va kub. Hajm"],
                22 => ['topic' => InteractiveTopic::VolumeUnits, 'title' => "Hajmni o'lchash birliklari"],
            ]],
            ['title' => 'Oddiy kasrlar', 'lessons' => [
                23 => ['topic' => InteractiveTopic::FractionParts, 'title' => 'Ulushlar va oddiy kasrlar'],
                24 => ['topic' => InteractiveTopic::MixedNumbers, 'title' => "To'g'ri va noto'g'ri kasrlar", 'start' => ['top' => 3, 'bottom' => 4]],
                25 => ['topic' => InteractiveTopic::MixedNumbers, 'title' => 'Aralash sonlar', 'start' => ['top' => 11, 'bottom' => 4]],
                26 => ['topic' => InteractiveTopic::FractionComparison, 'title' => 'Kasrlarni taqqoslash', 'start' => ['a' => 3, 'b' => 8, 'c' => 5, 'd' => 8]],
                27 => ['topic' => InteractiveTopic::FractionAddition, 'title' => "Bir xil maxrajli kasrlarni qo'shish va ayirish", 'start' => ['a' => 2, 'b' => 7, 'c' => 3, 'd' => 7]],
                28 => ['topic' => InteractiveTopic::FractionTimesWhole, 'title' => "Kasrni natural songa ko'paytirish va bo'lish"],
                29 => ['topic' => InteractiveTopic::FractionOfNumber, 'title' => "Sonning kasrini topish va kasriga ko'ra sonni topish"],
            ]],
            ['title' => "O'nli kasrlar", 'lessons' => [
                30 => ['topic' => InteractiveTopic::DecimalPlaces, 'title' => "O'nli kasrlarning yozilishi va o'qilishi"],
                31 => ['topic' => InteractiveTopic::NumberComparison, 'title' => "O'nli kasrlarni taqqoslash", 'start' => ['kind' => 'decimal']],
                32 => ['topic' => InteractiveTopic::Rounding, 'title' => "O'nli kasrlarni yaxlitlash"],
                33 => ['topic' => InteractiveTopic::ColumnArithmetic, 'title' => "O'nli kasrlarni qo'shish va ayirish", 'start' => ['operation' => 'plus', 'kind' => 'decimal']],
                34 => ['topic' => InteractiveTopic::DecimalProduct, 'title' => "O'nli kasrlarni ko'paytirish"],
                35 => ['topic' => InteractiveTopic::DecimalDivision, 'title' => "O'nli kasrlarni natural songa va o'nli kasrga bo'lish"],
                36 => ['topic' => InteractiveTopic::AverageLevel, 'title' => "O'rta arifmetik qiymat"],
                37 => ['topic' => InteractiveTopic::PercentGrid, 'title' => 'Foizlar. Foizga doir sodda masalalar'],
                38 => ['topic' => InteractiveTopic::DataCharts, 'title' => "Ma'lumotlar bilan ishlash. Diagrammalar (ustunli, doiraviy)"],
            ]],
        ],
        6 => [
            ['title' => "Sonlarning bo'linishi", 'lessons' => [
                1 => ['topic' => InteractiveTopic::DivisorsMultiples, 'title' => "Bo'luvchi va karrali"],
                2 => ['topic' => InteractiveTopic::DivisibilityRules, 'title' => "2, 5 va 10 ga bo'linish alomatlari", 'start' => ['divisor' => '5']],
                3 => ['topic' => InteractiveTopic::DivisibilityRules, 'title' => "3 va 9 ga bo'linish alomatlari", 'start' => ['divisor' => '3']],
                4 => ['topic' => InteractiveTopic::PrimeSieve, 'title' => 'Tub va murakkab sonlar'],
                5 => ['topic' => InteractiveTopic::FactorTree, 'title' => "Natural sonlarni tub ko'paytuvchilarga ajratish"],
                6 => ['topic' => InteractiveTopic::GcdTiles, 'title' => "Eng katta umumiy bo'luvchi (EKUB)"],
                7 => ['topic' => InteractiveTopic::LcmGears, 'title' => 'Eng kichik umumiy karrali (EKUK)'],
            ]],
            ['title' => 'Oddiy kasrlar ustida amallar', 'lessons' => [
                8 => ['topic' => InteractiveTopic::EqualFractions, 'title' => 'Kasrning asosiy xossasi. Kasrlarni qisqartirish'],
                9 => ['topic' => InteractiveTopic::FractionComparison, 'title' => 'Kasrlarni umumiy maxrajga keltirish', 'start' => ['a' => 2, 'b' => 3, 'c' => 3, 'd' => 4]],
                10 => ['topic' => InteractiveTopic::FractionAddition, 'title' => "Har xil maxrajli kasrlarni taqqoslash, qo'shish va ayirish", 'start' => ['a' => 1, 'b' => 3, 'c' => 2, 'd' => 5]],
                11 => ['topic' => InteractiveTopic::MixedAddition, 'title' => "Aralash sonlarni qo'shish va ayirish"],
                12 => ['topic' => InteractiveTopic::FractionProduct, 'title' => "Kasrlarni ko'paytirish"],
                13 => ['topic' => InteractiveTopic::ReciprocalNumbers, 'title' => "O'zaro teskari sonlar"],
                14 => ['topic' => InteractiveTopic::FractionDivision, 'title' => "Kasrlarni bo'lish"],
                15 => ['topic' => InteractiveTopic::PeriodicDecimals, 'title' => "Oddiy kasrni o'nli kasrga va davriy kasrga aylantirish"],
            ]],
            ['title' => 'Nisbatlar va proporsiyalar', 'lessons' => [
                16 => ['topic' => InteractiveTopic::RatioMix, 'title' => 'Nisbat'],
                17 => ['topic' => InteractiveTopic::ProportionCross, 'title' => 'Proporsiya va uning asosiy xossasi'],
                18 => ['topic' => InteractiveTopic::DirectInverseProportion, 'title' => "To'g'ri va teskari proporsional miqdorlar"],
                19 => ['topic' => InteractiveTopic::MapDistance, 'title' => 'Masshtab'],
                20 => ['topic' => InteractiveTopic::CircleMeasure, 'title' => 'Aylana uzunligi va doira yuzi', 'start' => ['mode' => 'roll']],
            ]],
            ['title' => 'Ratsional sonlar', 'lessons' => [
                21 => ['topic' => InteractiveTopic::SignedNumbers, 'title' => "Musbat va manfiy sonlar. Koordinata to'g'ri chizig'i"],
                22 => ['topic' => InteractiveTopic::OppositeNumbers, 'title' => 'Qarama-qarshi sonlar. Sonning moduli'],
                23 => ['topic' => InteractiveTopic::RationalComparison, 'title' => 'Ratsional sonlarni taqqoslash'],
                24 => ['topic' => InteractiveTopic::SignedAddition, 'title' => "Manfiy va musbat sonlarni qo'shish va ayirish"],
                25 => ['topic' => InteractiveTopic::SignedProduct, 'title' => "Ratsional sonlarni ko'paytirish va bo'lish"],
                26 => ['topic' => InteractiveTopic::LikeTerms, 'title' => "Qavslarni ochish va o'xshash hadlarni ixchamlash", 'start' => ['a' => 5, 'b' => -3, 'c' => -7, 'd' => 4]],
                27 => ['topic' => InteractiveTopic::LinearEquation, 'title' => 'Tenglamalar yechish', 'start' => ['a' => 5, 'b' => 2, 'c' => 3, 'd' => 8]],
                28 => ['topic' => InteractiveTopic::ParallelPerpendicular, 'title' => "Parallel va perpendikulyar to'g'ri chiziqlar"],
                29 => ['topic' => InteractiveTopic::CoordinatePlane, 'title' => 'Koordinata tekisligi. Nuqtaning koordinatalari'],
                30 => ['topic' => InteractiveTopic::Solids, 'title' => 'Fazoviy jismlar (silindr, konus, shar, prizma, piramida)', 'start' => ['shape' => 'cylinder']],
            ]],
        ],
        7 => [
            ['part' => 'Algebra', 'title' => 'Algebraik ifodalar va chiziqli tenglamalar', 'lessons' => [
                1 => ['topic' => InteractiveTopic::LetterExpressions, 'title' => 'Sonli va algebraik ifodalar', 'start' => ['x' => 5, 'a' => 3, 'b' => 7]],
                2 => ['topic' => InteractiveTopic::EquationRoots, 'title' => 'Tenglamalar va ularning ildizlari'],
                3 => ['topic' => InteractiveTopic::LinearEquation, 'title' => 'Chiziqli tenglamalar va ularga keltiriladigan masalalar'],
            ]],
            ['part' => 'Algebra', 'title' => "Natural ko'rsatkichli daraja. Birhad va ko'phadlar", 'lessons' => [
                4 => ['topic' => InteractiveTopic::Powers, 'title' => "Natural ko'rsatkichli daraja va uning xossalari"],
                5 => ['topic' => InteractiveTopic::Monomials, 'title' => "Birhad va uning standart shakli. Birhadlarni ko'paytirish va darajaga ko'tarish"],
                6 => ['topic' => InteractiveTopic::PolynomialTiles, 'title' => "Ko'phad va uning standart shakli", 'start' => ['operation' => 'plus']],
                7 => ['topic' => InteractiveTopic::PolynomialTiles, 'title' => "Ko'phadlarni qo'shish va ayirish", 'start' => ['operation' => 'minus']],
                8 => ['topic' => InteractiveTopic::PolynomialProduct, 'title' => "Ko'phadni birhadga ko'paytirish va bo'lish", 'start' => ['kind' => 'mono']],
                9 => ['topic' => InteractiveTopic::PolynomialProduct, 'title' => "Ko'phadni ko'phadga ko'paytirish", 'start' => ['kind' => 'poly']],
            ]],
            ['part' => 'Algebra', 'title' => "Qisqa ko'paytirish formulalari", 'lessons' => [
                10 => ['topic' => InteractiveTopic::ShortMultiplication, 'title' => "Yig'indi va ayirmaning kvadrati", 'start' => ['formula' => 'sum']],
                11 => ['topic' => InteractiveTopic::ShortMultiplication, 'title' => 'Kvadratlar ayirmasi', 'start' => ['formula' => 'squares']],
                12 => ['topic' => InteractiveTopic::BinomialCube, 'title' => "Yig'indi va ayirmaning kubi"],
                13 => ['topic' => InteractiveTopic::CubeDifference, 'title' => "Kublar yig'indisi va kublar ayirmasi"],
                14 => ['topic' => InteractiveTopic::Factoring, 'title' => "Ko'phadni ko'paytuvchilarga ajratish usullari"],
            ]],
            ['part' => 'Algebra', 'title' => 'Chiziqli funksiya', 'lessons' => [
                15 => ['topic' => InteractiveTopic::FunctionMachine, 'title' => 'Funksiya tushunchasi. Aniqlanish va qiymatlar sohasi'],
                16 => ['topic' => InteractiveTopic::FunctionGraph, 'title' => "To'g'ri proporsionallik (y = kx) va uning grafigi", 'start' => ['kind' => 'linear', 'a' => 2, 'b' => 0]],
                17 => ['topic' => InteractiveTopic::FunctionGraph, 'title' => 'Chiziqli funksiya (y = kx + b) va uning grafigi', 'start' => ['kind' => 'linear', 'a' => 1, 'b' => 2]],
            ]],
            ['part' => 'Algebra', 'title' => 'Chiziqli tenglamalar sistemasi', 'lessons' => [
                18 => ['topic' => InteractiveTopic::TwoVariableEquation, 'title' => "Ikki noma'lumli chiziqli tenglama va uning grafigi"],
                19 => ['topic' => InteractiveTopic::EquationSystem, 'title' => "Ikki noma'lumli chiziqli tenglamalar sistemasi"],
                20 => ['topic' => InteractiveTopic::SystemMethods, 'title' => "Sistemani o'rniga qo'yish, qo'shish va grafik usullarda yechish"],
            ]],
            ['part' => 'Algebra', 'title' => 'Algebraik kasrlar', 'lessons' => [
                21 => ['topic' => InteractiveTopic::AlgebraicFractions, 'title' => 'Algebraik kasr va uni qisqartirish', 'start' => ['kind' => 'squares']],
                22 => ['topic' => InteractiveTopic::AlgebraicFractions, 'title' => "Algebraik kasrlarni qo'shish, ayirish, ko'paytirish va bo'lish", 'start' => ['kind' => 'common']],
                23 => ['topic' => InteractiveTopic::IdentityCheck, 'title' => 'Ratsional ifodalarni ayniy almashtirish'],
            ]],
            ['part' => 'Geometriya', 'title' => "Boshlang'ich geometrik ma'lumotlar", 'lessons' => [
                24 => ['topic' => InteractiveTopic::LineRayPlane, 'title' => "Nuqta, to'g'ri chiziq, kesma, nur, yarimtekislik", 'start' => ['figure' => 'plane']],
                25 => ['topic' => InteractiveTopic::Angles, 'title' => "Burchak. Qo'shni va vertikal burchaklar", 'start' => ['mode' => 'adjacent']],
                26 => ['topic' => InteractiveTopic::ParallelPerpendicular, 'title' => "Parallel va perpendikulyar to'g'ri chiziqlar", 'start' => ['kind' => 'perpendicular']],
            ]],
            ['part' => 'Geometriya', 'title' => 'Uchburchaklar', 'lessons' => [
                27 => ['topic' => InteractiveTopic::TriangleCenters, 'title' => 'Uchburchak va uning turlari. Mediana, bissektrisa, balandlik'],
                28 => ['topic' => InteractiveTopic::Congruence, 'title' => 'Uchburchaklar tengligining I, II va III alomatlari'],
                29 => ['topic' => InteractiveTopic::IsoscelesTriangle, 'title' => 'Teng yonli uchburchakning xossalari'],
            ]],
            ['part' => 'Geometriya', 'title' => "Parallel to'g'ri chiziqlar", 'lessons' => [
                30 => ['topic' => InteractiveTopic::ParallelLines, 'title' => "Ikkita to'g'ri chiziqni kesuvchi bilan kesishganda hosil bo'ladigan burchaklar", 'start' => ['tilt' => 0]],
                31 => ['topic' => InteractiveTopic::ParallelLines, 'title' => "To'g'ri chiziqlarning parallellik alomatlari va xossalari", 'start' => ['tilt' => 10]],
                32 => ['topic' => InteractiveTopic::Triangles, 'title' => "Uchburchak ichki burchaklarining yig'indisi. Tashqi burchak", 'start' => ['view' => 'angles']],
                33 => ['topic' => InteractiveTopic::RightTriangleCongruence, 'title' => "To'g'ri burchakli uchburchaklar tengligining alomatlari"],
                34 => ['topic' => InteractiveTopic::Triangles, 'title' => 'Uchburchak tomonlari va burchaklari orasidagi munosabatlar. Uchburchak tengsizligi', 'start' => ['view' => 'inequality']],
            ]],
            ['part' => 'Geometriya', 'title' => 'Aylana va yasash masalalari', 'lessons' => [
                35 => ['topic' => InteractiveTopic::CircleChord, 'title' => 'Aylana, vatar, urinma va uning xossalari'],
                36 => ['topic' => InteractiveTopic::InscribedCircles, 'title' => 'Uchburchakka ichki va tashqi chizilgan aylanalar'],
                37 => ['topic' => InteractiveTopic::Constructions, 'title' => "Sirkul va chizg'ich yordamida asosiy yasash masalalari"],
            ]],
        ],
        8 => [
            ['part' => 'Algebra', 'title' => 'Tengsizliklar', 'lessons' => [
                1 => ['topic' => InteractiveTopic::NumericInequality, 'title' => 'Sonli tengsizliklar va ularning xossalari'],
                2 => ['topic' => InteractiveTopic::NumberIntervals, 'title' => 'Sonli oraliqlar'],
                3 => ['topic' => InteractiveTopic::Inequalities, 'title' => "Bir noma'lumli chiziqli tengsizliklar va tengsizliklar sistemasi", 'start' => ['mode' => 'system']],
                4 => ['topic' => InteractiveTopic::ModulusFunction, 'title' => 'Modul qatnashgan sodda tenglama va tengsizliklar'],
            ]],
            ['part' => 'Algebra', 'title' => 'Kvadrat ildizlar', 'lessons' => [
                5 => ['topic' => InteractiveTopic::SquareRoot, 'title' => 'Kvadrat ildiz va arifmetik kvadrat ildiz', 'start' => ['mode' => 'square']],
                6 => ['topic' => InteractiveTopic::SquareRoot, 'title' => 'Ratsional va irratsional sonlar. Haqiqiy sonlar', 'start' => ['mode' => 'spiral']],
                7 => ['topic' => InteractiveTopic::RootProperties, 'title' => 'Arifmetik kvadrat ildizning xossalari'],
                8 => ['topic' => InteractiveTopic::RootFactor, 'title' => "Ko'paytuvchini ildiz belgisidan chiqarish va kiritish"],
                9 => ['topic' => InteractiveTopic::Rationalizing, 'title' => 'Kasr maxrajini irratsionallikdan qutqarish'],
                10 => ['topic' => InteractiveTopic::GraphTransforms, 'title' => 'y = √x funksiya va uning grafigi', 'start' => ['base' => 'root']],
            ]],
            ['part' => 'Algebra', 'title' => 'Kvadrat tenglamalar', 'lessons' => [
                11 => ['topic' => InteractiveTopic::QuadraticEquation, 'title' => 'Kvadrat tenglama. Chala kvadrat tenglamalar', 'start' => ['b' => 0, 'c' => -4]],
                12 => ['topic' => InteractiveTopic::QuadraticEquation, 'title' => 'Kvadrat tenglama ildizlari formulasi. Diskriminant'],
                13 => ['topic' => InteractiveTopic::VietaTheorem, 'title' => 'Viyet teoremasi va unga teskari teorema'],
                14 => ['topic' => InteractiveTopic::QuadraticFactoring, 'title' => "Kvadrat uchhadni ko'paytuvchilarga ajratish"],
                15 => ['topic' => InteractiveTopic::BiquadraticEquation, 'title' => 'Kvadrat tenglamaga keltiriladigan tenglamalar (bikvadrat, ratsional)'],
            ]],
            ['part' => 'Algebra', 'title' => 'Kvadratik funksiya va kvadrat tengsizliklar', 'lessons' => [
                16 => ['topic' => InteractiveTopic::ParabolaTransforms, 'title' => 'Kvadratik funksiya (y = ax² + bx + c) va uning grafigi (parabola)'],
                17 => ['topic' => InteractiveTopic::QuadraticInequality, 'title' => 'Kvadrat tengsizliklar. Intervallar usuli'],
            ]],
            ['part' => 'Geometriya', 'title' => "To'rtburchaklar", 'lessons' => [
                18 => ['topic' => InteractiveTopic::PolygonAngles, 'title' => "Ko'pburchak va uning burchaklari yig'indisi"],
                19 => ['topic' => InteractiveTopic::Quadrilaterals, 'title' => 'Parallelogramm, uning xossalari va alomatlari', 'start' => ['kind' => 'parallelogram']],
                20 => ['topic' => InteractiveTopic::Quadrilaterals, 'title' => "To'g'ri to'rtburchak, romb va kvadrat", 'start' => ['kind' => 'rhombus']],
                21 => ['topic' => InteractiveTopic::Midline, 'title' => "Fales teoremasi. Uchburchakning o'rta chizig'i", 'start' => ['top' => 0]],
                22 => ['topic' => InteractiveTopic::Midline, 'title' => "Trapetsiya va uning o'rta chizig'i", 'start' => ['top' => 5]],
            ]],
            ['part' => 'Geometriya', 'title' => 'Yuzalar va Pifagor teoremasi', 'lessons' => [
                23 => ['topic' => InteractiveTopic::HeronFormula, 'title' => "To'rtburchaklar va uchburchak yuzi (Geron formulasi)"],
                24 => ['topic' => InteractiveTopic::Pythagoras, 'title' => 'Pifagor teoremasi va unga teskari teorema'],
                25 => ['topic' => InteractiveTopic::TrigRatios, 'title' => "O'tkir burchakning sinusi, kosinusi, tangensi va kotangensi"],
            ]],
            ['part' => 'Geometriya', 'title' => "O'xshash uchburchaklar", 'lessons' => [
                26 => ['topic' => InteractiveTopic::Similarity, 'title' => 'Proporsional kesmalar', 'start' => ['mode' => 'thales']],
                27 => ['topic' => InteractiveTopic::SimilarTriangles, 'title' => "Uchburchaklar o'xshashligining I, II va III alomatlari"],
                28 => ['topic' => InteractiveTopic::SimilarAreas, 'title' => "O'xshash uchburchaklarning perimetrlari va yuzalari nisbati"],
                29 => ['topic' => InteractiveTopic::RightTriangleMetric, 'title' => "To'g'ri burchakli uchburchakdagi metrik munosabatlar"],
            ]],
            ['part' => 'Geometriya', 'title' => 'Aylana va vektorlar', 'lessons' => [
                30 => ['topic' => InteractiveTopic::CircleAngles, 'title' => 'Markaziy va ichki chizilgan burchaklar'],
                31 => ['topic' => InteractiveTopic::ChordProducts, 'title' => 'Aylanada vatarlar va kesuvchilarning xossalari'],
                32 => ['topic' => InteractiveTopic::Vectors, 'title' => 'Vektor tushunchasi. Vektorlar ustida amallar'],
                33 => ['topic' => InteractiveTopic::CircleEquation, 'title' => "Tekislikda koordinatalar usuli. Ikki nuqta orasidagi masofa. To'g'ri chiziq va aylana tenglamasi"],
            ]],
        ],
        9 => [
            ['part' => 'Algebra', 'title' => 'Funksiyalar va grafiklar', 'lessons' => [
                1 => ['topic' => InteractiveTopic::FunctionProperties, 'title' => "Funksiyaning xossalari (o'sish, kamayish, juftlik, toqlik, ekstremum)"],
                2 => ['topic' => InteractiveTopic::PowerFunction, 'title' => 'Darajali funksiyalar (y = xⁿ)'],
                3 => ['topic' => InteractiveTopic::Hyperbola, 'title' => 'Teskari proporsionallik (y = k/x) va giperbola'],
                4 => ['topic' => InteractiveTopic::NegativePowers, 'title' => "Butun ko'rsatkichli daraja va uning xossalari"],
                5 => ['topic' => InteractiveTopic::StandardForm, 'title' => 'Sonning standart shakli'],
            ]],
            ['part' => 'Algebra', 'title' => 'Progressiyalar', 'lessons' => [
                6 => ['topic' => InteractiveTopic::NumberSequences, 'title' => 'Sonli ketma-ketliklar'],
                7 => ['topic' => InteractiveTopic::Progressions, 'title' => "Arifmetik progressiya (n-had va dastlabki n ta had yig'indisi)", 'start' => ['kind' => 'arithmetic']],
                8 => ['topic' => InteractiveTopic::Progressions, 'title' => "Geometrik progressiya (n-had va dastlabki n ta had yig'indisi)", 'start' => ['kind' => 'geometric']],
                9 => ['topic' => InteractiveTopic::InfiniteProgression, 'title' => "Cheksiz kamayuvchi geometrik progressiya yig'indisi"],
            ]],
            ['part' => 'Algebra', 'title' => 'Trigonometriya asoslari', 'lessons' => [
                10 => ['topic' => InteractiveTopic::RadianMeasure, 'title' => "Burchakning radian o'lchovi"],
                11 => ['topic' => InteractiveTopic::UnitCircle, 'title' => 'Istalgan burchakning sinusi, kosinusi, tangensi va kotangensi'],
                12 => ['topic' => InteractiveTopic::TrigIdentity, 'title' => 'Asosiy trigonometrik ayniyatlar'],
                13 => ['topic' => InteractiveTopic::ReductionFormulas, 'title' => 'Keltirish formulalari'],
            ]],
            ['part' => 'Algebra', 'title' => 'Kombinatorika va ehtimollar nazariyasi', 'lessons' => [
                14 => ['topic' => InteractiveTopic::Sets, 'title' => "To'plamlar va ular ustida amallar"],
                15 => ['topic' => InteractiveTopic::Combinatorics, 'title' => "Kombinatorika: o'rin almashtirish, joylashtirish, guruhlash (P, A, C)"],
                16 => ['topic' => InteractiveTopic::Probability, 'title' => 'Ehtimollar nazariyasi elementlari. Tasodifiy hodisalar va ularning ehtimoli'],
            ]],
            ['part' => 'Geometriya', 'title' => 'Uchburchaklarni yechish', 'lessons' => [
                17 => ['topic' => InteractiveTopic::SineTheorem, 'title' => 'Sinuslar teoremasi'],
                18 => ['topic' => InteractiveTopic::CosineTheorem, 'title' => 'Kosinuslar teoremasi'],
                19 => ['topic' => InteractiveTopic::TriangleAreaFormulas, 'title' => "Uchburchak yuzining qo'shimcha formulalari (sinus, ichki va tashqi aylana radiuslari orqali)"],
            ]],
            ['part' => 'Geometriya', 'title' => "Muntazam ko'pburchaklar va doira", 'lessons' => [
                20 => ['topic' => InteractiveTopic::RegularPolygons, 'title' => "Muntazam ko'pburchaklar. Ichki va tashqi chizilgan aylanalar"],
                21 => ['topic' => InteractiveTopic::CircleMeasure, 'title' => 'Aylana uzunligi va yoy uzunligi', 'start' => ['mode' => 'roll']],
                22 => ['topic' => InteractiveTopic::CircleMeasure, 'title' => 'Doira, sektor va segment yuzi', 'start' => ['mode' => 'sector']],
            ]],
            ['part' => 'Geometriya', 'title' => 'Geometrik almashtirishlar va stereometriya elementlari', 'lessons' => [
                23 => ['topic' => InteractiveTopic::GeometricTransforms, 'title' => "Harakat: simmetriya (markaziy, o'q), parallel ko'chirish, burish", 'start' => ['kind' => 'axis']],
                24 => ['topic' => InteractiveTopic::GeometricTransforms, 'title' => 'Gomotetiya', 'start' => ['kind' => 'scale']],
                25 => ['topic' => InteractiveTopic::Solids, 'title' => 'Fazodagi sodda jismlar haqida dastlabki tushunchalar (prizma, piramida, silindr, konus, sfera)'],
            ]],
        ],
        10 => [
            ['part' => 'Algebra va analiz asoslari', 'title' => 'Ratsional va irratsional tenglama hamda tengsizliklar', 'lessons' => [
                1 => ['topic' => InteractiveTopic::NthRoot, 'title' => 'Haqiqiy sonlar va arifmetik ildizlar (n-darajali ildiz)'],
                2 => ['topic' => InteractiveTopic::RationalPowers, 'title' => "Ratsional ko'rsatkichli daraja va uning xossalari"],
                3 => ['topic' => InteractiveTopic::IrrationalEquation, 'title' => 'Irratsional tenglamalar va tengsizliklar'],
                4 => ['topic' => InteractiveTopic::HornerScheme, 'title' => 'Yuqori darajali tenglamalar. Bezu teoremasi va Gorner sxemasi'],
            ]],
            ['part' => 'Algebra va analiz asoslari', 'title' => "Ko'rsatkichli va logarifmik funksiyalar", 'lessons' => [
                5 => ['topic' => InteractiveTopic::ExponentialFunction, 'title' => "Ko'rsatkichli funksiya, uning xossalari va grafigi"],
                6 => ['topic' => InteractiveTopic::ExponentialEquation, 'title' => "Ko'rsatkichli tenglamalar va tengsizliklar"],
                7 => ['topic' => InteractiveTopic::LogarithmMeaning, 'title' => 'Logarifm tushunchasi va uning asosiy xossalari'],
                8 => ['topic' => InteractiveTopic::NaturalLogarithm, 'title' => "O'nli va natural logarifmlar"],
                9 => ['topic' => InteractiveTopic::LogarithmFunction, 'title' => 'Logarifmik funksiya, uning xossalari va grafigi'],
                10 => ['topic' => InteractiveTopic::LogarithmEquation, 'title' => 'Logarifmik tenglamalar va tengsizliklar'],
            ]],
            ['part' => 'Algebra va analiz asoslari', 'title' => 'Trigonometrik funksiyalar va formulalar', 'lessons' => [
                11 => ['topic' => InteractiveTopic::TrigGraphs, 'title' => 'Davriy funksiyalar. Trigonometrik funksiyalarning xossalari va grafiklari'],
                12 => ['topic' => InteractiveTopic::AdditionFormulas, 'title' => "Qo'shish formulalari"],
                13 => ['topic' => InteractiveTopic::DoubleAngle, 'title' => 'Ikkilangan va yarim burchak formulalari'],
                14 => ['topic' => InteractiveTopic::SumToProduct, 'title' => "Yig'indini ko'paytmaga va ko'paytmani yig'indiga aylantirish formulalari"],
                15 => ['topic' => InteractiveTopic::InverseTrig, 'title' => 'Teskari trigonometrik funksiyalar (arcsin, arccos, arctg, arcctg)'],
                16 => ['topic' => InteractiveTopic::TrigEquation, 'title' => 'Sodda va murakkab trigonometrik tenglamalar va tengsizliklar'],
            ]],
            ['part' => 'Geometriya', 'title' => 'Stereometriya aksiomalari', 'lessons' => [
                17 => ['topic' => InteractiveTopic::StereometryAxioms, 'title' => 'Stereometriya aksiomalari va ulardan kelib chiqadigan natijalar'],
            ]],
            ['part' => 'Geometriya', 'title' => "Fazoda to'g'ri chiziq va tekisliklarning parallelligi", 'lessons' => [
                18 => ['topic' => InteractiveTopic::SpaceLines, 'title' => "Fazoda to'g'ri chiziqlarning o'zaro joylashuvi (kesishuvchi, parallel, ayqash)"],
                19 => ['topic' => InteractiveTopic::LinePlane, 'title' => "To'g'ri chiziq va tekislikning parallelligi"],
                20 => ['topic' => InteractiveTopic::ParallelPlanes, 'title' => 'Tekisliklarning parallelligi. Parallel proyeksiyalash'],
            ]],
            ['part' => 'Geometriya', 'title' => "Fazoda to'g'ri chiziq va tekisliklarning perpendikulyarligi", 'lessons' => [
                21 => ['topic' => InteractiveTopic::LinePlanePerpendicular, 'title' => "To'g'ri chiziq va tekislikning perpendikulyarligi"],
                22 => ['topic' => InteractiveTopic::ThreePerpendiculars, 'title' => "Perpendikulyar va og'ma. Uch perpendikulyar haqidagi teorema"],
                23 => ['topic' => InteractiveTopic::SpacePlanes, 'title' => "To'g'ri chiziq va tekislik orasidagi burchak", 'start' => ['mode' => 'slant']],
                24 => ['topic' => InteractiveTopic::DihedralAngle, 'title' => 'Ikki yoqli burchak. Tekisliklarning perpendikulyarligi'],
            ]],
            ['part' => 'Geometriya', 'title' => 'Fazoda koordinatalar va vektorlar', 'lessons' => [
                25 => ['topic' => InteractiveTopic::SpaceCoordinates, 'title' => "Fazoda to'g'ri burchakli koordinatalar sistemasi"],
                26 => ['topic' => InteractiveTopic::SpaceCoordinates, 'title' => 'Fazoda vektorlar va ular ustida amallar', 'start' => ['x' => 2, 'y' => 4, 'z' => 3]],
                27 => ['topic' => InteractiveTopic::DotProduct, 'title' => "Vektorlarning skalyar ko'paytmasi"],
                28 => ['topic' => InteractiveTopic::PlaneEquation, 'title' => "Tekislik va to'g'ri chiziq tenglamasi. Nuqtadan tekislikkacha masofa"],
            ]],
        ],
        11 => [
            ['part' => 'Algebra va analiz asoslari', 'title' => 'Limit va uzluksizlik', 'lessons' => [
                1 => ['topic' => InteractiveTopic::SequenceLimit, 'title' => 'Sonli ketma-ketlik limiti'],
                2 => ['topic' => InteractiveTopic::FunctionLimit, 'title' => 'Funksiya limiti. Ajoyib limitlar'],
                3 => ['topic' => InteractiveTopic::FunctionContinuity, 'title' => 'Funksiyaning uzluksizligi'],
            ]],
            ['part' => 'Algebra va analiz asoslari', 'title' => 'Hosila va uning tatbiqlari', 'lessons' => [
                4 => ['topic' => InteractiveTopic::Derivative, 'title' => "Hosila tushunchasi. Hosilaning geometrik va mexanik ma'nosi", 'start' => ['h' => 1]],
                5 => ['topic' => InteractiveTopic::DerivativeTable, 'title' => 'Elementar funksiyalarning hosilalari'],
                6 => ['topic' => InteractiveTopic::DerivativeRules, 'title' => "Yig'indi, ko'paytma, bo'linma va murakkab funksiyaning hosilasi"],
                7 => ['topic' => InteractiveTopic::Derivative, 'title' => 'Urinma tenglamasi', 'start' => ['h' => 0]],
                8 => ['topic' => InteractiveTopic::FunctionStudy, 'title' => "Funksiyani hosila yordamida tekshirish (o'sish-kamayish, ekstremum nuqtalari)"],
                9 => ['topic' => InteractiveTopic::SegmentExtremes, 'title' => 'Funksiyaning kesmadagi eng katta va eng kichik qiymatlari'],
                10 => ['topic' => InteractiveTopic::Extremum, 'title' => 'Optimallashtirishga doir amaliy masalalar'],
            ]],
            ['part' => 'Algebra va analiz asoslari', 'title' => "Boshlang'ich funksiya va integral", 'lessons' => [
                11 => ['topic' => InteractiveTopic::Antiderivative, 'title' => "Boshlang'ich funksiya va noaniq integral"],
                12 => ['topic' => InteractiveTopic::IntegralRules, 'title' => 'Integrallash qoidalari va jadvali'],
                13 => ['topic' => InteractiveTopic::Integral, 'title' => 'Aniq integral. Nyuton-Leybnis formulasi'],
                14 => ['topic' => InteractiveTopic::CurveArea, 'title' => 'Egri chiziqli trapetsiya yuzi. Aniq integralning geometrik tatbiqlari'],
            ]],
            ['part' => 'Algebra va analiz asoslari', 'title' => 'Kompleks sonlar va ehtimollar nazariyasi', 'lessons' => [
                15 => ['topic' => InteractiveTopic::ComplexNumbers, 'title' => 'Kompleks sonlar va ular ustida amallar'],
                16 => ['topic' => InteractiveTopic::BinomialTheorem, 'title' => 'Kombinatorika. Nyuton binomi'],
                17 => ['topic' => InteractiveTopic::Statistics, 'title' => 'Ehtimollar nazariyasi va matematik statistika elementlari'],
            ]],
            ['part' => 'Geometriya', 'title' => "Ko'pyoqlar", 'lessons' => [
                18 => ['topic' => InteractiveTopic::PrismTypes, 'title' => "Prizma: to'g'ri, og'ma va muntazam prizmalar. Sirt yuzi"],
                19 => ['topic' => InteractiveTopic::BoxDiagonal, 'title' => 'Parallelepiped va kub'],
                20 => ['topic' => InteractiveTopic::TruncatedPyramid, 'title' => 'Piramida va muntazam piramida. Kesik piramida. Sirt yuzi', 'start' => ['n' => 4]],
                21 => ['topic' => InteractiveTopic::PlatonicSolids, 'title' => "Muntazam ko'pyoqlar (tetraedr, geksaedr, oktaedr, dodekaedr, ikosaedr)"],
            ]],
            ['part' => 'Geometriya', 'title' => 'Aylanish jismlari', 'lessons' => [
                22 => ['topic' => InteractiveTopic::SurfaceUnroll, 'title' => 'Silindr va uning sirt yuzi', 'start' => ['shape' => 'cylinder']],
                23 => ['topic' => InteractiveTopic::SurfaceUnroll, 'title' => 'Konus va kesik konus. Ularning sirt yuzlari', 'start' => ['shape' => 'cone']],
                24 => ['topic' => InteractiveTopic::SphereTangent, 'title' => 'Sfera va shar. Sfera tenglamasi. Sferaga urinma tekislik'],
            ]],
            ['part' => 'Geometriya', 'title' => 'Jismlarning hajmlari', 'lessons' => [
                25 => ['topic' => InteractiveTopic::PrismVolume, 'title' => 'Prizma va parallelepiped hajmi'],
                26 => ['topic' => InteractiveTopic::PyramidVolume, 'title' => 'Piramida va kesik piramida hajmi'],
                27 => ['topic' => InteractiveTopic::Revolution, 'title' => 'Silindr hajmi', 'start' => ['shape' => 'cylinder']],
                28 => ['topic' => InteractiveTopic::Revolution, 'title' => 'Konus va kesik konus hajmi', 'start' => ['shape' => 'cone']],
                29 => ['topic' => InteractiveTopic::SphereParts, 'title' => 'Shar va uning qismlari (segment, sektor) hajmi. Sfera yuzi'],
            ]],
        ],
    ];
}

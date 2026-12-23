<?php

namespace App\Enums;

/**
 * "Interaktiv mavzular" bo'limidagi animatsiyalar. Yangi mavzu qo'shish uchun shu yerga
 * case, App\Support\InteractiveLabs'ga sozlamalari va public/js/interactive/labs ichiga
 * qiymati bilan bir xil nomli modul qo'shiladi.
 */
enum InteractiveTopic: string
{
    case PeriodicTable = 'davriy-jadval';
    case Pendulum = 'mayatnik';
    case Projectile = 'otilgan-jism';
    case Circuit = 'elektr-zanjiri';
    case Lens = 'linzalar';
    case FunctionGraph = 'funksiya-grafigi';
    case Solids = 'geometrik-jismlar';
    case UnitCircle = 'trigonometrik-aylana';
    case Cell = 'hujayra';
    case Dna = 'dnk';
    case Heart = 'yurak';
    case SolarSystem = 'quyosh-sistemasi';
    case Seasons = 'yil-fasllari';
    case Volcano = 'vulqon';
    case ChemicalBond = 'kimyoviy-boglanish';
    case CrystalLattice = 'kristall-panjaralar';
    case ReactionRate = 'reaksiya-tezligi';
    case Electrolysis = 'elektroliz';
    case Neutralization = 'neytrallanish';
    case GasLaws = 'gaz-qonunlari';
    case InclinedPlane = 'qiya-tekislik';
    case Waves = 'tolqinlar';
    case Induction = 'elektromagnit-induksiya';
    case Pythagoras = 'pifagor-teoremasi';
    case Vectors = 'vektorlar';
    case Derivative = 'hosila';
    case Probability = 'ehtimollik';
    case Photosynthesis = 'fotosintez';
    case CellDivision = 'hujayra-bolinishi';
    case Mendel = 'mendel-qonunlari';
    case Digestion = 'ovqat-hazm-qilish';
    case AralSea = 'orol-dengizi';
    case Climate = 'ozbekiston-iqlimi';
    case Atmosphere = 'atmosfera';
    case Plates = 'litosfera-plitalari';
    case MassConservation = 'massa-saqlanishi';
    case OrganicMolecules = 'organik-molekulalar';
    case Buoyancy = 'arximed-kuchi';
    case Refraction = 'yoruglik-sinishi';
    case Triangles = 'uchburchaklar';
    case Integral = 'integral';
    case Silkworm = 'ipak-qurti';
    case Ecosystem = 'ekosistema';
    case Coordinates = 'geografik-koordinatalar';
    case WaterCycle = 'suv-aylanishi';

    public function label(): string
    {
        return match ($this) {
            self::PeriodicTable => __('Davriy jadval'),
            self::Pendulum => __('Matematik mayatnik'),
            self::Projectile => __('Burchak ostida otilgan jism'),
            self::Circuit => __('Elektr zanjiri'),
            self::Lens => __('Linzalar'),
            self::FunctionGraph => __('Funksiya grafigi'),
            self::Solids => __('Geometrik jismlar'),
            self::UnitCircle => __('Trigonometrik aylana'),
            self::Cell => __('Hujayra tuzilishi'),
            self::Dna => __('DNK molekulasi'),
            self::Heart => __('Yurak ishlashi'),
            self::SolarSystem => __('Quyosh sistemasi'),
            self::Seasons => __('Yil fasllari'),
            self::Volcano => __('Vulqon'),
            self::ChemicalBond => __("Kimyoviy bog'lanish"),
            self::CrystalLattice => __('Kristall panjaralar'),
            self::ReactionRate => __('Reaksiya tezligi'),
            self::Electrolysis => __('Elektroliz'),
            self::Neutralization => __('Neytrallanish va pH'),
            self::GasLaws => __('Gaz qonunlari'),
            self::InclinedPlane => __('Qiya tekislik'),
            self::Waves => __("To'lqinlar va tovush"),
            self::Induction => __('Elektromagnit induksiya'),
            self::Pythagoras => __('Pifagor teoremasi'),
            self::Vectors => __('Vektorlar'),
            self::Derivative => __('Hosila va urinma'),
            self::Probability => __('Ehtimollik'),
            self::Photosynthesis => __('Fotosintez'),
            self::CellDivision => __("Hujayra bo'linishi"),
            self::Mendel => __('Mendel qonunlari'),
            self::Digestion => __('Ovqat hazm qilish'),
            self::AralSea => __('Orol dengizi'),
            self::Climate => __("O'zbekiston iqlimi"),
            self::Atmosphere => __('Atmosfera tuzilishi'),
            self::Plates => __('Litosfera plitalari'),
            self::MassConservation => __('Kimyoviy tenglamalar'),
            self::OrganicMolecules => __('Organik molekulalar'),
            self::Buoyancy => __('Arximed kuchi'),
            self::Refraction => __("Yorug'likning sinishi"),
            self::Triangles => __('Uchburchaklar'),
            self::Integral => __('Aniq integral'),
            self::Silkworm => __('Ipak qurtining rivojlanishi'),
            self::Ecosystem => __('Ekosistema va oziq zanjiri'),
            self::Coordinates => __('Geografik koordinatalar'),
            self::WaterCycle => __('Suvning tabiatda aylanishi'),
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::PeriodicTable => __('118 ta element: atomning 3D modeli, xossalari va animatsiyali reaksiyalari.'),
            self::Pendulum => __("Ip uzunligi va tortishish kuchini o'zgartirib, tebranish davrini kuzating."),
            self::Projectile => __('Tezlik va burchakni tanlab oting, uchish uzoqligini solishtiring.'),
            self::Circuit => __("Ketma-ket va parallel ulash, Om qonuni, lampalar yorug'ligi."),
            self::Lens => __("Yig'uvchi va sochuvchi linzada nurlar yo'li va tasvir hosil bo'lishi."),
            self::FunctionGraph => __("Koeffitsiyentlarni suring va grafik qanday o'zgarishini ko'ring."),
            self::Solids => __("Kub, silindr, konus, shar va piramida: hajmi va to'la sirti."),
            self::UnitCircle => __('Burchakni aylantiring: sinus, kosinus va tangens qayerdan kelib chiqadi.'),
            self::Cell => __("Hayvon va o'simlik hujayrasining 3D modeli, organoidlar vazifasi."),
            self::Dna => __("Qo'sh spiral, juft asoslar va zanjirlarning ajralishi."),
            self::Heart => __("Yurak bo'lmalari, klapanlar va qon aylanish yo'li."),
            self::SolarSystem => __("Sakkiz sayyoraning harakati va asosiy ma'lumotlari."),
            self::Seasons => __("Yer o'qining qiyaligi fasllarni va kun uzunligini qanday o'zgartiradi."),
            self::Volcano => __("Vulqon tuzilishi va otilish turi nimaga bog'liqligi."),
            self::ChemicalBond => __("Kovalent, ionli va metall bog'lanishda elektronlar qanday joylashadi."),
            self::CrystalLattice => __('Osh tuzi, olmos, grafit, quruq muz va temirning ichki tuzilishi.'),
            self::ReactionRate => __('Harorat, konsentratsiya va katalizator reaksiyani qanday tezlashtiradi.'),
            self::Electrolysis => __("Eritmadan tok o'tganda katod va anodda nima ajraladi."),
            self::Neutralization => __("Kislotaga ishqor tomizing: indikator rangi va pH qanday o'zgaradi."),
            self::GasLaws => __('Izotermik, izobarik va izoxorik jarayonlar porshenli idishda.'),
            self::InclinedPlane => __("Jismga ta'sir qiluvchi kuchlar, ishqalanish va tezlanish."),
            self::Waves => __("Ko'ndalang va bo'ylama to'lqin, chastota va to'lqin uzunligi."),
            self::Induction => __("Magnitni g'altakka kiriting: tok qanday hosil bo'ladi."),
            self::Pythagoras => __('Tomonlardagi kvadratlar va harakatli isbot.'),
            self::Vectors => __("Vektorlarni qo'shish, ayirish va ular orasidagi burchak."),
            self::Derivative => __("Kesuvchi urinmaga aylanadi: hosilaning geometrik ma'nosi."),
            self::Probability => __('Tanga va kubik tashlab, chastotani nazariya bilan solishtiring.'),
            self::Photosynthesis => __("Yorug'lik, CO₂ va harorat o'simlikka qanday ta'sir qiladi."),
            self::CellDivision => __('Mitoz va meyoz bosqichma-bosqich.'),
            self::Mendel => __("No'xatlarni chatishtiring va avlod belgilarini oldindan ayting."),
            self::Digestion => __("Luqmaning yo'li, a'zolar vazifasi va fermentlar."),
            self::AralSea => __('1960-yildan 2018-yilgacha dengiz qanday qurigani.'),
            self::Climate => __("Beshta shaharning harorati va yog'in miqdori oylar bo'yicha."),
            self::Atmosphere => __("Zond bilan 120 km ga ko'tariling: harorat va bosim qanday o'zgaradi."),
            self::Plates => __("Tog'lar, vulqonlar va zilzilalar plitalar chegarasida paydo bo'ladi."),
            self::MassConservation => __('Koeffitsiyentlarni tanlang: atomlar va massa ikki tomonda tengmi?'),
            self::OrganicMolecules => __('Metan, etilen, benzol, spirt va izomerlarning 3D modellari.'),
            self::Buoyancy => __("Jism suzadimi yoki cho'kadimi: zichlik va itaruvchi kuch."),
            self::Refraction => __("Sinish, to'la ichki qaytish va prizmada ranglarga ajralish."),
            self::Triangles => __("Burchaklar yig'indisi isboti va uchburchak tengsizligi."),
            self::Integral => __("Egri chiziq ostidagi yuzani to'rtburchaklar bilan hisoblang."),
            self::Silkworm => __("Tuxumdan kapalakkacha: to'liq o'zgarish bilan rivojlanish."),
            self::Ecosystem => __("Quyonlar va bo'rilar soni bir-biriga qanday bog'liq."),
            self::Coordinates => __('Globusda kenglik va uzunlikni toping, quyosh vaqtini hisoblang.'),
            self::WaterCycle => __("Bug'lanish, yog'in, daryo va yer osti suvlari."),
        };
    }

    public function science(): string
    {
        return match ($this) {
            self::PeriodicTable, self::ChemicalBond, self::CrystalLattice, self::ReactionRate, self::Electrolysis, self::Neutralization, self::MassConservation, self::OrganicMolecules => __('Kimyo'),
            self::Pendulum, self::Projectile, self::Circuit, self::Lens, self::GasLaws, self::InclinedPlane, self::Waves, self::Induction, self::Buoyancy, self::Refraction => __('Fizika'),
            self::FunctionGraph, self::Solids, self::UnitCircle, self::Pythagoras, self::Vectors, self::Derivative, self::Probability, self::Triangles, self::Integral => __('Matematika'),
            self::Cell, self::Dna, self::Heart, self::Photosynthesis, self::CellDivision, self::Mendel, self::Digestion, self::Silkworm, self::Ecosystem => __('Biologiya'),
            self::SolarSystem, self::Seasons, self::Volcano, self::AralSea, self::Climate, self::Atmosphere, self::Plates, self::Coordinates, self::WaterCycle => __('Geografiya'),
        };
    }

    /**
     * Mavzu o'tiladigan sinflar (umumta'lim maktablari mavzular ro'yxati bo'yicha).
     *
     * @return list<int>
     */
    public function grades(): array
    {
        return match ($this) {
            self::Seasons, self::Volcano, self::Atmosphere, self::Plates, self::MassConservation, self::Buoyancy, self::Triangles, self::Coordinates, self::WaterCycle => [7],
            self::FunctionGraph => [7, 8, 9, 10],
            self::Cell, self::InclinedPlane, self::Photosynthesis => [7, 10],
            self::SolarSystem => [7, 11],
            self::PeriodicTable, self::ChemicalBond, self::CrystalLattice, self::Pythagoras, self::AralSea, self::Climate, self::Silkworm => [8],
            self::ReactionRate, self::Electrolysis, self::Neutralization => [8, 10],
            self::Circuit, self::Induction => [8, 11],
            self::Pendulum, self::Lens, self::Heart, self::Waves, self::Digestion => [9],
            self::UnitCircle => [9, 10],
            self::Vectors, self::Probability, self::OrganicMolecules, self::Refraction => [9, 11],
            self::Projectile, self::Dna, self::GasLaws, self::CellDivision => [10],
            self::Solids => [10, 11],
            self::Derivative, self::Mendel, self::Integral, self::Ecosystem => [11],
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::PeriodicTable => 'bi-grid-3x3-gap-fill',
            self::Pendulum => 'bi-stopwatch',
            self::Projectile => 'bi-bullseye',
            self::Circuit => 'bi-lightbulb',
            self::Lens => 'bi-eyeglasses',
            self::FunctionGraph => 'bi-graph-up',
            self::Solids => 'bi-box',
            self::UnitCircle => 'bi-compass',
            self::Cell => 'bi-record-circle',
            self::Dna => 'bi-link-45deg',
            self::Heart => 'bi-heart-pulse',
            self::SolarSystem => 'bi-sun',
            self::Seasons => 'bi-globe-americas',
            self::Volcano => 'bi-fire',
            self::ChemicalBond => 'bi-link',
            self::CrystalLattice => 'bi-gem',
            self::ReactionRate => 'bi-speedometer2',
            self::Electrolysis => 'bi-battery-charging',
            self::Neutralization => 'bi-droplet-half',
            self::GasLaws => 'bi-thermometer-half',
            self::InclinedPlane => 'bi-triangle',
            self::Waves => 'bi-soundwave',
            self::Induction => 'bi-magnet',
            self::Pythagoras => 'bi-rulers',
            self::Vectors => 'bi-arrow-up-right',
            self::Derivative => 'bi-graph-up-arrow',
            self::Probability => 'bi-dice-5',
            self::Photosynthesis => 'bi-flower1',
            self::CellDivision => 'bi-circle-half',
            self::Mendel => 'bi-grid',
            self::Digestion => 'bi-cup-hot',
            self::AralSea => 'bi-water',
            self::Climate => 'bi-cloud-sun',
            self::Atmosphere => 'bi-layers',
            self::Plates => 'bi-chevron-double-right',
            self::MassConservation => 'bi-sliders',
            self::OrganicMolecules => 'bi-hexagon',
            self::Buoyancy => 'bi-life-preserver',
            self::Refraction => 'bi-rainbow',
            self::Triangles => 'bi-triangle-half',
            self::Integral => 'bi-bar-chart-steps',
            self::Silkworm => 'bi-egg',
            self::Ecosystem => 'bi-diagram-3',
            self::Coordinates => 'bi-geo-alt',
            self::WaterCycle => 'bi-cloud-rain',
        };
    }

    public function is3d(): bool
    {
        return in_array($this, [self::PeriodicTable, self::Solids, self::Cell, self::Dna, self::SolarSystem, self::Seasons, self::CrystalLattice, self::OrganicMolecules, self::Coordinates], true);
    }

    public function view(): string
    {
        return match ($this) {
            self::PeriodicTable => 'interactive.topics.periodic-table',
            default => 'interactive.topics.lab',
        };
    }
}

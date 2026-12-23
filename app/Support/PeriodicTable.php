<?php

namespace App\Support;

/**
 * Davriy jadval ma'lumotlari: elementlar, elektron qobiqlari va asosiy reaksiyalar.
 *
 * Harorat Selsiyda. Qaynash haroratidagi "s" belgisi moddaning sublimatsiyalanishini
 * (suyuqlanmasdan bug'lanishini) bildiradi. Bo'sh maydon — ishonchli ma'lumot yo'q.
 */
class PeriodicTable
{
    /** Tartib raqami|belgi|nomi|atom massasi|turkum|elektrmanfiylik|suyuqlanish|qaynash|oksidlanish darajalari|qo'llanilishi */
    private const ROWS = <<<'ROWS'
1|H|Vodorod|1.008|nonmetal|2.20|-259.2|-252.9|+1, -1|Ammiak ishlab chiqarish, raketa yoqilg'isi, vodorodli avtomobillar.
2|He|Geliy|4.0026|noble||-272.2|-268.9|0|Havo sharlari, MRT apparatlarini sovitish, payvandlashda himoya gazi.
3|Li|Litiy|6.94|alkali|0.98|180.5|1342|+1|Telefon va elektromobil akkumulyatorlari, yengil qotishmalar.
4|Be|Berilliy|9.0122|alkaline|1.57|1287|2470|+2|Rentgen trubkalari oynasi, aerokosmik qotishmalar.
5|B|Bor|10.81|metalloid|2.04|2076|3927|+3|Issiqqa chidamli shisha, bura, yarimo'tkazgichlar.
6|C|Uglerod|12.011|nonmetal|2.55||s3642|+4, +2, -4|Tirik organizmlar asosi; olmos, grafit, ko'mir, po'lat.
7|N|Azot|14.007|nonmetal|3.04|-210.0|-195.8|-3, +1, +2, +3, +4, +5|Havoning 78 foizi; o'g'itlar, ammiak, sovitish.
8|O|Kislorod|15.999|nonmetal|3.44|-218.8|-183.0|-2, -1|Nafas olish, yonish, tibbiyot, metallurgiya.
9|F|Ftor|18.998|halogen|3.98|-219.7|-188.1|-1|Tish pastasi (ftoridlar), teflon, sovitkichlar.
10|Ne|Neon|20.180|noble||-248.6|-246.0|0|Reklama yoritkichlari, lazerlar.
11|Na|Natriy|22.990|alkali|0.93|97.8|883|+1|Osh tuzi, soda, sovun, ko'cha chiroqlari.
12|Mg|Magniy|24.305|alkaline|1.31|650|1090|+2|Yengil qotishmalar, mash'alalar; xlorofill tarkibida bor.
13|Al|Alyuminiy|26.982|post|1.61|660.3|2470|+3|Samolyotlar, idishlar, simlar, folga.
14|Si|Kremniy|28.085|metalloid|1.90|1414|3265|+4, -4|Mikrochiplar, quyosh panellari, shisha.
15|P|Fosfor|30.974|nonmetal|2.19|44.2|280.5|-3, +3, +5|O'g'itlar, gugurt; suyak va DNK tarkibida bor.
16|S|Oltingugurt|32.06|nonmetal|2.58|115.2|444.6|-2, +4, +6|Sulfat kislota, rezina, dori vositalari.
17|Cl|Xlor|35.45|halogen|3.16|-101.5|-34.0|-1, +1, +3, +5, +7|Suvni zararsizlantirish, PVX plastmassa, osh tuzi.
18|Ar|Argon|39.95|noble||-189.3|-185.8|0|Payvandlashda himoya gazi, lampalar.
19|K|Kaliy|39.098|alkali|0.82|63.5|759|+1|Kaliyli o'g'itlar; nerv va mushak ishida muhim.
20|Ca|Kalsiy|40.078|alkaline|1.00|842|1484|+2|Suyak va tishlar, sement, ohak, bo'r.
21|Sc|Skandiy|44.956|transition|1.36|1541|2836|+3|Mustahkam alyuminiy qotishmalari, stadion chiroqlari.
22|Ti|Titan|47.867|transition|1.54|1668|3287|+2, +3, +4|Samolyotlar, tibbiy implantlar, oq bo'yoq.
23|V|Vanadiy|50.942|transition|1.63|1910|3407|+2, +3, +4, +5|Mustahkam po'lat, katalizatorlar.
24|Cr|Xrom|51.996|transition|1.66|1907|2671|+2, +3, +6|Zanglamas po'lat, yaltiroq qoplama, bo'yoqlar.
25|Mn|Marganes|54.938|transition|1.55|1246|2061|+2, +3, +4, +6, +7|Po'lat, batareykalar, kaliy permanganat.
26|Fe|Temir|55.845|transition|1.83|1538|2861|+2, +3|Po'lat va cho'yan; qondagi gemoglobin tarkibida bor.
27|Co|Kobalt|58.933|transition|1.88|1495|2927|+2, +3|Akkumulyatorlar, magnitlar, ko'k bo'yoq; B12 vitamini.
28|Ni|Nikel|58.693|transition|1.91|1455|2730|+2, +3|Tangalar, zanglamas po'lat, akkumulyatorlar.
29|Cu|Mis|63.546|transition|1.90|1084.6|2562|+1, +2|Elektr simlari, quvurlar, bronza va latun.
30|Zn|Rux|65.38|transition|1.65|419.5|907|+2|Po'latni zangdan himoyalash, batareykalar, latun.
31|Ga|Galliy|69.723|post|1.81|29.8|2400|+3|Yorug'lik diodlari, yarimo'tkazgichlar. Kaftda erib ketadi.
32|Ge|Germaniy|72.630|metalloid|2.01|938.3|2833|+2, +4|Optik tola, infraqizil linzalar, yarimo'tkazgichlar.
33|As|Mishyak|74.922|metalloid|2.18||s615|-3, +3, +5|Yarimo'tkazgichlar, qotishmalar. Birikmalari zaharli.
34|Se|Selen|78.971|nonmetal|2.55|221|685|-2, +4, +6|Shisha sanoati, fotoelementlar; organizmga oz miqdorda kerak.
35|Br|Brom|79.904|halogen|2.96|-7.2|58.8|-1, +1, +5|Yong'inga chidamli materiallar, dorilar. Suyuq nometall.
36|Kr|Kripton|83.798|noble|3.00|-157.4|-153.4|0, +2|Yoritkichlar, energiya tejovchi derazalar.
37|Rb|Rubidiy|85.468|alkali|0.82|39.3|688|+1|Atom soatlari, fotoelementlar.
38|Sr|Stronsiy|87.62|alkaline|0.95|777|1377|+2|Qizil rangli mushaklar, magnitlar.
39|Y|Ittriy|88.906|transition|1.22|1522|3345|+3|Yorug'lik diodlari, lazerlar, o'ta o'tkazgichlar.
40|Zr|Sirkoniy|91.224|transition|1.33|1855|4377|+4|Yadro reaktorlari, tish koronkalari, keramika.
41|Nb|Niobiy|92.906|transition|1.6|2477|4744|+3, +5|O'ta o'tkazuvchi magnitlar, mustahkam po'lat.
42|Mo|Molibden|95.95|transition|2.16|2623|4639|+4, +6|Issiqqa chidamli po'lat, surkov moddalari.
43|Tc|Texnetsiy|[97]|transition|1.9|2157|4265|+4, +7|Tibbiy tashxis. Sun'iy olingan birinchi element.
44|Ru|Ruteniy|101.07|transition|2.2|2334|4150|+3, +4, +8|Katalizatorlar, elektr kontaktlar.
45|Rh|Rodiy|102.91|transition|2.28|1964|3695|+3|Avtomobil katalizatorlari, zargarlik qoplamasi.
46|Pd|Palladiy|106.42|transition|2.20|1554.9|2963|+2, +4|Katalizatorlar, elektronika, zargarlik.
47|Ag|Kumush|107.87|transition|1.93|961.8|2162|+1|Zargarlik, elektr kontaktlar, ko'zgular.
48|Cd|Kadmiy|112.41|transition|1.69|321.1|767|+2|Akkumulyatorlar, sariq pigmentlar. Zaharli.
49|In|Indiy|114.82|post|1.78|156.6|2072|+3|Sensorli ekranlar, suyuq kristalli displeylar.
50|Sn|Qalay|118.71|post|1.96|231.9|2602|+2, +4|Kavsharlash, bronza, konserva idishlari qoplamasi.
51|Sb|Surma|121.76|metalloid|2.05|630.6|1587|-3, +3, +5|Akkumulyatorlar, yong'inga chidamli materiallar.
52|Te|Tellur|127.60|metalloid|2.1|449.5|988|-2, +4, +6|Quyosh panellari, termoelektrik qurilmalar.
53|I|Yod|126.90|halogen|2.66|113.7|184.3|-1, +1, +5, +7|Yod eritmasi, qalqonsimon bez gormonlari, yodlangan tuz.
54|Xe|Ksenon|131.29|noble|2.60|-111.8|-108.1|0, +2, +4, +6|Avtomobil chiroqlari, kosmik dvigatellar, narkoz.
55|Cs|Seziy|132.91|alkali|0.79|28.5|671|+1|Atom soatlari: soniya seziy atomi bo'yicha o'lchanadi.
56|Ba|Bariy|137.33|alkaline|0.89|727|1845|+2|Oshqozon rentgeni (BaSO4), yashil mushaklar.
57|La|Lantan|138.91|lanthanide|1.10|920|3464|+3|Kamera linzalari, gibrid avtomobil batareyalari.
58|Ce|Seriy|140.12|lanthanide|1.12|795|3443|+3, +4|Zajigalka toshi, avtomobil katalizatorlari.
59|Pr|Prazeodim|140.91|lanthanide|1.13|935|3520|+3|Kuchli magnitlar, sariq-yashil shisha.
60|Nd|Neodim|144.24|lanthanide|1.14|1024|3074|+3|Eng kuchli doimiy magnitlar, quloqchinlar, lazerlar.
61|Pm|Prometiy|[145]|lanthanide||1042|3000|+3|Yadro batareyalari. Radioaktiv.
62|Sm|Samariy|150.36|lanthanide|1.17|1072|1794|+2, +3|Issiqqa chidamli magnitlar, dorilar.
63|Eu|Yevropiy|151.96|lanthanide||826|1529|+2, +3|Ekranlardagi qizil rang, pullarni himoyalash belgilari.
64|Gd|Gadoliniy|157.25|lanthanide|1.20|1312|3273|+3|MRT tekshiruvida kontrast modda.
65|Tb|Terbiy|158.93|lanthanide||1356|3230|+3, +4|Ekranlardagi yashil rang, magnitli qotishmalar.
66|Dy|Disproziy|162.50|lanthanide|1.22|1407|2567|+3|Elektromobil dvigatellari magnitlari.
67|Ho|Golmiy|164.93|lanthanide|1.23|1461|2720|+3|Tibbiy lazerlar, kuchli magnitlar.
68|Er|Erbiy|167.26|lanthanide|1.24|1529|2868|+3|Optik tolali aloqa kuchaytirgichlari, pushti shisha.
69|Tm|Tuliy|168.93|lanthanide|1.25|1545|1950|+3|Ko'chma rentgen apparatlari, lazerlar.
70|Yb|Itterbiy|173.05|lanthanide||824|1196|+2, +3|Atom soatlari, lazerlar.
71|Lu|Lyutetsiy|174.97|lanthanide|1.27|1652|3402|+3|PET-tomografiya, saraton davosi.
72|Hf|Gafniy|178.49|transition|1.3|2233|4603|+4|Yadro reaktori sterjenlari, mikrochiplar.
73|Ta|Tantal|180.95|transition|1.5|3017|5458|+5|Telefon kondensatorlari, tibbiy implantlar.
74|W|Volfram|183.84|transition|2.36|3422|5555|+4, +6|Eng qiyin eriydigan metall: lampa tolasi, parma uchlari.
75|Re|Reniy|186.21|transition|1.9|3186|5596|+4, +7|Samolyot dvigatellari, katalizatorlar.
76|Os|Osmiy|190.23|transition|2.2|3033|5012|+4, +8|Eng zich metall; ruchka uchlari, katalizatorlar.
77|Ir|Iridiy|192.22|transition|2.20|2446|4428|+3, +4|Uchqun shamlari, korroziyaga juda chidamli qotishmalar.
78|Pt|Platina|195.08|transition|2.28|1768.3|3825|+2, +4|Katalizatorlar, zargarlik, saratonga qarshi dorilar.
79|Au|Oltin|196.97|transition|2.54|1064.2|2856|+1, +3|Zargarlik, elektronika kontaktlari, oltin zaxiralari.
80|Hg|Simob|200.59|transition|2.00|-38.8|356.7|+1, +2|Termometrlar, lampalar. Suyuq metall, bug'i zaharli.
81|Tl|Talliy|204.38|post|1.62|304|1473|+1, +3|Infraqizil optika. Juda zaharli.
82|Pb|Qo'rg'oshin|207.2|post|2.33|327.5|1749|+2, +4|Avtomobil akkumulyatori, radiatsiyadan himoya. Zaharli.
83|Bi|Vismut|208.98|post|2.02|271.4|1564|+3, +5|Oshqozon dorilari, oson eriydigan qotishmalar.
84|Po|Poloniy|[209]|post|2.0|254|962|+2, +4|Kosmik apparatlarda issiqlik manbai. Kuchli radioaktiv.
85|At|Astat|[210]|halogen|2.2|||-1, +1|Saraton davosi bo'yicha tadqiqotlar. Tabiatda juda kam.
86|Rn|Radon|[222]|noble||-71|-61.7|0, +2|Zilzilani o'rganish. Radioaktiv gaz.
87|Fr|Fransiy|[223]|alkali|0.7|||+1|Faqat ilmiy tadqiqotlarda. Juda beqaror.
88|Ra|Radiy|[226]|alkaline|0.9|700||+2|Ilgari nurlanuvchi bo'yoqlarda; hozir saraton davosida.
89|Ac|Aktiniy|[227]|actinide|1.1|1050|3200|+3|Neytron manbalari, saraton davosi tadqiqotlari.
90|Th|Toriy|232.04|actinide|1.3|1750|4788|+4|Kelajak yadro yoqilg'isi, issiqqa chidamli qotishmalar.
91|Pa|Protaktiniy|231.04|actinide|1.5|1568||+4, +5|Ilmiy tadqiqotlar, okean cho'kindilari yoshini aniqlash.
92|U|Uran|238.03|actinide|1.38|1132|4131|+3, +4, +5, +6|Atom elektr stansiyalari yoqilg'isi.
93|Np|Neptuniy|[237]|actinide|1.36|644||+3, +4, +5, +6|Neytronlarni aniqlash asboblari.
94|Pu|Plutoniy|[244]|actinide|1.28|640|3228|+3, +4, +5, +6|Kosmik apparatlar energiya manbai, yadro yoqilg'isi.
95|Am|Ameritsiy|[243]|actinide|1.3|1176||+3|Tutun datchiklari.
96|Cm|Kyuriy|[247]|actinide|1.3|1345||+3|Marsoxodlardagi tahlil asboblari.
97|Bk|Berkliy|[247]|actinide|1.3|986||+3, +4|Og'irroq elementlarni sintez qilish.
98|Cf|Kaliforniy|[251]|actinide|1.3|900||+3|Neytron manbai, foydali qazilma qidirish.
99|Es|Eynshteyniy|[252]|actinide|1.3|860||+3|Faqat ilmiy tadqiqotlarda.
100|Fm|Fermiy|[257]|actinide|1.3|||+3|Faqat ilmiy tadqiqotlarda.
101|Md|Mendeleviy|[258]|actinide|1.3|||+2, +3|Davriy jadval muallifi D. I. Mendeleyev sharafiga nomlangan.
102|No|Nobeliy|[259]|actinide|1.3|||+2, +3|Alfred Nobel sharafiga nomlangan.
103|Lr|Lourensiy|[266]|actinide|1.3|||+3|Siklotron ixtirochisi E. Lourens sharafiga nomlangan.
104|Rf|Rezerfordiy|[267]|transition||||+4|E. Rezerford sharafiga nomlangan.
105|Db|Dubniy|[268]|transition||||+5|Rossiyadagi Dubna shahri nomi bilan atalgan.
106|Sg|Siborgiy|[269]|transition||||+6|Glenn Siborg sharafiga nomlangan.
107|Bh|Boriy|[270]|transition||||+7|Nils Bor sharafiga nomlangan.
108|Hs|Xassiy|[269]|transition||||+8|Germaniyaning Gessen yeri nomi bilan atalgan.
109|Mt|Meytneriy|[278]|unknown|||||Liza Meytner sharafiga nomlangan.
110|Ds|Darmshtadtiy|[281]|unknown|||||Darmshtadt shahri nomi bilan atalgan.
111|Rg|Rentgeniy|[282]|unknown|||||Vilgelm Rentgen sharafiga nomlangan.
112|Cn|Kopernitsiy|[285]|unknown|||||Nikolay Kopernik sharafiga nomlangan.
113|Nh|Nixoniy|[286]|unknown|||||Yaponiya (Nihon) nomi bilan atalgan.
114|Fl|Fleroviy|[289]|unknown|||||Flerov laboratoriyasi nomi bilan atalgan.
115|Mc|Moskoviy|[290]|unknown|||||Moskva viloyati nomi bilan atalgan.
116|Lv|Livermoriy|[293]|unknown|||||Livermor laboratoriyasi nomi bilan atalgan.
117|Ts|Tennessin|[294]|unknown|||||AQShning Tennessi shtati nomi bilan atalgan.
118|Og|Oganeson|[294]|unknown|||||Yuriy Oganesyan sharafiga nomlangan.
ROWS;

    /**
     * Element belgisi => [tenglama, izoh]. "^" — gaz ajraladi, "v" (probeldan keyin) — cho'kma tushadi.
     *
     * @var array<string, list<array{0: string, 1: string}>>
     */
    private const REACTIONS = [
        'H' => [
            ['2H2 + O2 -> 2H2O', "Vodorod kislorodda yonib, suv hosil qiladi va ko'p issiqlik chiqaradi."],
            ['N2 + 3H2 -> 2NH3', 'Ammiak sintezi: yuqori bosim, harorat va temir katalizatori kerak. Reaksiya qaytar.'],
            ['CuO + H2 -> Cu + H2O', "Qizdirilganda vodorod misni oksididan qaytaradi: qora kukun qizg'ish misga aylanadi."],
        ],
        'Li' => [
            ['4Li + O2 -> 2Li2O', 'Litiy yonganda asosan oksid hosil qiladi (natriy esa peroksid beradi).'],
            ['2Li + 2H2O -> 2LiOH + H2^', "Litiy suv bilan natriyga qaraganda sokinroq ta'sirlashadi."],
            ['6Li + N2 -> 2Li3N', "Litiy azot bilan xona haroratidayoq ta'sirlashadigan kam sonli metallardan."],
        ],
        'Be' => [
            ['2Be + O2 -> 2BeO', 'Qizdirilganda berilliy oksidi hosil bo\'ladi.'],
            ['BeO + 2HCl -> BeCl2 + H2O', "Berilliy oksidi amfoter: kislota bilan ham, ishqor bilan ham ta'sirlashadi."],
        ],
        'B' => [
            ['4B + 3O2 -> 2B2O3', 'Bor yuqori haroratda yonib, bor oksidini hosil qiladi.'],
            ['B2O3 + 3H2O -> 2H3BO3', 'Bor oksidi suv bilan borat kislota beradi.'],
        ],
        'C' => [
            ['C + O2 -> CO2', "Kislorod yetarli bo'lsa, ko'mir to'liq yonib karbonat angidrid beradi."],
            ['2C + O2 -> 2CO', "Kislorod yetishmasa, zaharli is gazi hosil bo'ladi."],
            ['CH4 + 2O2 -> CO2 + 2H2O', 'Tabiiy gaz (metan) yonishi: oshxona gazida shu reaksiya boradi.'],
            ['6CO2 + 6H2O -> C6H12O6 + 6O2^', "Fotosintez: yorug'lik ta'sirida o'simliklar glyukoza va kislorod hosil qiladi."],
        ],
        'N' => [
            ['N2 + 3H2 -> 2NH3', "Ammiak sintezi (Gaber jarayoni): o'g'it ishlab chiqarish asosi."],
            ['N2 + O2 -> 2NO', 'Chaqmoq paytida yoki juda yuqori haroratda boradi.'],
            ['2NO + O2 -> 2NO2', "Rangsiz gaz havoda qo'ng'ir rangli azot(IV) oksidiga aylanadi."],
            ['NH3 + HCl -> NH4Cl', "Ikki gaz uchrashganda oq \"tutun\" — novshadil hosil bo'ladi."],
        ],
        'O' => [
            ['2H2O2 -> 2H2O + O2^', 'Vodorod peroksid marganes(IV) oksidi katalizatorligida parchalanadi.'],
            ['2KMnO4 -> K2MnO4 + MnO2 + O2^', 'Laboratoriyada kislorod olish: kaliy permanganat qizdiriladi.'],
            ['3O2 -> 2O3', "Elektr zaryadi ta'sirida kisloroddan ozon hosil bo'ladi."],
        ],
        'F' => [
            ['H2 + F2 -> 2HF', "Eng faol nometall: vodorod bilan qorong'ida ham shiddatli ta'sirlashadi."],
            ['2F2 + 2H2O -> 4HF + O2^', 'Ftor suvdan kislorodni siqib chiqaradi.'],
        ],
        'Na' => [
            ['2Na + 2H2O -> 2NaOH + H2^', "Natriy suv yuzasida yugurib, vodorod ajratadi; eritma ishqoriy bo'ladi."],
            ['2Na + Cl2 -> 2NaCl', 'Faol metall va zaharli gazdan oddiy osh tuzi hosil bo\'ladi.'],
            ['2Na + O2 -> Na2O2', "Havoda yonganda natriy peroksid hosil bo'ladi, alanga sariq."],
            ['NaOH + HCl -> NaCl + H2O', 'Neytrallanish: ishqor va kislotadan tuz va suv.'],
        ],
        'Mg' => [
            ['2Mg + O2 -> 2MgO', "Ko'zni qamashtiruvchi oq alanga bilan yonadi."],
            ['Mg + 2HCl -> MgCl2 + H2^', 'Magniy kislotadan vodorodni tez siqib chiqaradi.'],
            ['2Mg + CO2 -> 2MgO + C', "Magniy karbonat angidrid ichida ham yonadi, shuning uchun uni CO2 bilan o'chirib bo'lmaydi."],
        ],
        'Al' => [
            ['4Al + 3O2 -> 2Al2O3', 'Yupqa oksid parda alyuminiyni keyingi yemirilishdan himoya qiladi.'],
            ['2Al + 6HCl -> 2AlCl3 + 3H2^', 'Kislota avval oksid pardani eritadi, keyin vodorod ajraladi.'],
            ['2Al + Fe2O3 -> Al2O3 + 2Fe', "Alyuminotermiya: juda ko'p issiqlik chiqadi, temir suyuq holda ajraladi."],
        ],
        'Si' => [
            ['Si + O2 -> SiO2', 'Kremniy(IV) oksid — qum va kvarsning asosi.'],
            ['SiO2 + 2C -> Si + 2CO^', 'Kremniyni qumdan elektr pechida olish.'],
            ['SiO2 + 4HF -> SiF4^ + 2H2O', 'Ftorid kislota shishani eritadi, shuning uchun u shisha idishda saqlanmaydi.'],
        ],
        'P' => [
            ['4P + 5O2 -> 2P2O5', 'Fosfor yonganda quyuq oq tutun hosil bo\'ladi.'],
            ['P2O5 + 3H2O -> 2H3PO4', 'Fosfor(V) oksid suv bilan ortofosfat kislota beradi.'],
        ],
        'S' => [
            ['S + O2 -> SO2', "Ko'k alanga bilan yonib, o'tkir hidli gaz hosil qiladi."],
            ['Fe + S -> FeS', "Aralashma qizdirilganda temir sulfid hosil bo'ladi va u magnitga tortilmaydi."],
            ['2SO2 + O2 -> 2SO3', 'Sulfat kislota ishlab chiqarish bosqichi, katalizator — V2O5.'],
            ['SO3 + H2O -> H2SO4', 'Oltingugurt(VI) oksid suv bilan sulfat kislota hosil qiladi.'],
        ],
        'Cl' => [
            ['H2 + Cl2 -> 2HCl', "Yorug'lik ta'sirida portlash bilan boradi."],
            ['Cl2 + 2KI -> 2KCl + I2', 'Faolroq xlor yodni tuzidan siqib chiqaradi.'],
            ['Cl2 + H2O -> HCl + HClO', "Hosil bo'lgan HClO mikroblarni o'ldiradi: suvni xlorlash shunga asoslangan."],
        ],
        'K' => [
            ['2K + 2H2O -> 2KOH + H2^', 'Natriydan ham shiddatli: ajralgan vodorod binafsha alanga bilan yonib ketadi.'],
            ['2K + Cl2 -> 2KCl', "Kaliy xlorid — keng qo'llanadigan kaliyli o'g'it."],
        ],
        'Ca' => [
            ['CaCO3 -> CaO + CO2^', "Ohaktosh qizdirilganda so'ndirilmagan ohak olinadi."],
            ['CaO + H2O -> Ca(OH)2', "Ohakni so'ndirish: ko'p issiqlik ajraladi."],
            ['Ca(OH)2 + CO2 -> CaCO3 v + H2O', 'Ohakli suv loyqalanadi — CO2 ni aniqlash usuli.'],
            ['Ca + 2H2O -> Ca(OH)2 + H2^', "Kalsiy suv bilan sovuqda ham ta'sirlashadi."],
        ],
        'Ti' => [
            ['Ti + O2 -> TiO2', "Titan(IV) oksid — eng ko'p ishlatiladigan oq pigment."],
            ['TiCl4 + 2Mg -> Ti + 2MgCl2', 'Kroll usuli: titan metalini sanoatda olish.'],
        ],
        'Cr' => [
            ['2Al + Cr2O3 -> Al2O3 + 2Cr', 'Xromni alyuminotermiya usulida olish.'],
            ['4Cr + 3O2 -> 2Cr2O3', 'Xrom yuzasidagi zich oksid parda uni zanglashdan saqlaydi.'],
        ],
        'Mn' => [
            ['MnO2 + 4HCl -> MnCl2 + Cl2^ + 2H2O', 'Laboratoriyada xlor olishning klassik usuli.'],
            ['2KMnO4 -> K2MnO4 + MnO2 + O2^', 'Kaliy permanganat qizdirilganda kislorod ajraladi.'],
        ],
        'Fe' => [
            ['3Fe + 2O2 -> Fe3O4', 'Temir sof kislorodda uchqun sochib yonadi va temir kuyindisini hosil qiladi.'],
            ['Fe + CuSO4 -> FeSO4 + Cu v', "Temir misni tuz eritmasidan siqib chiqaradi: mix qizg'ish mis bilan qoplanadi."],
            ['Fe2O3 + 3CO -> 2Fe + 3CO2^', 'Domna pechida rudadan temir olish.'],
            ['4Fe + 3O2 + 6H2O -> 4Fe(OH)3', 'Zanglash: temir havo va namlik ta\'sirida yemiriladi.'],
        ],
        'Co' => [
            ['Co + 2HCl -> CoCl2 + H2^', "Pushti eritma hosil bo'ladi. Suvsiz CoCl2 esa ko'k — namlikni aniqlashda ishlatiladi."],
        ],
        'Ni' => [
            ['Ni + 2HCl -> NiCl2 + H2^', "Nikel kislotada sekin eriydi, yashil eritma hosil bo'ladi."],
            ['Ni + 4CO -> Ni(CO)4', "Mond usuli: nikelni juda toza holda olish. Mahsulot o'ta zaharli."],
        ],
        'Cu' => [
            ['2Cu + O2 -> 2CuO', 'Qizdirilgan mis qora oksid bilan qoplanadi.'],
            ['Cu + 2AgNO3 -> Cu(NO3)2 + 2Ag v', "Mis simda yaltiroq kumush kristallari o'sadi, eritma ko'karadi."],
            ['CuSO4 + 2NaOH -> Cu(OH)2 v + Na2SO4', "Och ko'k rangli cho'kma tushadi."],
        ],
        'Zn' => [
            ['Zn + 2HCl -> ZnCl2 + H2^', 'Laboratoriyada vodorod olishning asosiy usuli.'],
            ['Zn + CuSO4 -> ZnSO4 + Cu v', 'Galvanik element (batareyka) asosidagi reaksiya.'],
            ['2Zn + O2 -> 2ZnO', 'Rux oksid malhamlar va bo\'yoqlarda ishlatiladi.'],
        ],
        'As' => [
            ['4As + 3O2 -> 2As2O3', "Hosil bo'ladigan oksid kuchli zahar."],
        ],
        'Br' => [
            ['2Al + 3Br2 -> 2AlBr3', "Alyuminiy brom bilan shiddatli ta'sirlashadi."],
            ['Cl2 + 2KBr -> 2KCl + Br2', "Xlor bromni siqib chiqaradi, eritma sarg'ayadi."],
            ['C2H4 + Br2 -> C2H4Br2', "Bromli suv rangsizlanadi — to'yinmagan uglevodorodlarni aniqlash usuli."],
        ],
        'Rb' => [
            ['2Rb + 2H2O -> 2RbOH + H2^', 'Suv bilan portlash darajasida shiddatli boradi.'],
        ],
        'Sr' => [
            ['Sr + 2H2O -> Sr(OH)2 + H2^', "Stronsiy suv bilan kalsiydan faolroq ta'sirlashadi. Tuzlari alangani qizil rangga bo'yaydi."],
        ],
        'Ag' => [
            ['AgNO3 + NaCl -> AgCl v + NaNO3', "Oq cho'kma tushadi — xlorid ionini aniqlash reaksiyasi."],
            ['2AgCl -> 2Ag + Cl2^', "Yorug'lik ta'sirida qorayadi: eski fotografiya shunga asoslangan."],
            ['4Ag + 2H2S + O2 -> 2Ag2S + 2H2O', 'Kumush buyumlarning vaqt o\'tib qorayishi sababi.'],
        ],
        'Sn' => [
            ['Sn + 2HCl -> SnCl2 + H2^', 'Qalay konsentrlangan xlorid kislotada eriydi.'],
            ['SnO2 + 2C -> Sn + 2CO^', "Qalayni rudasidan ko'mir yordamida olish."],
        ],
        'I' => [
            ['2Al + 3I2 -> 2AlI3', 'Bir tomchi suv katalizator: binafsha yod bug\'i chiqadi.'],
            ['Pb(NO3)2 + 2KI -> PbI2 v + 2KNO3', '"Oltin yomg\'ir": yaltiroq sariq cho\'kma tushadi.'],
        ],
        'Xe' => [
            ['Xe + 2F2 -> XeF4', "Inert gazlar ham reaksiyaga kirishishi mumkinligini ko'rsatadi."],
        ],
        'Cs' => [
            ['2Cs + 2H2O -> 2CsOH + H2^', 'Suvga tekkan zahoti portlaydi: ishqoriy metallar ichida eng faollaridan.'],
        ],
        'Ba' => [
            ['BaCl2 + H2SO4 -> BaSO4 v + 2HCl', "Oq cho'kma tushadi — sulfat ionini aniqlash reaksiyasi."],
            ['Ba + 2H2O -> Ba(OH)2 + H2^', "Bariy suv bilan shiddatli ta'sirlashadi."],
        ],
        'W' => [
            ['WO3 + 3H2 -> W + 3H2O', 'Volfram kukunini vodorod yordamida olish.'],
        ],
        'Au' => [
            ['2Au + 3Cl2 -> 2AuCl3', 'Oltin kam faol, lekin qizdirilganda xlor bilan birikadi.'],
        ],
        'Hg' => [
            ['2HgO -> 2Hg + O2^', 'Bu reaksiya yordamida XVIII asrda kislorod kashf etilgan.'],
            ['Hg + S -> HgS', "To'kilgan simobni oltingugurt kukuni bilan zararsizlantirish mumkin."],
        ],
        'Pb' => [
            ['Pb + PbO2 + 2H2SO4 -> 2PbSO4 + 2H2O', 'Avtomobil akkumulyatori zaryadsizlanganda boradi.'],
            ['Pb(NO3)2 + 2KI -> PbI2 v + 2KNO3', "Yaltiroq sariq cho'kma — \"oltin yomg'ir\" tajribasi."],
        ],
        'U' => [
            ['UO2 + 4HF -> UF4 + 2H2O', "Uran rudasini yoqilg'iga aylantirish bosqichlaridan biri."],
        ],
    ];

    /** Aufbau tartibi: [bosh kvant soni, orbital sig'imi]. */
    private const ORBITALS = [
        [1, 2], [2, 2], [2, 6], [3, 2], [3, 6], [4, 2], [3, 10], [4, 6], [5, 2], [4, 10],
        [5, 6], [6, 2], [4, 14], [5, 10], [6, 6], [7, 2], [5, 14], [6, 10], [7, 6],
    ];

    /** Aufbau qoidasidan chetga chiqadigan elementlarning tajribada aniqlangan qobiqlari. */
    private const SHELL_EXCEPTIONS = [
        24 => [2, 8, 13, 1],
        29 => [2, 8, 18, 1],
        41 => [2, 8, 18, 12, 1],
        42 => [2, 8, 18, 13, 1],
        44 => [2, 8, 18, 15, 1],
        45 => [2, 8, 18, 16, 1],
        46 => [2, 8, 18, 18],
        47 => [2, 8, 18, 18, 1],
        57 => [2, 8, 18, 18, 9, 2],
        58 => [2, 8, 18, 19, 9, 2],
        64 => [2, 8, 18, 25, 9, 2],
        78 => [2, 8, 18, 32, 17, 1],
        79 => [2, 8, 18, 32, 18, 1],
        89 => [2, 8, 18, 32, 18, 9, 2],
        90 => [2, 8, 18, 32, 18, 10, 2],
        91 => [2, 8, 18, 32, 20, 9, 2],
        92 => [2, 8, 18, 32, 21, 9, 2],
        93 => [2, 8, 18, 32, 22, 9, 2],
        96 => [2, 8, 18, 32, 25, 9, 2],
        103 => [2, 8, 18, 32, 32, 8, 3],
    ];

    private const NOBLE_GASES = [0, 2, 10, 18, 36, 54, 86, 118];

    /**
     * Turkumlar: nomi va jadvaldagi rangi.
     *
     * @return array<string, array{label: string, color: string}>
     */
    public static function categories(): array
    {
        return [
            'alkali' => ['label' => __('Ishqoriy metallar'), 'color' => '#E5484D'],
            'alkaline' => ['label' => __('Ishqoriy-yer metallari'), 'color' => '#E8730C'],
            'transition' => ['label' => __("O'tish metallari"), 'color' => '#3B7DD8'],
            'post' => ['label' => __('Boshqa metallar'), 'color' => '#5B7083'],
            'metalloid' => ['label' => __('Yarimmetallar'), 'color' => '#0E9384'],
            'nonmetal' => ['label' => __('Nometallar'), 'color' => '#2F9E44'],
            'halogen' => ['label' => __('Galogenlar'), 'color' => '#A97900'],
            'noble' => ['label' => __('Inert gazlar'), 'color' => '#7C5CFF'],
            'lanthanide' => ['label' => __('Lantanoidlar'), 'color' => '#C2409A'],
            'actinide' => ['label' => __('Aktinoidlar'), 'color' => '#9A5B3C'],
            'unknown' => ['label' => __("Xossasi to'liq o'rganilmagan"), 'color' => '#7A7A86'],
        ];
    }

    /**
     * @return list<array{
     *     z: int, symbol: string, name: string, mass: string, category: string,
     *     electronegativity: ?string, melting: ?float, boiling: ?float, sublimes: bool,
     *     oxidation: ?string, uses: string, phase: string, period: int, group: ?int,
     *     row: int, column: int, shells: list<int>, reactions: list<array<string, mixed>>
     * }>
     */
    public static function elements(): array
    {
        /** @var array{names?: array<string, string>, uses?: array<string, string>, reactions?: array<string, list<string>>} $texts */
        $texts = app()->getLocale() === 'ru' ? trans('elements', [], 'ru') : [];

        return array_map(static function (string $line) use ($texts): array {
            [$z, $symbol, $name, $mass, $category, $electronegativity, $melting, $boiling, $oxidation, $uses]
                = explode('|', trim($line));

            $sublimes = str_starts_with($boiling, 's');
            $meltingPoint = $melting === '' ? null : (float) $melting;
            $boilingPoint = $boiling === '' ? null : (float) ltrim($boiling, 's');

            return [
                'z' => (int) $z,
                'symbol' => $symbol,
                'name' => $texts['names'][$symbol] ?? $name,
                'mass' => $mass,
                'category' => $category,
                'electronegativity' => $electronegativity ?: null,
                'melting' => $meltingPoint,
                'boiling' => $boilingPoint,
                'sublimes' => $sublimes,
                'oxidation' => $oxidation === '' ? null : $oxidation,
                'uses' => $texts['uses'][$symbol] ?? $uses,
                'phase' => self::phase($meltingPoint, $boilingPoint),
                ...self::position((int) $z),
                'shells' => self::shells((int) $z),
                'reactions' => array_map(
                    static fn (array $reaction, int $index): array => [
                        ...self::parseEquation($reaction[0]),
                        'note' => $texts['reactions'][$symbol][$index] ?? $reaction[1],
                    ],
                    $reactions = self::REACTIONS[$symbol] ?? [],
                    array_keys($reactions),
                ),
            ];
        }, preg_split('/\R/', trim(self::ROWS)));
    }

    /**
     * "2Na + 2H2O -> 2NaOH + H2^" ko'rinishidagi tenglamani animatsiya uchun qismlarga ajratadi.
     *
     * @return array{
     *     reactants: list<array{count: int, formula: string, mark: string, atoms: array<string, int>}>,
     *     products: list<array{count: int, formula: string, mark: string, atoms: array<string, int>}>
     * }
     */
    public static function parseEquation(string $equation): array
    {
        [$reactants, $products] = array_map(
            static fn (string $side): array => array_map(self::parseTerm(...), explode(' + ', $side)),
            explode(' -> ', $equation),
        );

        return ['reactants' => $reactants, 'products' => $products];
    }

    /**
     * @return array{count: int, formula: string, mark: string, atoms: array<string, int>}
     */
    private static function parseTerm(string $term): array
    {
        preg_match('/^(\d*)([A-Za-z0-9()]+)(\^| v)?$/', trim($term), $matches);

        return [
            'count' => (int) ($matches[1] ?: 1),
            'formula' => $matches[2],
            'mark' => match ($matches[3] ?? '') {
                '^' => 'gas',
                ' v' => 'precipitate',
                default => '',
            },
            'atoms' => self::countAtoms($matches[2]),
        ];
    }

    /**
     * @return array<string, int>
     */
    private static function countAtoms(string $formula): array
    {
        $atoms = [];
        preg_match_all('/\(([A-Za-z0-9]+)\)(\d*)|([A-Z][a-z]?)(\d*)/', $formula, $parts, PREG_SET_ORDER);

        foreach ($parts as $part) {
            $group = $part[1] !== '' ? self::countAtoms($part[1]) : [$part[3] => 1];
            $multiplier = (int) (($part[1] !== '' ? $part[2] : $part[4]) ?: 1);

            foreach ($group as $symbol => $count) {
                $atoms[$symbol] = ($atoms[$symbol] ?? 0) + $count * $multiplier;
            }
        }

        return $atoms;
    }

    /** Xona haroratidagi (25 °C) agregat holati. */
    private static function phase(?float $melting, ?float $boiling): string
    {
        return match (true) {
            $melting === null && $boiling === null => 'unknown',
            $boiling !== null && $boiling < 25 => 'gas',
            $melting !== null && $melting < 25 => 'liquid',
            default => 'solid',
        };
    }

    /**
     * @return list<int>
     */
    private static function shells(int $atomicNumber): array
    {
        if (isset(self::SHELL_EXCEPTIONS[$atomicNumber])) {
            return self::SHELL_EXCEPTIONS[$atomicNumber];
        }

        $shells = [];
        $remaining = $atomicNumber;

        foreach (self::ORBITALS as [$level, $capacity]) {
            if ($remaining === 0) {
                break;
            }

            $electrons = min($remaining, $capacity);
            $shells[$level] = ($shells[$level] ?? 0) + $electrons;
            $remaining -= $electrons;
        }

        ksort($shells);

        return array_values($shells);
    }

    /**
     * Davr, guruh va 18 ustunli jadvaldagi joyi (lantanoid va aktinoidlar pastki ikki qatorda).
     *
     * @return array{period: int, group: ?int, row: int, column: int}
     */
    private static function position(int $atomicNumber): array
    {
        $period = 1;

        while ($atomicNumber > self::NOBLE_GASES[$period]) {
            $period++;
        }

        $offset = $atomicNumber - self::NOBLE_GASES[$period - 1];

        if ($period >= 6 && $offset >= 3 && $offset <= 17) {
            return ['period' => $period, 'group' => null, 'row' => $period + 3, 'column' => $offset];
        }

        $column = match (true) {
            $period === 1 => $offset === 1 ? 1 : 18,
            $offset <= 2 => $offset,
            $period <= 3 => $offset + 10,
            $period <= 5 => $offset,
            default => $offset - 14,
        };

        return ['period' => $period, 'group' => $column, 'row' => $period, 'column' => $column];
    }
}

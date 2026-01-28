<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>سكني المغرب | شقق مفروشة</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-950 text-white">
        <header class="relative overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(59,130,246,0.35),_transparent_55%)]"></div>
            <nav class="relative z-10 flex items-center justify-between px-6 py-6 lg:px-16">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-500 text-xl font-bold">س</span>
                    <div>
                        <p class="text-lg font-semibold">سكني المغرب</p>
                        <p class="text-xs text-slate-300">شقق مفروشة بثقة</p>
                    </div>
                </div>
                <div class="hidden items-center gap-6 text-sm text-slate-200 lg:flex">
                    <a href="#listings" class="hover:text-white">الشقق</a>
                    <a href="#cities" class="hover:text-white">المدن</a>
                    <a href="#how" class="hover:text-white">كيف يعمل</a>
                    <a href="#host" class="rounded-full bg-white/10 px-4 py-2 hover:bg-white/20">كن مضيفاً</a>
                </div>
                <button class="rounded-full border border-white/20 px-4 py-2 text-sm text-white hover:bg-white/10">تسجيل الدخول</button>
            </nav>

            <section class="relative z-10 px-6 pb-16 pt-8 lg:grid lg:grid-cols-2 lg:gap-10 lg:px-16 lg:pb-24">
                <div>
                    <p class="text-sm text-indigo-200">منصة مغربية للإقامات القصيرة</p>
                    <h1 class="mt-4 text-3xl font-semibold leading-tight sm:text-4xl lg:text-5xl">
                        احجز شقتك المفروشة في المغرب بسهولة مثل Airbnb
                    </h1>
                    <p class="mt-6 text-base text-slate-300">
                        اكتشف شققاً مجهزة بالكامل في الدار البيضاء، مراكش، طنجة، وأكادير مع صور حقيقية، أسعار شفافة، ودعم محلي على مدار الساعة.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-4">
                        <button class="rounded-full bg-indigo-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/30 hover:bg-indigo-400">ابدأ البحث الآن</button>
                        <button class="rounded-full border border-white/30 px-6 py-3 text-sm font-semibold text-white hover:bg-white/10">استعرض الشقق المميزة</button>
                    </div>
                </div>
                <div class="mt-10 rounded-3xl border border-white/10 bg-white/5 p-6 backdrop-blur lg:mt-0">
                    <h2 class="text-lg font-semibold">ابحث بسرعة</h2>
                    <div class="mt-6 space-y-4">
                        <div>
                            <label class="text-xs text-slate-300">المدينة</label>
                            <div class="mt-2 rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-sm text-slate-200">مراكش، طنجة، الرباط...</div>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="text-xs text-slate-300">تاريخ الوصول</label>
                                <div class="mt-2 rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-sm text-slate-200">15 أبريل</div>
                            </div>
                            <div>
                                <label class="text-xs text-slate-300">تاريخ المغادرة</label>
                                <div class="mt-2 rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-sm text-slate-200">18 أبريل</div>
                            </div>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="text-xs text-slate-300">عدد الضيوف</label>
                                <div class="mt-2 rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-sm text-slate-200">2 بالغين</div>
                            </div>
                            <div>
                                <label class="text-xs text-slate-300">الميزانية</label>
                                <div class="mt-2 rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-sm text-slate-200">600 - 1200 درهم</div>
                            </div>
                        </div>
                        <button class="w-full rounded-2xl bg-emerald-400 px-4 py-3 text-sm font-semibold text-slate-900 hover:bg-emerald-300">ابحث عن شقة</button>
                    </div>
                </div>
            </section>
        </header>

        <section id="listings" class="bg-slate-950 px-6 py-16 lg:px-16">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">شقق مميزة</p>
                    <h2 class="mt-2 text-2xl font-semibold sm:text-3xl">أفضل الإقامات المفروشة في المغرب</h2>
                </div>
                <button class="rounded-full border border-white/20 px-5 py-2 text-sm text-white hover:bg-white/10">عرض الكل</button>
            </div>
            @php
                $listings = [
                    [
                        'title' => 'لوفت عصري بإطلالة على ساحة جامع الفنا',
                        'city' => 'مراكش',
                        'price' => '950 درهم/ليلة',
                        'rating' => '4.9',
                        'tag' => 'الأكثر حجزاً',
                    ],
                    [
                        'title' => 'شقة أنيقة قرب كورنيش عين الذئاب',
                        'city' => 'الدار البيضاء',
                        'price' => '720 درهم/ليلة',
                        'rating' => '4.7',
                        'tag' => 'مناسبة للعائلات',
                    ],
                    [
                        'title' => 'ستوديو بوهيمي بجانب القصبة',
                        'city' => 'طنجة',
                        'price' => '610 درهم/ليلة',
                        'rating' => '4.8',
                        'tag' => 'مضيف متميز',
                    ],
                ];
            @endphp
            <div class="mt-10 grid gap-6 lg:grid-cols-3">
                @foreach ($listings as $listing)
                    <article class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-xl shadow-black/20">
                        <div class="flex items-start justify-between">
                            <span class="rounded-full bg-indigo-500/20 px-3 py-1 text-xs text-indigo-200">{{ $listing['tag'] }}</span>
                            <span class="text-sm text-emerald-300">★ {{ $listing['rating'] }}</span>
                        </div>
                        <h3 class="mt-6 text-lg font-semibold">{{ $listing['title'] }}</h3>
                        <p class="mt-2 text-sm text-slate-300">{{ $listing['city'] }}</p>
                        <div class="mt-6 flex items-center justify-between text-sm">
                            <span class="text-slate-300">ابتداءً من</span>
                            <span class="text-lg font-semibold text-white">{{ $listing['price'] }}</span>
                        </div>
                        <button class="mt-6 w-full rounded-2xl border border-white/20 px-4 py-3 text-sm text-white hover:bg-white/10">تفاصيل الشقة</button>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="cities" class="bg-slate-900/40 px-6 py-16 lg:px-16">
            <div class="grid gap-6 lg:grid-cols-[1.1fr_1fr]">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">وجهات مقترحة</p>
                    <h2 class="mt-3 text-2xl font-semibold sm:text-3xl">مدن مغربية تناسب كل رحلة</h2>
                    <p class="mt-4 text-sm text-slate-300">
                        اختر بين أسواق مراكش التقليدية، سواحل أكادير الهادئة، وزوايا شفشاون الزرقاء. كل مدينة مجهزة بمرشدين محليين وخيارات نقل موثوقة.
                    </p>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach (['مراكش', 'الرباط', 'أكادير', 'طنجة', 'الصويرة', 'شفشاون'] as $city)
                        <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-6 text-center text-sm text-slate-200">
                            {{ $city }}
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="how" class="px-6 py-16 lg:px-16">
            <div class="grid gap-8 lg:grid-cols-3">
                <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                    <h3 class="text-lg font-semibold">1. ابحث بسرعة</h3>
                    <p class="mt-3 text-sm text-slate-300">فلتر حسب المدينة، السعر، والخدمات مثل المطبخ وخدمة الاستقبال.</p>
                </div>
                <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                    <h3 class="text-lg font-semibold">2. تواصل مع المضيف</h3>
                    <p class="mt-3 text-sm text-slate-300">مراسلة مباشرة مع المضيفين المغاربة والحصول على نصائح محلية.</p>
                </div>
                <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                    <h3 class="text-lg font-semibold">3. ادفع بأمان</h3>
                    <p class="mt-3 text-sm text-slate-300">طرق دفع متعددة وشفافة مع تأكيد فوري للحجز.</p>
                </div>
            </div>
        </section>

        <section id="host" class="px-6 pb-20 lg:px-16">
            <div class="rounded-3xl border border-emerald-400/20 bg-gradient-to-l from-emerald-400/15 via-slate-900/60 to-slate-950 p-10">
                <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr] lg:items-center">
                    <div>
                        <h2 class="text-2xl font-semibold sm:text-3xl">زد دخلك باستضافة شقة مفروشة</h2>
                        <p class="mt-4 text-sm text-slate-300">
                            نوفر لك لوحة تحكم لإدارة الحجوزات، حماية للممتلكات، وفريق دعم محلي يساعدك خطوة بخطوة.
                        </p>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <button class="rounded-full bg-emerald-400 px-6 py-3 text-sm font-semibold text-slate-900 hover:bg-emerald-300">سجل شقتك الآن</button>
                            <button class="rounded-full border border-white/20 px-6 py-3 text-sm text-white hover:bg-white/10">تعرّف على البرنامج</button>
                        </div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
                        <h3 class="text-lg font-semibold">أرقام سريعة</h3>
                        <ul class="mt-4 space-y-3 text-sm text-slate-200">
                            <li class="flex items-center justify-between">متوسط إشغال شهري <span class="text-emerald-300">82%</span></li>
                            <li class="flex items-center justify-between">زيادة دخل المضيفين <span class="text-emerald-300">+35%</span></li>
                            <li class="flex items-center justify-between">دعم محلي <span class="text-emerald-300">24/7</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <footer class="border-t border-white/10 px-6 py-10 text-sm text-slate-400 lg:px-16">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-base font-semibold text-white">سكني المغرب</p>
                    <p class="mt-2">منصة مغربية لحجز الشقق المفروشة بثقة وأمان.</p>
                </div>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-white">سياسة الخصوصية</a>
                    <a href="#" class="hover:text-white">شروط الاستخدام</a>
                    <a href="#" class="hover:text-white">تواصل معنا</a>
                </div>
            </div>
        </footer>
    </body>
</html>

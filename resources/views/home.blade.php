@extends('layouts.app')
@section('title', 'الرئيسية')
@section('page', 'home')
@section('content')
<section id="home">
<div class="hero"><div class="hero-text"><span class="kicker">كل خدمات سيارتك في منصة واحدة</span><h1>مشوارك أسهل<br><em>مع أنقذني</em></h1><p>من الصيانة وقطع الغيار لحد المساعدة وقت الطوارئ؛ ابحث، قارن، واحجز من مكان واحد.</p><div class="actions"><a class="btn primary xl" href="{{ route('rescue') }}">اطلب مساعدة على الطريق</a><a class="btn outline xl" href="{{ route('centers') }}">استكشف الخدمات</a></div><div class="quick-stats"><span><b>صيانة وإصلاح</b><small>{{ ar_num($providersCount) }} مركز وورشة معتمدة</small></span><span><b>قطع غيار</b><small>{{ ar_num($partsCount) }} قطعة معروضة</small></span><span><b>مساعدة عاجلة</b><small>طلب ومتابعة</small></span></div></div><div class="hero-art"><div class="halo"></div><div class="car">🚘</div><div class="float ftop">🆘 <span><b>عطل مفاجئ؟</b><small>ابدأ طلب المساعدة</small></span></div><div class="float fbottom">🔧 <span><b>مراكز قريبة</b><small>قارن واختار</small></span></div></div></div>
<div class="section-title"><span class="kicker">خدمات المنصة</span><h2>اختار اللي عربيتك محتاجاه</h2><p>مسارات واضحة تساعدك توصل للخدمة المناسبة.</p></div>
<div class="service-grid">
<a class="service" href="{{ route('centers') }}"><i>🔧</i><h3>مراكز الصيانة والورش</h3><p>بحث حسب المنطقة ونوع الخدمة، ومراجعة بيانات المركز والتقييمات.</p><b>استكشف المراكز ←</b></a>
<a class="service" href="{{ route('parts') }}"><i>⚙️</i><h3>قطع الغيار</h3><p>ابحث حسب السيارة والموديل، وقارن الأسعار والتوافر.</p><b>ابحث عن قطعة ←</b></a>
<a class="service" href="{{ route('rescue') }}"><i>🚨</i><h3>المساعدة على الطريق</h3><p>أرسل وصف العطل وموقع السيارة لمتابعة طلب المساعدة.</p><b>اطلب مساعدة ←</b></a>
<a class="service" href="{{ route('assistant') }}"><i>✦</i><h3>المساعد الافتراضي</h3><p>استفسر عن أعراض الأعطال والخدمات المناسبة بصورة مبدئية.</p><b>ابدأ المحادثة ←</b></a>
</div>
<div class="feature-band"><div><span class="kicker">أنقذني معاك</span><h2>معلومات أوضح وخطوات أسهل</h2><p>المنصة تربط أصحاب السيارات بمراكز الصيانة والورش وموردي قطع الغيار ومقدمي خدمات الطوارئ.</p></div><div class="checks"><span>✓ ملفات لمقدمي الخدمات</span><span>✓ مقارنة الأسعار والتقييمات</span><span>✓ تنظيم الحجوزات والطلبات</span><span>✓ متابعة طلبات الطريق</span></div></div>
</section>
@endsection

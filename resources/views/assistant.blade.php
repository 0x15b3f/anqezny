@extends('layouts.app')
@section('title', 'المساعد الذكي')
@section('page', 'assistant')
@section('content')
<section id="assistant">
<div class="page-head"><span class="kicker">المساعد الافتراضي</span><h1>اسأل عن سيارتك</h1><p>مساعدة إرشادية أولية لفهم الأعراض واختيار نوع الخدمة المحتملة.</p></div>
<div class="chat panel">
<div class="chat-header">✦　مساعد أنقذني <small>إرشاد مبدئي مبني على قواعد، وليس تشخيصًا فنيًا</small></div>
<div id="chatMessages"><p class="bot">أهلًا بيك. اكتب سؤالك أو صف المشكلة اللي بتواجهك مع عربيتك.</p><div class="quick"><button type="button">العربية مش بتدور</button><button type="button">حرارة المحرك مرتفعة</button><button type="button">صوت غريب أثناء السير</button></div></div>
<form id="chatForm" data-endpoint="{{ route('assistant.ask') }}">@csrf<input id="chatInput" name="message" placeholder="اكتب سؤالك هنا" autocomplete="off"><button class="btn primary">إرسال</button></form>
<small class="muted">المساعد لا يقدم تشخيصًا فنيًا معتمدًا ولا يغني عن الفحص المتخصص.</small>
</div>
</section>
@endsection

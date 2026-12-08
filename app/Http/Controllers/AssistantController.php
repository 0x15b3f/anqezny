<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AssistantController extends Controller
{
    public function index()
    {
        return view('assistant');
    }

    public function ask(Request $request)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:500'],
        ], [], ['message' => 'الرسالة']);

        return response()->json(['answer' => self::answer($data['message'])]);
    }

    /** إرشاد مبدئي مبني على قواعد، وليس تشخيصًا فنيًا */
    public static function answer(string $text): string
    {
        if (preg_match('/بطاري|بتدور|تدور/u', $text)) {
            return 'قد يكون السبب البطارية أو التوصيلات أو بادئ الحركة. تجنب تكرار التشغيل إذا ظهرت رائحة احتراق، واطلب فحصًا فنيًا.';
        }
        if (preg_match('/حرارة|سخن/u', $text)) {
            return 'أوقف السيارة في مكان آمن واترك المحرك يبرد. لا تفتح غطاء الردياتير وهو ساخن. إذا استمرت الحرارة اطلب مساعدة فنية.';
        }
        if (preg_match('/صوت|موتور/u', $text)) {
            return 'مصدر الصوت وتوقيته مهمان. أوقف السيارة إذا كان الصوت مصحوبًا باهتزاز شديد أو لمبة تحذير، ثم اطلب فحصًا متخصصًا.';
        }
        if (preg_match('/زيت/u', $text)) {
            return 'راجع كتيب السيارة لمعرفة درجة ولزوجة الزيت المناسبة للمحرك، ولا تعتمد على التخمين. يمكن لمركز الصيانة تأكيد النوع المناسب.';
        }
        if (preg_match('/إطار|بنشر|كاوتش/u', $text)) {
            return 'أوقف السيارة بعيدًا عن حركة المرور، وشغّل إشارات الانتظار. استخدم الإطار الاحتياطي فقط إذا كان الطريق آمنًا، وإلا اطلب مساعدة على الطريق.';
        }

        return 'أقدر أساعدك بإرشاد مبدئي. اكتب نوع السيارة والموديل، ومتى تظهر المشكلة، وهل توجد لمبات تحذير على لوحة العدادات؟';
    }
}

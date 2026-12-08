<?php

namespace App\Http\Controllers;

use App\Models\PartSupplier;
use App\Models\Provider;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public const PROVIDER_TYPES = [
        'center' => 'service_center',
        'workshop' => 'workshop',
        'supplier' => 'spare_parts',
        'rescue' => 'rescue',
    ];

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [], ['email' => 'البريد الإلكتروني', 'password' => 'كلمة المرور']);

        $key = 'login:'.mb_strtolower($data['email']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages([
                'email' => 'محاولات دخول كثيرة. حاول مرة أخرى بعد '.$seconds.' ثانية.',
            ]);
        }

        if (! Auth::attempt(['email' => $data['email'], 'password' => $data['password']], $request->boolean('remember'))) {
            RateLimiter::hit($key, 60);
            throw ValidationException::withMessages([
                'email' => 'بيانات الدخول غير صحيحة. راجع البريد الإلكتروني وكلمة المرور.',
            ]);
        }

        $user = Auth::user();

        if (! $user->isActive()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            throw ValidationException::withMessages([
                'email' => match ($user->account_status) {
                    'pending' => 'حسابك قيد مراجعة الإدارة، وسيتم تفعيله بعد الاعتماد.',
                    'rejected' => 'تم رفض طلب الحساب. تواصل مع إدارة المنصة.',
                    'suspended' => 'الحساب موقوف حاليًا. تواصل مع إدارة المنصة.',
                    default => 'الحساب غير مفعّل.',
                },
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();

        return redirect()->intended(route($user->homeRoute()));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'min:3', 'max:120', 'regex:/^[\p{Arabic}\s]+$/u'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'phone' => ['required', 'regex:/^01[0125][0-9]{8}$/'],
            'account_type' => ['required', 'in:customer,center,workshop,supplier,rescue'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'regex:/[A-Z]/', 'regex:/[^A-Za-z0-9]/'],
            'business_name' => ['nullable', 'string', 'min:3', 'max:180'],
            'area' => ['nullable', 'string', 'max:120'],
        ], [
            'full_name.regex' => 'اكتب الاسم بالحروف العربية كما في البطاقة.',
            'phone.regex' => 'أدخل رقمًا مصريًا مكونًا من 11 رقمًا ويبدأ بـ 010 أو 011 أو 012 أو 015.',
            'password.regex' => 'كلمة المرور يجب أن تحتوي على حرف إنجليزي كبير ورمز خاص على الأقل.',
            'password.confirmed' => 'تأكيد كلمة المرور غير مطابق.',
            'email.unique' => 'هذا البريد الإلكتروني مسجل بالفعل.',
        ], [
            'full_name' => 'الاسم بالكامل', 'email' => 'البريد الإلكتروني', 'phone' => 'رقم الهاتف',
            'account_type' => 'نوع الحساب', 'password' => 'كلمة المرور', 'business_name' => 'اسم النشاط',
            'area' => 'المنطقة',
        ]);

        $type = $data['account_type'];
        $isCustomer = $type === 'customer';

        if (! $isCustomer && blank($data['business_name'] ?? null)) {
            throw ValidationException::withMessages([
                'business_name' => 'اكتب اسم المركز أو الورشة أو النشاط التجاري.',
            ]);
        }

        $user = DB::transaction(function () use ($data, $type, $isCustomer) {
            $user = User::create([
                'full_name' => $data['full_name'],
                'email' => mb_strtolower($data['email']),
                'phone' => $data['phone'],
                'password_hash' => $data['password'],
                'account_status' => $isCustomer ? 'active' : 'pending',
            ]);

            $roleCode = $isCustomer ? 'customer' : 'provider';
            $role = Role::where('project_id', 1)->where('role_code', $roleCode)->firstOrFail();
            $user->roles()->attach($role->id);

            DB::table('project_memberships')->insert([
                'project_id' => 1,
                'user_id' => $user->id,
                'membership_status' => $isCustomer ? 'active' : 'pending',
                'created_at' => now(),
            ]);

            if (! $isCustomer) {
                $providerType = self::PROVIDER_TYPES[$type];
                Provider::create([
                    'user_id' => $user->id,
                    'provider_type' => $providerType,
                    'business_name' => $data['business_name'],
                    'governorate' => 'الدقهلية',
                    'area' => $data['area'] ?? null,
                    'phone' => $data['phone'],
                    'approval_status' => 'pending',
                ]);

                if ($providerType === 'spare_parts') {
                    PartSupplier::create([
                        'user_id' => $user->id,
                        'business_name' => $data['business_name'],
                        'area' => $data['area'] ?? null,
                        'phone' => $data['phone'],
                        'approval_status' => 'pending',
                    ]);
                }
            }

            return $user;
        });

        if ($isCustomer) {
            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('profile.edit')
                ->with('status', 'تم إنشاء الحساب وتسجيل الدخول. أهلًا '.$user->firstName().'.');
        }

        return redirect()->route('login')
            ->with('status', 'تم إرسال طلب الحساب. سيظهر حسابك بعد اعتماد الإدارة.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}

<?php

use Illuminate\Support\Carbon;

if (! function_exists('ar_num')) {
    /** يحوّل الأرقام إلى الأرقام العربية المستخدمة في التصميم: ٢٬٤٥٠ */
    function ar_num($value, int $decimals = 0): string
    {
        if ($value === null || $value === '') {
            return '';
        }
        $formatted = number_format((float) $value, $decimals, '.', ',');
        if ($decimals > 0) {
            $formatted = rtrim(rtrim($formatted, '0'), '.');
        }
        $formatted = str_replace([',', '.'], ['٬', '٫'], $formatted);

        return str_replace(
            ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'],
            $formatted
        );
    }
}

if (! function_exists('ar_date')) {
    function ar_date($date): string
    {
        if (! $date) {
            return '—';
        }
        $d = $date instanceof Carbon ? $date : Carbon::parse($date);

        return ar_num($d->day).' '.$d->locale('ar')->translatedFormat('F').' '.ar_num($d->year);
    }
}

if (! function_exists('ar_datetime')) {
    function ar_datetime($date): string
    {
        if (! $date) {
            return '—';
        }
        $d = $date instanceof Carbon ? $date : Carbon::parse($date);
        $hour = (int) $d->format('G');
        $period = $hour < 12 ? 'ص' : 'م';
        $displayHour = $hour % 12 === 0 ? 12 : $hour % 12;

        return ar_num($d->day).'/'.ar_num($d->month).'/'.ar_num($d->year).' — '.ar_num($displayHour).':'.$d->format('i').' '.$period;
    }
}

if (! function_exists('role_label')) {
    function role_label(?string $code): string
    {
        return [
            'customer' => 'صاحب سيارة',
            'provider' => 'مقدم خدمة',
            'admin' => 'إدارة المنصة',
        ][$code] ?? (string) $code;
    }
}

if (! function_exists('provider_type_label')) {
    function provider_type_label(?string $type): string
    {
        return [
            'service_center' => 'مركز صيانة',
            'workshop' => 'ورشة إصلاح',
            'spare_parts' => 'مورد قطع غيار',
            'rescue' => 'مقدم مساعدة على الطريق',
        ][$type] ?? (string) $type;
    }
}

if (! function_exists('booking_status_label')) {
    function booking_status_label(?string $status): string
    {
        return [
            'requested' => 'في انتظار المراجعة',
            'accepted' => 'مقبول',
            'confirmed' => 'مؤكد',
            'in_progress' => 'قيد التنفيذ',
            'completed' => 'تم التنفيذ',
            'cancelled' => 'ملغي',
            'rejected' => 'مرفوض',
        ][$status] ?? (string) $status;
    }
}

if (! function_exists('rescue_status_label')) {
    function rescue_status_label(?string $status): string
    {
        return [
            'open' => 'مفتوح — يبحث عن مقدم خدمة',
            'assigned' => 'تم الإسناد',
            'accepted' => 'مقبول',
            'on_the_way' => 'في الطريق',
            'arrived' => 'وصل',
            'in_progress' => 'قيد التنفيذ',
            'completed' => 'تم التنفيذ',
            'cancelled' => 'ملغي',
        ][$status] ?? (string) $status;
    }
}

if (! function_exists('part_status_label')) {
    function part_status_label(?string $status): string
    {
        return [
            'available' => 'متوفر',
            'limited' => 'كمية محدودة',
            'on_order' => 'حسب الطلب',
            'out_of_stock' => 'غير متوفر',
        ][$status] ?? (string) $status;
    }
}

if (! function_exists('order_status_label')) {
    function order_status_label(?string $status): string
    {
        return [
            'requested' => 'في انتظار تأكيد المورد',
            'confirmed' => 'تم تأكيد التوافر',
            'unavailable' => 'غير متوفر حاليًا',
            'completed' => 'تم التسليم',
            'cancelled' => 'ملغي',
        ][$status] ?? (string) $status;
    }
}

if (! function_exists('complaint_status_label')) {
    function complaint_status_label(?string $status): string
    {
        return [
            'new' => 'جديدة',
            'reviewing' => 'قيد المراجعة',
            'resolved' => 'تمت المعالجة',
            'rejected' => 'مغلقة — غير مقبولة',
        ][$status] ?? 'جديدة';
    }
}

if (! function_exists('review_status_label')) {
    function review_status_label(?string $status): string
    {
        return [
            'pending' => 'في انتظار المراجعة',
            'approved' => 'منشور',
            'rejected' => 'مرفوض',
        ][$status] ?? (string) $status;
    }
}

if (! function_exists('account_status_label')) {
    function account_status_label(?string $status): string
    {
        return [
            'pending' => 'قيد مراجعة الإدارة',
            'active' => 'نشط',
            'suspended' => 'موقوف',
            'rejected' => 'مرفوض',
        ][$status] ?? (string) $status;
    }
}

if (! function_exists('gps_point')) {
    /** ينسّق إحداثيات GPS للعرض: 30.04440, 31.23570 — أو null لو لا يوجد موقع محفوظ */
    function gps_point($latitude, $longitude): ?string
    {
        if ($latitude === null || $longitude === null || $latitude === '' || $longitude === '') {
            return null;
        }

        return number_format((float) $latitude, 5, '.', '').', '.number_format((float) $longitude, 5, '.', '');
    }
}

if (! function_exists('osm_url')) {
    /** رابط الموقع على خريطة OpenStreetMap المفتوحة — بلا مفتاح API وبلا تكلفة */
    function osm_url($latitude, $longitude, int $zoom = 17): ?string
    {
        if ($latitude === null || $longitude === null || $latitude === '' || $longitude === '') {
            return null;
        }

        $lat = number_format((float) $latitude, 6, '.', '');
        $lng = number_format((float) $longitude, 6, '.', '');

        return 'https://www.openstreetmap.org/?mlat='.$lat.'&mlon='.$lng.'#map='.$zoom.'/'.$lat.'/'.$lng;
    }
}

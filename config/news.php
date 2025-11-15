<?php

return [
    /*
    |--------------------------------------------------------------------------
    | NewsAPI Settings
    |--------------------------------------------------------------------------
    | إعدادات NewsAPI
    */

    'api_key' => env('NEWSAPI_KEY'),

    // Default country and language when fetching top headlines.
    // الدولة واللغة الافتراضية عند جلب العناوين.
    'country' => env('NEWSAPI_COUNTRY', 'us'),
    'language' => env('NEWSAPI_LANGUAGE', 'en'),

    // Categories to sync periodically.
    // التصنيفات التي سيتم مزامنتها بشكل دوري.
    'categories' => [
        'business',
        'technology',
        'science',
        'health',
        'entertainment',
        'sports',
        'general',
    ],

    // Number of articles per API call.
    // عدد المقالات لكل استعلام API.
    'page_size' => env('NEWSAPI_PAGE_SIZE', 50),

    // Cache keys that should be invalidated after syncing.
    // مفاتيح التخزين المؤقت التي يجب مسحها بعد التحديث.
    'cache_limits' => [5, 10, 20, 50],

    // How many recent articles to keep per category to avoid unbounded growth.
    // الحد الأقصى لعدد المقالات لكل تصنيف لمنع التوسع غير المحدود.
    'max_records_per_category' => env('NEWSAPI_MAX_RECORDS', 400),
];



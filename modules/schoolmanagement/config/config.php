<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Module Name
    |--------------------------------------------------------------------------
    |
    | The display name of this module.
    |
    */
    'name' => 'SchoolManagement',

    /*
    |--------------------------------------------------------------------------
    | Module Alias
    |--------------------------------------------------------------------------
    |
    | The alias used for referencing this module in views, routes, etc.
    |
    */
    'alias' => 'schoolmanagement',

    /*
    |--------------------------------------------------------------------------
    | Module Settings
    |--------------------------------------------------------------------------
    |
    | Configure module-specific settings here.
    |
    */
    'settings' => [
        'enabled' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Result grades
    |--------------------------------------------------------------------------
    |
    | Grade bands by minimum percentage, highest first (Wafaq-style labels).
    | A student who fails any subject (below its pass marks, or absent) is
    | graded with 'fail_grade' regardless of percentage.
    |
    */
    'grades' => [
        ['min' => 80, 'label' => 'ممتاز'],
        ['min' => 70, 'label' => 'جید جداً'],
        ['min' => 60, 'label' => 'جید'],
        ['min' => 40, 'label' => 'مقبول'],
        ['min' => 0, 'label' => 'راسب'],
    ],
    'fail_grade' => 'راسب',

    /*
    |--------------------------------------------------------------------------
    | Hifz exam
    |--------------------------------------------------------------------------
    |
    | Grades: lowest percentage => label, highest first; below the last one is a
    | fail. Letterheads: banner (relative to public/) and footer address on the
    | result cards and sheets, by campus name.
    |
    */
    'hifz_exam' => [
        'grades' => [90 => 'A+', 85 => 'A', 80 => 'B+', 75 => 'B', 70 => 'C+', 65 => 'C', 60 => 'D'],
        'fail_grade' => 'فیل',

        'photo' => 'images/hifz-exam/madrasa.jpg',
        'logo' => 'images/hifz-exam/logo.jpg',

        'default_letterhead' => 'Campus 2',
        'letterheads' => [
            'Campus 1' => [
                'banner' => 'images/hifz-exam/banner-campus-1.png',
                'address' => '20-HC، واہ کینٹ',
            ],
            'Campus 2' => [
                'banner' => 'images/hifz-exam/banner-campus-2.png',
                'address' => 'اے بلاک، نیو سٹی فیز 2 ایکسٹینشن، واہ کینٹ',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Public website
    |--------------------------------------------------------------------------
    |
    | The three programmes shown on the website. Timings, fees and other
    | details are written by the madrasa in Admin > Website > Settings.
    |
    */
    'website' => [
        'programs' => [
            'hifz' => [
                'title' => 'حفظِ قرآن',
                'icon' => 'lucide:book-open',
                'summary' => 'قرآنِ مجید کو تجوید اور درست مخارج کے ساتھ مکمل زبانی یاد کرنا۔ روزانہ سبق، سبقی اور منزل کی ترتیب سے پڑھایا جاتا ہے۔',
                'points' => [
                    'روزانہ سبق، سبقی اور منزل',
                    'تجوید اور مخارج کی درستگی',
                    'ہر طالب علم کی روزانہ پیش رفت کا ریکارڈ',
                    'باقاعدہ امتحانات اور نتیجہ کارڈ',
                ],
            ],
            'gardan' => [
                'title' => 'گردان',
                'icon' => 'lucide:repeat',
                'summary' => 'حفظ مکمل کرنے والے طلباء کے لیے پورے قرآنِ مجید کی بار بار دہرائی، تاکہ حفظ پختہ اور ہمیشہ کے لیے محفوظ ہو جائے۔',
                'points' => [
                    'مکمل قرآنِ مجید کی دہرائی',
                    'منزل کی پختگی',
                    'روزانہ سننا اور جانچ',
                    'باقاعدہ امتحانات اور نتیجہ کارڈ',
                ],
            ],
            'tarjuma' => [
                'title' => 'ترجمۂ قرآن',
                'icon' => 'lucide:languages',
                'summary' => 'قرآنِ مجید کو سمجھ کر پڑھنا: لفظی اور بامحاورہ ترجمہ، تاکہ طالب علم اللہ کے کلام کا مفہوم جان سکے۔',
                'points' => [
                    'لفظی ترجمہ',
                    'بامحاورہ ترجمہ',
                    'قرآنی الفاظ کے معانی',
                    'آیات کا مفہوم',
                ],
            ],
        ],
    ],
];

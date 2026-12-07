<?php

// Messages d'erreur des formulaires en arabe (règles utilisées par UnivStage).
return [
    'accepted' => 'يجب قبول :attribute.',
    'confirmed' => 'تأكيد :attribute غير مطابق.',
    'date' => ':attribute ليس تاريخًا صحيحًا.',
    'after_or_equal' => 'يجب أن يكون :attribute بعد :date أو مساويًا له.',
    'after' => 'يجب أن يكون :attribute بعد :date.',
    'email' => 'يجب أن يكون :attribute عنوان بريد إلكتروني صحيحًا.',
    'exists' => ':attribute غير موجود.',
    'file' => 'يجب أن يكون :attribute ملفًا.',
    'image' => 'يجب أن يكون :attribute صورة.',
    'in' => 'قيمة :attribute غير صالحة.',
    'integer' => 'يجب أن يكون :attribute عددًا صحيحًا.',
    'max' => [
        'file' => 'يجب ألا يتجاوز حجم :attribute :max كيلوبايت.',
        'string' => 'يجب ألا يتجاوز :attribute :max حرفًا.',
        'numeric' => 'يجب ألا يتجاوز :attribute :max.',
    ],
    'mimes' => 'يجب أن يكون :attribute من نوع: :values.',
    'min' => [
        'string' => 'يجب أن يحتوي :attribute على :min أحرف على الأقل.',
        'numeric' => 'يجب أن يكون :attribute :min على الأقل.',
    ],
    'numeric' => 'يجب أن يكون :attribute رقمًا.',
    'regex' => 'صيغة :attribute غير صحيحة.',
    'required' => 'حقل :attribute مطلوب.',
    'string' => 'يجب أن يكون :attribute نصًا.',
    'unique' => ':attribute مستخدم بالفعل.',
    'custom' => [
        'telephone' => [
            'regex' => 'رقم غير صحيح: أدخل 8 أرقام تبدأ بـ 2 أو 3 أو 4 (مثال: 36 12 34 56)، مع أو بدون +222.',
        ],
    ],
    'attributes' => [
        'nom' => 'الاسم', 'prenom' => 'الاسم الشخصي', 'email' => 'البريد الإلكتروني',
        'password' => 'كلمة المرور', 'new_password' => 'كلمة المرور الجديدة', 'current_password' => 'كلمة المرور الحالية',
        'role' => 'نوع الحساب', 'telephone' => 'رقم واتساب', 'titre' => 'العنوان', 'description' => 'الوصف',
        'lieu' => 'المكان', 'date_debut' => 'تاريخ البداية', 'date_fin' => 'تاريخ النهاية', 'specialite' => 'التخصص',
        'cv' => 'السيرة الذاتية', 'photo' => 'الصورة', 'motivation' => 'الرسالة التحفيزية', 'contenu' => 'الرسالة',
    ],
];

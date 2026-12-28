<?php

return [
    'required' => 'حقل :attribute مطلوب.',
    'email' => 'يجب أن يكون :attribute بريدًا إلكترونيًا صالحًا.',
    'unique' => 'قيمة :attribute مستخدمة بالفعل.',
    'confirmed' => 'تأكيد :attribute غير مطابق.',
    'min' => ['string' => 'يجب أن يكون :attribute :min أحرف على الأقل.', 'numeric' => 'يجب ألا تقل قيمة :attribute عن :min.'],
    'max' => ['string' => 'يجب ألا يزيد :attribute عن :max حرفًا.', 'numeric' => 'يجب ألا تزيد قيمة :attribute عن :max.'],
    'in' => 'القيمة المختارة في :attribute غير صالحة.',
    'integer' => 'يجب أن يكون :attribute عددًا صحيحًا.',
    'boolean' => 'يجب أن تكون قيمة :attribute صحيحة أو خاطئة.',
    'exists' => 'القيمة المختارة في :attribute غير صالحة.',
    'numeric' => 'يجب أن يكون :attribute رقمًا.',
    'string' => 'يجب أن يكون :attribute نصًا.',
    'lowercase' => 'يجب أن يكون :attribute بحروف صغيرة.',
    'attributes' => [
        'name' => 'الاسم', 'email' => 'البريد الإلكتروني', 'password' => 'كلمة المرور',
        'phone' => 'الهاتف', 'country_id' => 'دولة التداول', 'account_type' => 'نوع الحساب',
        'parent_id' => 'الفئة الأم', 'position' => 'الترتيب', 'description' => 'الوصف',
    ],
];

<?php

declare(strict_types=1);
session_start();

// =========================================================================
// بيانات البورتفوليو الكاملة (مستخرجة من السيرة الذاتية + ملف Canva)
// ابحث عن كلمة "تعديل:" لتحديث الروابط أو صور المشاريع
// =========================================================================
$c = [
  'site'  => 'https://hasanshhade.com', // تعديل: ضع رابط موقعك الفعلي عند رفعه
  'brand' => 'Hasan Shhade',                   // تعديل: الاسم المختصر في الشعار

  'name' => [
    'en' => 'Hasan Shhade',
    'ar' => 'حسن شحادي',
  ],

  'role' => [
    'en' => 'Backend & Full-Stack Web Developer',
    'ar' => 'مطور واجهات خلفية ومواقع ويب متكاملة',
  ],

  'email'    => 'hasnshhade11@gmail.com',
  'phone'    => '+44 7859 340105',
  'location' => [
    'en' => ' Idlib, Syria',
    'ar' => 'إدلب، سوريا',
  ],

  'intro' => [
    'en' => 'A passionate Backend & Web Developer specializing in PHP & Laravel, creating digital solutions, scalable RESTful APIs, and seamless,modern user experiences.',
    'ar' => 'مطور واجهات خلفية ومواقع ويب شغوف بـ PHP وLaravel، أبني حلولاً رقمية وواجهات برمجية (RESTful APIs) قابلة للتوسع وتجارب مستخدم حديثة وسلسة.',
  ],

  'about' => [
    'en' => 'I am Hasan Shhade, a 2nd-year Information Engineering (IT) student at the University of Aleppo and a programmer passionate about developing digital solutions and creating seamless, modern user experiences. Specializing in PHP, Laravel, MySQL, and React, I build personal and professional projects that combine creativity with practical solutions—including educational platforms, digital tools, and interactive web applications. Beyond web development, I work with Windows Server and SQL Server environments and actively explore cybersecurity and Kali Linux tools.',
    'ar' => 'أنا حسن شحادي، طالب في السنة الثانية بهندسة المعلوماتية (IT) في جامعة حلب، ومبرمج شغوف بتطوير الحلول الرقمية وتصميم تجارب مستخدم حديثة وسلسة. أتخصص في PHP وLaravel وMySQL وReact، وأعمل على تطوير مشاريع احترافية وشخصية تجمع بين الإبداع والحلول العملية مثل المنصات التعليمية والأدوات الرقمية وتطبيقات الويب التفاعلية. إلى جانب تطوير الويب، أعمل في بيئات Windows Server وSQL Server وأهتم بالأمن السيبراني وأدوات Kali Linux.',
  ],

  'words' => [
    'en' => ['Laravel Systems', 'Scalable APIs', 'Modern Web Apps', 'Digital Solutions'],
    'ar' => ['أنظمة Laravel', 'واجهات APIs', 'تطبيقات ويب حديثة', 'حلولاً رقمية'],
  ],

  'hero_tags' => [
    ['en' => 'PHP & Laravel',      'ar' => 'PHP و Laravel'],
    ['en' => 'React & Next.js',    'ar' => 'React و Next.js'],
    ['en' => 'MySQL & SQLite',     'ar' => 'MySQL و SQLite'],
    ['en' => 'RESTful APIs',       'ar' => 'RESTful APIs'],
    ['en' => 'Cybersecurity',      'ar' => 'الأمن السيبراني'],
  ],

  // الإحصائيات — تعديل: يمكنك تعديل الأرقام حسب رغبتك
  'stats' => [
    [['en' => 'Completed Projects',    'ar' => 'مشروعاً منجزاً'],         7,  '+'],
    [['en' => 'Languages & Tools',     'ar' => 'لغة وأداة برمجية'],       16, '+'],
    [['en' => 'Training Certificates', 'ar' => 'شهادات تدريبية متخصصة'],  2,  ''],
    [['en' => 'Years Building Web',    'ar' => 'سنوات خبرة وتطوير'],      3,  '+'],
  ],

  // روابط التواصل الاجتماعي — تعديل: ضع روابط حساباتك الحقيقية مكان YOUR_USERNAME
  'social' => [
    ['key' => 'github',   'label' => 'GitHub',   'url' => 'https://github.com/hasan-sh1'],      // تعديل: رابط GitHub
    ['key' => 'linkedin', 'label' => 'LinkedIn', 'url' => 'https://linkedin.com/in/YOUR_USERNAME'], // تعديل: رابط LinkedIn
    ['key' => 'telegram', 'label' => 'Telegram', 'url' => 'https://t.me/U_Q_Y3'],            // تعديل: رابط Telegram
    ['key' => 'youtube',  'label' => 'YouTube',  'url' => 'https://youtube.com/@3_ynn1'],     // تعديل: رابط YouTube (أو احذف السطر)
  ],

  // الخدمات
  'services' => [
    [
      ['en' => 'Backend & RESTful APIs', 'ar' => 'تطوير الأنظمة الخلفية و APIs'],
      ['en' => 'Building secure, scalable backends with PHP & Laravel, JWT/OAuth authentication, and Spatie role-based permissions.', 'ar' => 'بناء أنظمة خلفية آمنة وقابلة للتوسع باستخدام PHP وLaravel مع مصادقة JWT/OAuth وإدارة الصلاحيات عبر Spatie.'],
    ],
    [
      ['en' => 'Interactive Web Applications', 'ar' => 'تطبيقات ويب تفاعلية'],
      ['en' => 'Developing modern, responsive interfaces with React, Next.js, HTML5, CSS3, and JavaScript focused on smooth UX.', 'ar' => 'تصميم وتطوير واجهات حديثة ومتجاوبة باستخدام React وNext.js وHTML5 وCSS3 وJavaScript مع تركيز على تجربة المستخدم.'],
    ],
    [
      ['en' => 'Databases & Server Setup', 'ar' => 'قواعد البيانات وإدارة السيرفرات'],
      ['en' => 'Designing and optimizing MySQL, SQLite, and SQL Server databases, plus Windows Server management and deployment.', 'ar' => 'تصميم وتحسين قواعد بيانات MySQL وSQLite وSQL Server، بالإضافة إلى إدارة بيئات Windows Server ونشر المشاريع.'],
    ],
    [
      ['en' => 'Web Security & Auditing', 'ar' => 'أمان الويب واختبار الثغرات'],
      ['en' => 'Applying secure coding practices and analyzing HTTP/API traffic using Kali Linux, Burp Suite, and Wireshark.', 'ar' => 'تطبيق معايير البرمجة الآمنة وفحص طلبات HTTP والـ API باستخدام Kali Linux وBurp Suite وWireshark.'],
    ],
  ],

  // المهارات والتقنيات (مدمجة من السيرة الذاتية + ملف Canva)
  'skills' => [
    [ ['en' => 'Backend & Web Development', 'ar' => 'تطوير الواجهات الخلفية والويب'], ['PHP', 'Laravel', 'RESTful APIs', 'JWT & OAuth', 'Spatie', 'React', 'Next.js', 'Bootstrap'] ],
    [ ['en' => 'Programming Languages', 'ar' => 'لغات البرمجة'], ['PHP', 'JavaScript', 'Python', 'C#', 'Java', 'C++', 'HTML5', 'CSS3'] ],
    [ ['en' => 'Mobile & Desktop Development', 'ar' => 'تطوير تطبيقات الموبايل وسطح المكتب'], ['Flutter', '.NET', 'JavaFX'] ],
    [ ['en' => 'Databases & Servers', 'ar' => 'قواعد البيانات والسيرفرات'], ['MySQL', 'SQLite', 'SQL Server', 'Windows Server', 'Database Design', 'Deployment'] ],
    [ ['en' => 'Cybersecurity & Networking', 'ar' => 'الأمن السيبراني والشبكات'], ['Kali Linux', 'Nmap', 'Wireshark', 'Burp Suite', 'Metasploit', 'SQLMap', 'Hydra'] ],
    [ ['en' => 'Office, Design & Professional Skills', 'ar' => 'الأوفيس والتصميم والمهارات المهنية'], ['Excel', 'Excel VBA', 'Word', 'Canva', 'Photoshop', 'Git & GitHub', 'Problem Solving', 'Teamwork'] ],
  ],

  // المشاريع — تعديل: أضف روابط repo و demo، وضع صور المشاريع في assets/img/ بنفس اسم الـ slug + .jpg
  'projects' => [
    [
      'slug'  => 'used-store', // صورة المشروع: assets/img/used-store.jpg
      'title' => ['en' => 'Used Products Marketplace (2025)', 'ar' => 'متجر المنتجات المستعملة (2025)'],
      'desc'  => [
        'en' => 'A Laravel platform allowing users to buy and sell used products easily—featuring product listing, image uploads, seller-buyer interaction, and admin moderation.',
        'ar' => 'منصة بـ Laravel تتيح للمستخدمين بيع وشراء المنتجات المستعملة بسهولة، تشمل إضافة المنتجات والصور والتفاعل بين البائع والمشتري مع إشراف المدير قبل النشر.',
      ],
      'tags'  => ['Laravel', 'PHP', 'MySQL', 'Bootstrap'],
      'repo'  => 'https://github.com/YOUR_USERNAME/used-products-store', // تعديل: رابط المستودع
      'demo'  => '#', // تعديل: رابط المعاينة
    ],
    [
      'slug'  => 'hospital-system', // صورة المشروع: assets/img/hospital-system.jpg
      'title' => ['en' => 'Hospital Management System', 'ar' => 'نظام إدارة المشافي'],
      'desc'  => [
        'en' => 'Comprehensive Laravel system for managing patients, appointments, invoicing, and Spatie role-based permissions, enhanced with an AI medical assistant.',
        'ar' => 'نظام متكامل بـ Laravel لإدارة المرضى والمواعيد والفواتير وصلاحيات المستخدمين عبر Spatie، مزوّد بمساعد طبي ذكي.',
      ],
      'tags'  => ['Laravel', 'MySQL', 'Spatie', 'AI API'],
      'repo'  => 'https://github.com/YOUR_USERNAME/hospital-management', // تعديل: رابط المستودع
      'demo'  => '#', // تعديل: رابط المعاينة
    ],
    [
      'slug'  => 'municipal-complaints', // صورة المشروع: assets/img/municipal-complaints.jpg
      'title' => ['en' => 'Municipal Complaints System (2024)', 'ar' => 'نظام شكاوى البلدية (2024)'],
      'desc'  => [
        'en' => 'Participated in developing a municipal complaints portal with an interactive, responsive interface that makes it easy for citizens to submit complaints and track their status.',
        'ar' => 'المشاركة في تطوير نظام شكاوى البلدية بواجهة تفاعلية متجاوبة تسهّل على المواطنين تقديم الشكاوى ومتابعة حالتها بوضوح.',
      ],
      'tags'  => ['HTML5', 'CSS3', 'PHP', 'Responsive'],
      'repo'  => 'https://github.com/YOUR_USERNAME/municipal-complaints', // تعديل: رابط المستودع
      'demo'  => '#', // تعديل: رابط المعاينة
    ],
    [
      'slug'  => 'erada-lms', // صورة المشروع: assets/img/erada-lms.jpg
      'title' => ['en' => 'Irada Educational Platform (2023)', 'ar' => 'منصة إرادة التعليمية (2023)'],
      'desc'  => [
        'en' => 'Integrated educational system focusing on interactive interfaces, automated reports, and certificates while improving user experience and data management.',
        'ar' => 'نظام تعليمي متكامل يركز على بناء واجهات تفاعلية وإصدار التقارير والشهادات مع تحسين تجربة المستخدم وإدارة البيانات.',
      ],
      'tags'  => ['PHP', 'Laravel', 'JavaScript', 'MySQL'],
      'repo'  => 'https://github.com/YOUR_USERNAME/irada-platform', // تعديل: رابط المستودع
      'demo'  => '#', // تعديل: رابط المعاينة
    ],
    [
      'slug'  => 'codeverse', // صورة المشروع: assets/img/codeverse.jpg
      'title' => ['en' => 'CodeVerse — Programmers World', 'ar' => 'CodeVerse — عالم المبرمجين'],
      'desc'  => [
        'en' => 'Modern educational web platform dedicated to learning programming with a sleek dark UI, structured learning paths, and interactive sections.',
        'ar' => 'منصة ويب تعليمية حديثة لتعلّم البرمجة بتصميم داكن عصري ومسارات تعليمية منظمة وأقسام تفاعلية.',
      ],
      'tags'  => ['HTML5', 'CSS3', 'JavaScript', 'UI/UX'],
      'repo'  => 'https://github.com/YOUR_USERNAME/codeverse', // تعديل: رابط المستودع
      'demo'  => '#', // تعديل: رابط المعاينة
    ],
    [
      'slug'  => 'inventory-system', // صورة المشروع: assets/img/inventory-system.jpg
      'title' => ['en' => 'Inventory Management System', 'ar' => 'نظام إدارة المستودعات والجرد'],
      'desc'  => [
        'en' => 'Internal warehouse tracking and stocktaking platform built with Laravel 12 & MySQL, supporting weekly Excel imports, role permissions, and A4 printable reports.',
        'ar' => 'منصة لإدارة المستودعات والجرد مبنية بـ Laravel 12 وMySQL، تدعم استيراد ملفات Excel الأسبوعية وإدارة الصلاحيات وتقارير طباعة A4.',
      ],
      'tags'  => ['Laravel 12', 'MySQL', 'Excel', 'Spatie'],
      'repo'  => 'https://github.com/YOUR_USERNAME/inventory-system', // تعديل: رابط المستودع
      'demo'  => '#', // تعديل: رابط المعاينة
    ],
    [
      'slug'  => 'smart-ecommerce', // صورة المشروع: assets/img/smart-ecommerce.jpg
      'title' => ['en' => 'Smart E-Commerce Platform', 'ar' => 'متجر إلكتروني ذكي'],
      'desc'  => [
        'en' => 'Full-stack e-commerce store powered by a Laravel 12 RESTful API backend and a fast Next.js frontend with clean product and order workflows.',
        'ar' => 'متجر إلكتروني متكامل يعتمد على واجهة خلفية بـ Laravel 12 API وواجهة أمامية سريعة بـ Next.js لإدارة المنتجات والطلبات.',
      ],
      'tags'  => ['Laravel 12', 'Next.js', 'REST API', 'MySQL'],
      'repo'  => 'https://github.com/YOUR_USERNAME/smart-ecommerce', // تعديل: رابط المستودع
      'demo'  => '#', // تعديل: رابط المعاينة
    ],
  ],

  // التعليم والشهادات التدريبية
  'education' => [
    [
      '2024 – Present',
      ['en' => 'College of Informatics Engineering (IT)', 'ar' => 'كلية الهندسة المعلوماتية (IT)'],
      ['en' => 'University of Aleppo — Currently in the 2nd year of studies.', 'ar' => 'جامعة حلب — طالب حالياً في السنة الثانية.'],
    ],
    [
      '2022 – 2024',
      ['en' => 'Computer Technical Institute', 'ar' => 'المعهد التقاني للحاسوب'],
      ['en' => 'University of Aleppo — Graduated with a strong foundation in programming and computer accounting.', 'ar' => 'جامعة حلب — تخرّجت بأساس قوي في البرمجة والمحاسبة الحاسوبية.'],
    ],
    [
      '2024 – 2025',
      ['en' => 'MAPS Organization Training', 'ar' => 'تدريب منظمة MAPS'],
      ['en' => 'Intensive hands-on Backend Development training specializing in Laravel.', 'ar' => 'تدريب عملي مكثف في تطوير الواجهات الخلفية باستخدام Laravel.'],
    ],
    [
      '2024',
      ['en' => '1000 Programmers Training', 'ar' => 'تدريب 1000 مبرمج'],
      ['en' => 'Specialized track in Backend Development with Laravel & Frontend with React.', 'ar' => 'مسار متخصص في تطوير الواجهات الخلفية بـ Laravel والأمامية بـ React.'],
    ],
  ],

  // المسيرة المهنية والخبرات
  'timeline' => [
    [
      '2025 – Present', // تعديل: تأكد من تاريخ البدء الفعلي
      ['en' => 'IT & Network Administration', 'ar' => 'إدارة تقنية المعلومات والشبكات'],
      ['en' => 'Managing Windows Server environments, SQL Server database connections, Al-Ameen accounting software deployment, and internal network security.', 'ar' => 'إدارة بيئات Windows Server وربط قواعد بيانات SQL Server وتشغيل برنامج الأمين المحاسبي، إضافةً إلى تأمين الشبكة الداخلية.'],
    ],
    [
      '2025',
      ['en' => 'Used Products Marketplace & Full-Stack Apps', 'ar' => 'متجر المنتجات المستعملة وتطبيقات متكاملة'],
      ['en' => 'Developing a full-featured Laravel marketplace, inventory systems with Laravel 12, and Next.js e-commerce solutions.', 'ar' => 'تطوير منصة بيع منتجات مستعملة بـ Laravel وأنظمة مستودعات بـ Laravel 12 ومتاجر إلكترونية بـ Next.js.'],
    ],
    [
      '2024',
      ['en' => 'Municipal Complaints System & Intensive Training', 'ar' => 'نظام شكاوى البلدية والتدريب المكثف'],
      ['en' => 'Built the interactive Municipal Complaints interface alongside completing MAPS and 1000 Programmers Laravel/React programs.', 'ar' => 'تطوير واجهة نظام شكاوى البلدية التفاعلية بالتوازي مع إتمام برنامجي MAPS و1000 مبرمج في Laravel وReact.'],
    ],
    [
      '2023',
      ['en' => 'Irada Educational Platform', 'ar' => 'منصة إرادة التعليمية'],
      ['en' => 'Participated in building an integrated educational platform with interactive UIs, reports, and certificates.', 'ar' => 'المشاركة في تطوير منصة إرادة كنظام تعليمي متكامل يشمل الواجهات التفاعلية والتقارير والشهادات.'],
    ],
  ],

  // نصوص واجهة المستخدم (UI)
  'ui' => [
    'skip'      => ['en' => 'Skip to projects',                    'ar' => 'تخطي إلى المشاريع'],
    'n_about'   => ['en' => 'About',                               'ar' => 'عني'],
    'n_serv'    => ['en' => 'Services',                            'ar' => 'خدماتي'],
    'n_skills'  => ['en' => 'Skills',                              'ar' => 'مهاراتي'],
    'n_work'    => ['en' => 'Projects',                            'ar' => 'أعمالي'],
    'n_exp'     => ['en' => 'Journey',                             'ar' => 'مسيرتي'],
    'n_contact' => ['en' => 'Contact',                             'ar' => 'تواصل معي'],
    'lang_aria' => ['en' => 'Switch language to Arabic',           'ar' => 'التبديل إلى اللغة الإنجليزية'],
    'avail'     => ['en' => 'Welcome to my professional portfolio','ar' => 'أهلاً بك في معرض أعمالي الاحترافي'],
    'build'     => ['en' => 'I build',                             'ar' => 'أبني'],
    'view'      => ['en' => 'View Projects',                       'ar' => 'استعراض أعمالي'],
    'hire'      => ['en' => 'Let’s Work Together',                 'ar' => 'لنعمل معاً'],
    'cv'        => ['en' => 'Download CV',                         'ar' => 'تحميل السيرة الذاتية'],
    'photo'     => ['en' => 'Add assets/img/me.jpg',               'ar' => 'أضف assets/img/me.jpg'],
    'h_about'   => ['en' => 'About Me',                            'ar' => 'نبذة عني'],
    'h_serv'    => ['en' => 'What I Do',                           'ar' => 'الخدمات التي أقدمها'],
    'h_skills'  => ['en' => 'Personal Skills & Tech',              'ar' => 'المهارات والتقنيات'],
    'h_work'    => ['en' => 'Professional & Personal Projects',    'ar' => 'المشاريع الاحترافية والشخصية'],
    'shot'      => ['en' => 'screenshot',                          'ar' => 'لقطة شاشة'],
    'repo'      => ['en' => 'Source Code',                         'ar' => 'الكود المصدري'],
    'demo'      => ['en' => 'Live Demo',                           'ar' => 'معاينة حية'],
    'h_edu'     => ['en' => 'Educational Background',              'ar' => 'التعليم والشهادات'],
    'h_exp'     => ['en' => 'My Journey',                          'ar' => 'المسيرة والخبرات'],
    'h_contact' => ['en' => 'Let’s Work Together',                 'ar' => 'لنعمل معاً'],
    'l_name'    => ['en' => 'Your Name',                           'ar' => 'الاسم الكامل'],
    'l_email'   => ['en' => 'Email Address',                       'ar' => 'البريد الإلكتروني'],
    'l_msg'     => ['en' => 'Message',                             'ar' => 'رسالتك'],
    'send'      => ['en' => 'Send Message',                        'ar' => 'إرسال الرسالة'],
    'sending'   => ['en' => 'Sending...',                          'ar' => 'جاري الإرسال...'],
    'fill'      => ['en' => 'Please fill in all fields correctly.','ar' => 'يرجى تعبئة جميع الحقول بشكل صحيح.'],
    'net'       => ['en' => 'Network error. Please try again.',    'ar' => 'حدث خطأ في الاتصال، يرجى المحاولة مجدداً.'],
    'rights'    => ['en' => 'All rights reserved.',                'ar' => 'جميع الحقوق محفوظة.'],
    'to_top'    => ['en' => 'Back to top',                         'ar' => 'العودة للأعلى'],
  ],
];

// Language: ?lang= > cookie > browser, default English
$L = $_COOKIE['lang'] ?? '';
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'ar'], true)) {
  setcookie('lang', $_GET['lang'], ['expires' => time() + 31536000, 'path' => '/', 'samesite' => 'Lax']);
  header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
  exit;
}
if (!in_array($L, ['en', 'ar'], true)) $L = str_starts_with(strtolower($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''), 'ar') ? 'ar' : 'en';
$O = $L === 'ar' ? 'en' : 'ar';
$dir = $L === 'ar' ? 'rtl' : 'ltr';
$_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(16));

function e($s): string
{
  return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}
function t($v): string
{
  global $L;
  return is_array($v) ? (string)($v[$L] ?? $v['en'] ?? '') : (string)$v;
}
function x($v): string
{
  return e(t($v));
}
function social_icon(string $k): string
{
  $p = [
    'github'   => '<path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/>',
    'linkedin' => '<path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>',
    'telegram' => '<path d="M23.91 3.79 20.3 20.84c-.25 1.21-.98 1.5-1.98.94l-5.47-4.03-2.64 2.54c-.29.29-.54.54-1.1.54l.39-5.58s10.15-9.17 10.15-9.17c.44-.39-.1-.61-.68-.22L6.62 13.03l-5.39-1.68c-1.17-.37-1.19-1.17.24-1.73L22.38 2.2c.97-.37 1.82.22 1.53 1.59z"/>',
    'youtube'  => '<path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>',
  ];
  $d = $p[$k] ?? '<path d="M10 13a5 5 0 0 0 7.07 0l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.07 0l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>';
  return '<svg class="ic ic-' . e($k) . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">' . $d . '</svg>';
}
function social_links(array $social): string
{
  $out = '<div class="socials">';
  foreach ($social as $s) {
    $k = (string)($s['key'] ?? 'link');
    $out .= '<a class="soc s-' . e($k) . '" href="' . e($s['url'] ?? '#') . '" target="_blank" rel="noopener" aria-label="' . x($s['label'] ?? $k) . '">'
      . social_icon($k) . '<span class="soc-tx">' . x($s['label'] ?? $k) . '</span></a>';
  }
  return $out . '</div>';
}
$u = $c['ui'];
$has = fn(string $f): bool => is_file(__DIR__ . '/assets/' . $f);
$name = t($c['name']);
$ld = [
  '@context' => 'https://schema.org',
  '@type' => 'Person',
  'name' => $name,
  'jobTitle' => t($c['role']),
  'url' => $c['site'],
  'address' => ['@type' => 'PostalAddress', 'addressLocality' => $c['location']['en']],
  'alumniOf' => 'University of Aleppo'
];
?>
<!doctype html>
<html lang="<?= $L ?>" dir="<?= $dir ?>">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= e($name) ?> | <?= x($c['role']) ?></title>
  <meta name="description" content="<?= x($c['intro']) ?>">
  <meta property="og:title" content="<?= e($name) ?> | <?= x($c['role']) ?>">
  <meta property="og:description" content="<?= x($c['intro']) ?>">
  <meta property="og:locale" content="<?= $L === 'ar' ? 'ar_AR' : 'en_US' ?>">
  <meta name="theme-color" content="#05050C">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;800&family=Sora:wght@400;600;800&family=JetBrains+Mono:wght@400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css?v=<?= @filemtime(__DIR__ . '/assets/style.css') ?: 1 ?>">
  <script type="application/ld+json">
    <?= json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
  </script>
</head>

<body>
  <div class="progress" aria-hidden="true"></div>
  <canvas id="wave" aria-hidden="true"></canvas>
  <div class="blob b1" aria-hidden="true"></div>
  <div class="blob b2" aria-hidden="true"></div>
  <div class="cur-dot" aria-hidden="true"></div>
  <div class="cur-ring" aria-hidden="true"></div>
  <a class="skip" href="#work"><?= x($u['skip']) ?></a>

  <header class="nav">
    <div class="wrap nav-in">
      <a class="logo gt" href="#top"><?= e($c['brand']) ?>&lt;/&gt;</a>
      <nav aria-label="Main">
        <a href="#about"><?= x($u['n_about']) ?></a>
        <a href="#services"><?= x($u['n_serv']) ?></a>
        <a href="#skills"><?= x($u['n_skills']) ?></a>
        <a href="#work"><?= x($u['n_work']) ?></a>
        <a href="#journey"><?= x($u['n_exp']) ?></a>
        <a class="nav-gallery" href="gallery.php"><span data-l="ar">المعرض</span><span data-l="en">Gallery</span></a>
        <a class="lang" id="lang" href="?lang=<?= $O ?>" hreflang="<?= $O ?>" lang="<?= $O ?>" aria-label="<?= x($u['lang_aria']) ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
            <circle cx="12" cy="12" r="9" />
            <path d="M3 12h18M12 3c3 3.2 3 14.8 0 18M12 3c-3 3.2-3 14.8 0 18" />
          </svg><?= $O === 'ar' ? 'العربية' : 'English' ?>
        </a>
        <a class="btn sm" href="#contact"><?= x($u['n_contact']) ?></a>
      </nav>
    </div>
  </header>

  <main id="top">
    <section class="hero wrap">
      <div class="hero-txt">
        <p class="chip"><i></i> <?= x($u['avail']) ?></p>
        <h1>
          <span class="pre"><?= x($u['build']) ?></span>
          <span class="gt" id="typed" data-words='<?= e(json_encode($c['words'][$L], JSON_UNESCAPED_UNICODE)) ?>'><?= e($c['words'][$L][0]) ?></span>
        </h1>
        <p class="lead"><?= x($c['intro']) ?></p>
        <div class="cta">
          <a class="btn" href="#work"><?= x($u['view']) ?></a>
          <a class="btn ghost" href="#contact"><?= x($u['hire']) ?></a>
          <!-- ضع ملفك باسم assets/Hasan_Shhade_CV.pdf ليعمل زر تحميل السيرة الذاتية -->
          <a class="btn ghost" href="assets/Hasan_Shhade_CV.pdf" download><?= x($u['cv']) ?></a>
          <a class="btn ghost gallery-shortcut" href="gallery.php"><span data-l="ar">معرضي الإبداعي</span><span data-l="en">Creative Gallery</span></a>
        </div>
        <ul class="hchips">
          <?php foreach ($c['hero_tags'] as $tg): ?>
            <li><?= x($tg) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="orb">
        <div class="ring">
          <?php /* تعديل: احفظ صورتك المعدّلة بألوان النيون داخل assets/img/me.jpg */ ?>
          <?php if ($has('img/me.jpeg')): ?>
            <img src="assets/img/me.jpeg" alt="<?= e($name) ?>" width="440" height="440">
          <?php else: ?>
            <span><?= x($u['photo']) ?></span>
          <?php endif; ?>
        </div>
        <span class="tag t1">Laravel</span>
        <span class="tag t2">PHP</span>
        <span class="tag t3">MySQL</span>
      </div>
    </section>

    <section class="wrap">
      <div class="stats glass">
        <?php foreach ($c['stats'] as [$label, $n, $suf]): ?>
          <div>
            <b><span data-count="<?= (int)$n ?>">0</span><?= e($suf) ?></b>
            <span class="sl"><?= x($label) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section id="about" class="wrap sec">
      <h2><?= x($u['h_about']) ?></h2>
      <div class="about">
        <p><?= x($c['about']) ?></p>
        <?= social_links($c['social']) ?>
      </div>
    </section>

    <section id="services" class="wrap sec">
      <h2><?= x($u['h_serv']) ?></h2>
      <div class="svcs">
        <?php foreach ($c['services'] as [$st, $sd]): ?>
          <article class="card svc">
            <h3><?= x($st) ?></h3>
            <p><?= x($sd) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section id="skills" class="wrap sec">
      <h2><?= x($u['h_skills']) ?></h2>
      <div class="svcs">
        <?php foreach ($c['skills'] as [$gt, $items]): ?>
          <div class="glass skg">
            <h3><?= x($gt) ?></h3>
            <ul class="tags">
              <?php foreach ($items as $i): ?>
                <li><?= x($i) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section id="work" class="wrap sec">
      <h2><?= x($u['h_work']) ?></h2>
      <div class="cards">
        <?php foreach ($c['projects'] as $p): ?>
          <article class="card">
            <div class="pv">
              <?php if ($has('img/' . $p['slug'] . '.jpg')): ?>
                <img src="assets/img/<?= e($p['slug']) ?>.jpg" alt="<?= x($p['title']) ?> <?= x($u['shot']) ?>" loading="lazy" width="640" height="400">
              <?php else: ?>
                <b class="gt"><?= e(mb_substr(t($p['title']), 0, 2)) ?></b>
              <?php endif; ?>
            </div>
            <h3><?= x($p['title']) ?></h3>
            <p><?= x($p['desc']) ?></p>
            <ul class="tags">
              <?php foreach ($p['tags'] as $tg): ?>
                <li><?= e($tg) ?></li>
              <?php endforeach; ?>
            </ul>
            <div class="row">
              <a class="btn ghost sm" href="<?= e($p['repo']) ?>" target="_blank" rel="noopener"><?= x($u['repo']) ?></a>
              <?php if (!empty($p['demo']) && $p['demo'] !== '#'): ?>
                <a class="btn sm" href="<?= e($p['demo']) ?>" target="_blank" rel="noopener noreferrer"><?= x($u['demo']) ?></a>
              <?php else: ?>
                <span class="btn sm demo-pending" aria-disabled="true" title="أضف رابط الموقع داخل مصفوفة المشاريع"> <span data-l="ar">أضف رابط العرض</span><span data-l="en">Add live URL</span></span>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section id="education" class="wrap sec">
      <h2><?= x($u['h_edu']) ?></h2>
      <div class="svcs">
        <?php foreach ($c['education'] as [$w, $et, $ed]): ?>
          <div class="glass edi">
            <time><?= e($w) ?></time>
            <h3><?= x($et) ?></h3>
            <?php if (t($ed) !== ''): ?><p><?= x($ed) ?></p><?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section id="journey" class="wrap sec">
      <h2><?= x($u['h_exp']) ?></h2>
      <ol class="tl">
        <?php foreach ($c['timeline'] as [$w, $tt, $td]): ?>
          <li class="rv">
            <time><?= e($w) ?></time>
            <h3><?= x($tt) ?></h3>
            <p><?= x($td) ?></p>
          </li>
        <?php endforeach; ?>
      </ol>
    </section>

    <section id="contact" class="wrap sec">
      <h2><?= x($u['h_contact']) ?></h2>
      <div class="contact">
        <div class="info">
          <a class="big gt" href="mailto:<?= e($c['email']) ?>"><?= e($c['email']) ?></a>
          <p><?= x($c['location']) ?></p>
          <?php if ($c['phone'] !== ''): ?>
            <div class="phone-actions" dir="ltr">
              <a class="phone-number" href="tel:<?= e(preg_replace('/\s+/', '', $c['phone'])) ?>"><?= e($c['phone']) ?></a>
              <a class="whatsapp-link" href="https://wa.me/message/XF4WIOXQHN4JC1" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">                <svg viewBox="0 0 24 24" aria-hidden="true" fill="currentColor"><path d="M20.52 3.48A11.86 11.86 0 0 0 12.08 0C5.5 0 .14 5.35.14 11.94c0 2.1.55 4.15 1.6 5.96L0 24l6.26-1.64a11.9 11.9 0 0 0 5.81 1.48h.01c6.58 0 11.94-5.36 11.94-11.94a11.86 11.86 0 0 0-3.5-8.42ZM12.08 21.8a9.9 9.9 0 0 1-5.05-1.38l-.36-.21-3.72.98.99-3.63-.24-.37a9.84 9.84 0 0 1-1.52-5.25c0-5.47 4.45-9.92 9.92-9.92a9.86 9.86 0 0 1 7.02 2.91 9.86 9.86 0 0 1 2.9 7.01c0 5.47-4.45 9.92-9.92 9.92Zm5.44-7.43c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.47-.89-.79-1.49-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.49s1.07 2.89 1.22 3.09c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.5 1.69.64.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35Z"/></svg>
                <span>WhatsApp</span>
              </a>
            </div>
          <?php endif; ?>
          <?= social_links($c['social']) ?>
        </div>
        <form id="cf" class="glass form" action="contact.php" method="post" novalidate data-sending="<?= x($u['sending']) ?>" data-fill="<?= x($u['fill']) ?>" data-net="<?= x($u['net']) ?>">
          <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
          <input type="hidden" name="lang" value="<?= $L ?>">
          <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
          <label for="n"><?= x($u['l_name']) ?></label>
          <input id="n" name="name" required maxlength="80" autocomplete="name">
          <label for="m"><?= x($u['l_email']) ?></label>
          <input id="m" name="email" type="email" required autocomplete="email" dir="ltr">
          <label for="g"><?= x($u['l_msg']) ?></label>
          <textarea id="g" name="message" rows="5" required minlength="10" maxlength="3000"></textarea>
          <div class="row end">
            <span id="st" role="status" aria-live="polite"></span>
            <button class="btn" type="submit"><?= x($u['send']) ?></button>
          </div>
        </form>
      </div>
    </section>
  </main>

  <footer class="wrap foot">
    <span class="gt"><?= e($c['brand']) ?>&lt;/&gt;</span>
    <span>&copy; <?= date('Y') ?> <?= e($name) ?>. <?= x($u['rights']) ?></span>
  </footer>

  <a class="top" href="#top" aria-label="<?= x($u['to_top']) ?>" title="<?= x($u['to_top']) ?>">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <path d="M12 19V5M5 12l7-7 7 7" />
    </svg>
  </a>

  <script src="assets/main.js?v=<?= @filemtime(__DIR__ . '/assets/main.js') ?: 1 ?>" defer></script>
</body>

</html>
<?php
declare(strict_types=1);
session_start();

$projects = [
  [
    'slug'  => 'used-store', // يبحث تلقائياً عن used-store.(png|jpg|jpeg|webp) أو أضف 'img' => 'اسم_الصورة.png'
    'title' => ['en' => 'Used Products Marketplace (2025)', 'ar' => 'متجر المنتجات المستعملة (2025)'],
    'img'   => 'suqna.png',
    'desc'  => [
      'en' => 'A Laravel platform where users buy and sell used products: listings, image uploads, seller-buyer interaction and admin moderation before publishing.',
      'ar' => 'منصة بـ Laravel تتيح للمستخدمين بيع وشراء المنتجات المستعملة بسهولة، تشمل إضافة المنتجات والصور والتفاعل بين البائع والمشتري مع إشراف المدير قبل النشر.',
    ],
    'tags' => ['Laravel', 'PHP', 'MySQL', 'Bootstrap'],
    'repo' => 'https://github.com/Anas-Almbark/Souqna',
    'demo' => '#',
  ],
  [
    'slug'  => 'hospital-system',
    'title' => ['en' => 'Hospital Management System', 'ar' => 'نظام إدارة المشافي'],
    'img'   => 'hms.png',
    'desc'  => [
      'en' => 'Laravel system for patients, appointments, invoicing and Spatie role-based permissions, with an AI medical assistant.',
      'ar' => 'نظام متكامل بـ Laravel لإدارة المرضى والمواعيد والفواتير وصلاحيات المستخدمين عبر Spatie، مزوّد بمساعد طبي ذكي.',
    ],
    'tags' => ['Laravel 11', 'MySQL', 'Spatie', 'AI API'],
    'repo' => 'https://github.com/Anas-Almbark/MediCare-Hospital-Management-System',
    'demo' => '#',
  ],
  [
    'slug'  => 'municipal-complaints',
    'title' => ['en' => 'Municipal Complaints System (2024)', 'ar' => 'نظام شكاوى البلدية (2024)'],
    'img'   => 'complaints.png',
    'desc'  => [
      'en' => 'Co-developed a municipal complaints portal with a responsive interface that lets citizens submit complaints and track their status.',
      'ar' => 'المشاركة في تطوير نظام شكاوى البلدية بواجهة تفاعلية متجاوبة تسهّل على المواطنين تقديم الشكاوى ومتابعة حالتها بوضوح.',
    ],
    'tags' => ['HTML5', 'CSS3', 'PHP', 'Responsive', 'MySQL'],
    'repo' => 'https://github.com/hasan-sh1/Municipal-complaints',
    'demo' => 'https://complaints-system.free.nf/',
  ],
  [
    'slug'  => 'erada-lms',
    'title' => ['en' => 'Irada Educational Platform (2023)', 'ar' => 'منصة إرادة التعليمية (2023)'],
    'img'   => 'erada.png',
    'desc'  => [
      'en' => 'Integrated educational system with interactive interfaces, automated reports and certificates, focused on user experience and data management.',
      'ar' => 'نظام تعليمي متكامل يركز على بناء واجهات تفاعلية وإصدار التقارير والشهادات مع تحسين تجربة المستخدم وإدارة البيانات.',
    ],
    'tags' => ['PHP', 'JavaScript', 'MySQL'],
    'repo' => 'https://github.com/hasan-sh1/Online-education-platform',
    'demo' => 'https://eradacom.free.nf/index.php?i=1',
  ],
  [
    'slug'  => 'codeverse',
    'title' => ['en' => 'CodeVerse: Programmers World', 'ar' => 'CodeVerse: عالم المبرمجين'],
    'img'   => 'pr1.png',
    'desc'  => [
      'en' => 'Modern educational platform for learning programming, with a sleek dark UI, structured learning paths and interactive sections.',
      'ar' => 'منصة ويب تعليمية حديثة لتعلّم البرمجة بتصميم داكن عصري ومسارات تعليمية منظمة وأقسام تفاعلية.',
    ],
    'tags' => ['HTML5', 'CSS3', 'JavaScript', 'UI/UX'],
    'repo' => 'https://github.com/hasan-sh1/for_my_future',
    'demo' => 'https://hasan-sh1.github.io/for_my_future/',
  ],
  [
  'slug'  => 'barbershop-page',
  'title' => ['en' => 'Barbershop Digital Storefront', 'ar' => 'صفحة تعريفية لصالون حلاقة'],
  'img' =>'karizma.png',
  'desc'  => [
    'en' => 'A modern, mobile-first landing page for a barbershop featuring direct contact links, social channels, and salon location.',
    'ar' => 'صفحة تعريفية عصرية ومتجاوبة مع الهواتف لصالون حلاقة، تجمع روابط التواصل المباشر وحسابات السوشيال ميديا وموقع الصالون.',
  ],
  'tags' => ['HTML5', 'CSS3', 'Responsive', 'UI/UX'],
  'repo' => '#',
  'demo' => 'https://hasan-sh1.github.io/Karizma/',
],
[
  'slug'  => 'clothing-store-page',
  'title' => ['en' => 'Clothing Store Landing Page', 'ar' => 'واجهة تعريفية لمتجر ألبسة'],
  'img' => 'clothstore.png',
  'desc'  => [
    'en' => 'A sleek, single-page landing website for a clothing store that unifies all social media channels and direct customer contact links in one mobile-friendly hub.',
    'ar' => 'صفحة هبوط عصرية من صفحة واحدة لمتجر ألبسة، تجمع جميع حسابات التواصل الاجتماعي وروابط التواصل المباشر مع العملاء في واجهة متجاوبة مع الهواتف.',
  ],
  'tags' => ['HTML5', 'CSS3', 'Responsive', 'UI/UX'],
  'repo' => '#',
  'demo' => 'https://hasan-sh1.github.io/al-abd-store/',
],
[
  'slug'  => 'wedding-invitation',
  'title' => ['en' => 'Digital Wedding Invitation', 'ar' => 'بطاقة دعوة زفاف إلكترونية'],
  'img' => 'wedd.png',
  'desc'  => [
    'en' => 'An interactive, bilingual (AR/EN) digital wedding invitation featuring an animated reveal, background music toggle, live countdown timer, and Google Maps venue directions.',
    'ar' => 'بطاقة دعوة زفاف إلكترونية تفاعلية ثنائية اللغة (عربي/إنجليزي)، تضم شاشة فتح متحركة، تشغيل موسيقى خلفية، عداداً تنازلياً حياً، ورابطاً مباشراً لموقع الصالة على خرائط Google.',
  ],
  'tags' => ['HTML5', 'CSS3', 'JavaScript', 'UI/UX'],
  'repo' => '#', 
  'demo' => 'https://hasan-sh1.github.io/wedding-invitation/',
],
  [
    'slug'  => 'inventory-system',
    'title' => ['en' => 'Inventory Management System', 'ar' => 'نظام إدارة المستودعات والجرد'],
    'img' => 'inv.png',
    'desc'  => [
      'en' => 'Warehouse tracking and stocktaking platform on Laravel 12 and MySQL: weekly Excel imports, role permissions and printable A4 reports.',
      'ar' => 'منصة لإدارة المستودعات والجرد مبنية بـ Laravel 12 وMySQL، تدعم استيراد ملفات Excel الأسبوعية وإدارة الصلاحيات وتقارير طباعة A4.',
    ],
    'tags' => ['Laravel 12','PHP', 'MySQL', 'Excel', 'Spatie', 'Telwind CSS','Chart.js'],
    'repo' => 'https://github.com/YOUR_USERNAME/inventory-system',
    'demo' => '#',
  ],
  [
    'slug'  => 'smart-ecommerce',
    'title' => ['en' => 'Smart E-Commerce Platform', 'ar' => 'متجر إلكتروني ذكي'],
    'desc'  => [
      'en' => 'Full-stack store with a Laravel 12 REST API backend and a fast Next.js frontend for products and orders.',
      'ar' => 'متجر إلكتروني متكامل يعتمد على واجهة خلفية بـ Laravel 12 API وواجهة أمامية سريعة بـ Next.js لإدارة المنتجات والطلبات.',
    ],
    'tags' => ['Laravel 12', 'Next.js', 'REST API', 'MySQL'],
    'repo' => 'https://github.com/YOUR_USERNAME/smart-ecommerce',
    'demo' => '#',
  ],
];

$c = [
  'site'      => 'https://hasanshhade.com', // replace with the real address once published
  'brand'     => 'Hasan Shhade',
  'form_mode' => 'mailto',                  // 'mailto' = opens the visitor's email app; 'server' = contact.php
  'name'      => ['en' => 'Hasan Shhade', 'ar' => 'حسن شحادي'],
  'role'      => ['en' => 'Backend & Full-Stack Web Developer', 'ar' => 'مطور واجهات خلفية ومواقع ويب متكاملة'],
  'email'     => 'hasnshhade11@gmail.com',
  'phone'     => '+44 7859 340105',         // kept for you, NOT shown on the site
  'location'  => ['en' => 'Idlib, Syria', 'ar' => 'إدلب، سوريا'],

  'intro' => [
    'en' => 'A passionate Backend & Web Developer specializing in PHP & Laravel, creating digital solutions, scalable RESTful APIs and seamless, modern user experiences.',
    'ar' => 'مطور واجهات خلفية ومواقع ويب شغوف بـ PHP وLaravel، أبني حلولاً رقمية وواجهات برمجية (RESTful APIs) قابلة للتوسع وتجارب مستخدم حديثة وسلسة.',
  ],
  'about' => [
    'en' => 'I am Hasan Shhade, a 4th-year Informatics Engineering (IT) student at the University of Aleppo and a programmer passionate about digital solutions and seamless, modern user experiences. Specializing in PHP, Laravel, MySQL and React, I build personal and professional projects that combine creativity with practical solutions, including educational platforms, digital tools and interactive web applications. Beyond web development, I work with Windows Server and SQL Server environments and actively explore cybersecurity and Kali Linux tools.',
    'ar' => 'أنا حسن شحادي، طالب في السنة الرابعة بهندسة المعلوماتية (IT) في جامعة حلب، ومبرمج شغوف بتطوير الحلول الرقمية وتصميم تجارب مستخدم حديثة وسلسة. أتخصص في PHP وLaravel وMySQL وReact، وأعمل على تطوير مشاريع احترافية وشخصية تجمع بين الإبداع والحلول العملية مثل المنصات التعليمية والأدوات الرقمية وتطبيقات الويب التفاعلية. إلى جانب تطوير الويب، أعمل في بيئات Windows Server وSQL Server وأهتم بالأمن السيبراني وأدوات Kali Linux.',
  ],
  'words' => [
    'en' => ['Laravel Systems', 'Scalable APIs', 'Modern Web Apps', 'Digital Solutions'],
    'ar' => ['أنظمة Laravel', 'واجهات APIs', 'تطبيقات ويب حديثة', 'حلولاً رقمية'],
  ],
  'hero_tags' => [
    ['en' => 'PHP & Laravel', 'ar' => 'PHP و Laravel'],
    ['en' => 'React & Next.js', 'ar' => 'React و Next.js'],
    ['en' => 'MySQL & SQLite', 'ar' => 'MySQL و SQLite'],
    ['en' => 'RESTful APIs', 'ar' => 'RESTful APIs'],
    ['en' => 'Cybersecurity', 'ar' => 'الأمن السيبراني'],
  ],
  'stats' => [
    [['en' => 'Completed Projects', 'ar' => 'مشاريع منجزة'], count($projects), ''],
    [['en' => 'Languages & Tools', 'ar' => 'لغة وأداة برمجية'], 16, '+'],
    [['en' => 'Training Certificates', 'ar' => 'شهادات تدريبية'], 3, ''],
    [['en' => 'Years Building Web', 'ar' => 'سنوات من تطوير الويب'], 3, '+'],
  ],
  'social' => [
    ['key' => 'github',   'label' => 'GitHub',   'url' => 'https://github.com/hasan-sh1'],
    ['key' => 'linkedin', 'label' => 'LinkedIn', 'url' => 'https://linkedin.com/in/YOUR_USERNAME'],
    ['key' => 'telegram', 'label' => 'Telegram', 'url' => 'https://t.me/U_Q_Y3'],
    ['key' => 'youtube',  'label' => 'YouTube',  'url' => 'https://youtube.com/@3_ynn1'],
    ['key' => 'whatsApp', 'label' => 'WhatsApp', 'url' => 'https://wa.me/message/XF4WIOXQHN4JC1'],
  ],
  'services' => [
    [['en' => 'Backend & RESTful APIs', 'ar' => 'تطوير الأنظمة الخلفية و APIs'],
     ['en' => 'Secure, scalable backends with PHP & Laravel, JWT/OAuth authentication and Spatie role-based permissions.', 'ar' => 'بناء أنظمة خلفية آمنة وقابلة للتوسع باستخدام PHP وLaravel مع مصادقة JWT/OAuth وإدارة الصلاحيات عبر Spatie.']],
    [['en' => 'Interactive Web Applications', 'ar' => 'تطبيقات ويب تفاعلية'],
     ['en' => 'Modern, responsive interfaces with React, Next.js, HTML5, CSS3 and JavaScript, focused on smooth UX.', 'ar' => 'تصميم وتطوير واجهات حديثة ومتجاوبة باستخدام React وNext.js وHTML5 وCSS3 وJavaScript مع تركيز على تجربة المستخدم.']],
    [['en' => 'Databases & Server Setup', 'ar' => 'قواعد البيانات وإدارة السيرفرات'],
     ['en' => 'Designing and optimizing MySQL, SQLite and SQL Server databases, plus Windows Server management and deployment.', 'ar' => 'تصميم وتحسين قواعد بيانات MySQL وSQLite وSQL Server، بالإضافة إلى إدارة بيئات Windows Server ونشر المشاريع.']],
    [['en' => 'Web Security & Auditing', 'ar' => 'أمان الويب واختبار الثغرات'],
     ['en' => 'Secure coding practices and analysis of HTTP/API traffic with Kali Linux, Burp Suite and Wireshark.', 'ar' => 'تطبيق معايير البرمجة الآمنة وفحص طلبات HTTP والـ API باستخدام Kali Linux وBurp Suite وWireshark.']],
  ],
  'skills' => [
    [['en' => 'Backend & Web Development', 'ar' => 'تطوير الواجهات الخلفية والويب'], ['PHP', 'Laravel', 'RESTful APIs', 'JWT & OAuth', 'Spatie', 'React', 'Next.js', 'Bootstrap', 'Tailwind CSS']],
    [['en' => 'Programming Languages', 'ar' => 'لغات البرمجة'], ['PHP', 'JavaScript', 'Python', 'C#', 'Java', 'C++', 'HTML5', 'CSS3']],
    [['en' => 'Mobile & Desktop Development', 'ar' => 'تطوير تطبيقات الموبايل وسطح المكتب'], ['Flutter', '.NET', 'JavaFX']],
    [['en' => 'Databases & Servers', 'ar' => 'قواعد البيانات والسيرفرات'], ['MySQL', 'SQLite', 'SQL Server', 'Windows Server', 'Database Design', 'Deployment']],
    [['en' => 'Cybersecurity & Networking', 'ar' => 'الأمن السيبراني والشبكات'], ['Kali Linux', 'Nmap', 'Wireshark', 'Burp Suite', 'Metasploit', 'SQLMap', 'Hydra']],
    [['en' => 'Office, Design & Professional Skills', 'ar' => 'الأوفيس والتصميم والمهارات المهنية'], ['Excel', 'Excel VBA', 'Word', 'Canva', 'Photoshop', 'Git & GitHub', ['en' => 'Problem Solving', 'ar' => 'حل المشكلات'], ['en' => 'Teamwork', 'ar' => 'العمل الجماعي']]],
  ],
  'projects' => $projects,
  'education' => [
    ['2024 – Present', ['en' => 'College of Informatics Engineering (IT)', 'ar' => 'كلية الهندسة المعلوماتية (IT)'],
     ['en' => 'University of Aleppo. Currently in the 4th year.', 'ar' => 'جامعة حلب. طالب حالياً في السنة الرابعة.']],
    ['2022 – 2024', ['en' => 'Computer Technical Institute', 'ar' => 'المعهد التقاني للحاسوب'],
     ['en' => 'University of Aleppo. Graduated with a strong foundation in programming and computer accounting.', 'ar' => 'جامعة حلب. تخرّجت بأساس قوي في البرمجة والمحاسبة الحاسوبية.']],
    ['2026', ['en' => 'Cyberior Training', 'ar' => 'تدريب منصة Cyberior'],
     ['en' => 'Cybersecurity Training focusing on web and network security fundamentals.', 'ar' => 'تدريب متخصص في الأمن السيبراني وأساسيات أمن الويب والشبكات.']],
    ['2024 – 2025', ['en' => 'MAPS Organization Training', 'ar' => 'تدريب منظمة MAPS'],
     ['en' => 'Intensive hands-on Backend Development training specializing in Laravel.', 'ar' => 'تدريب عملي مكثف في تطوير الواجهات الخلفية باستخدام Laravel.']],
    ['2024', ['en' => '1000 Programmers Training', 'ar' => 'تدريب 1000 مبرمج'],
     ['en' => 'Specialized track in Backend Development with Laravel and Frontend with React.', 'ar' => 'مسار متخصص في تطوير الواجهات الخلفية بـ Laravel والأمامية بـ React.']],
  ],
  'timeline' => [
    ['2025 – Present', ['en' => 'IT & Network Administration', 'ar' => 'إدارة تقنية المعلومات والشبكات'],
     ['en' => 'Managing Windows Server environments, SQL Server database connections, Al-Ameen accounting software deployment and internal network security.', 'ar' => 'إدارة بيئات Windows Server وربط قواعد بيانات SQL Server ونشر برنامج المحاسبة «الأمين» إضافةً إلى تأمين الشبكة الداخلية.']],
    ['2025', ['en' => 'Used Products Marketplace & Full-Stack Apps', 'ar' => 'متجر المنتجات المستعملة وتطبيقات متكاملة'],
     ['en' => 'Developing a full-featured Laravel marketplace, inventory systems with Laravel 12 and Next.js e-commerce solutions.', 'ar' => 'تطوير منصة بيع منتجات مستعملة بـ Laravel وأنظمة مستودعات بـ Laravel 12 ومتاجر إلكترونية بـ Next.js.']],
    ['2024', ['en' => 'Municipal Complaints System & Intensive Training', 'ar' => 'نظام شكاوى البلدية والتدريب المكثف'],
     ['en' => 'Built the interactive Municipal Complaints interface while completing the MAPS and 1000 Programmers Laravel/React programs.', 'ar' => 'تطوير واجهة نظام شكاوى البلدية التفاعلية بالتوازي مع إتمام برنامجي MAPS و1000 مبرمج في Laravel وReact.']],
    ['2023', ['en' => 'Irada Educational Platform', 'ar' => 'منصة إرادة التعليمية'],
     ['en' => 'Took part in building an integrated educational platform with interactive UIs, reports and certificates.', 'ar' => 'المشاركة في تطوير منصة إرادة كنظام تعليمي متكامل يشمل الواجهات التفاعلية والتقارير والشهادات.']],
  ],
  'ui' => [
    'skip'        => ['en' => 'Skip to projects', 'ar' => 'تخطي إلى المشاريع'],
    'n_about'     => ['en' => 'About', 'ar' => 'عني'],
    'n_serv'      => ['en' => 'Services', 'ar' => 'خدماتي'],
    'n_skills'    => ['en' => 'Skills', 'ar' => 'مهاراتي'],
    'n_work'      => ['en' => 'Projects', 'ar' => 'أعمالي'],
    'n_exp'       => ['en' => 'Journey', 'ar' => 'مسيرتي'],
    'n_contact'   => ['en' => 'Contact', 'ar' => 'تواصل معي'],
    'gallery'     => ['en' => 'Gallery', 'ar' => 'المعرض'],
    'gallery_cta' => ['en' => 'Creative Gallery', 'ar' => 'معرضي الإبداعي'],
    'lang_aria'   => ['en' => 'Switch language to Arabic', 'ar' => 'التبديل إلى اللغة الإنجليزية'],
    'avail'       => ['en' => 'Welcome to my professional portfolio', 'ar' => 'أهلاً بك في معرض أعمالي الاحترافي'],
    'build'       => ['en' => 'I build', 'ar' => 'أبني'],
    'view'        => ['en' => 'View Projects', 'ar' => 'استعراض أعمالي'],
    'hire'        => ['en' => 'Let’s Work Together', 'ar' => 'لنعمل معاً'],
    'cv'          => ['en' => 'Download CV', 'ar' => 'تحميل السيرة الذاتية'],
    'h_about'     => ['en' => 'About Me', 'ar' => 'نبذة عني'],
    'h_serv'      => ['en' => 'What I Do', 'ar' => 'الخدمات التي أقدمها'],
    'h_skills'    => ['en' => 'Skills & Technologies', 'ar' => 'المهارات والتقنيات'],
    'h_work'      => ['en' => 'Projects', 'ar' => 'المشاريع'],
    'shot'        => ['en' => 'screenshot', 'ar' => 'لقطة شاشة'],
    'repo'        => ['en' => 'Source Code', 'ar' => 'الكود المصدري'],
    'demo'        => ['en' => 'Live Demo', 'ar' => 'معاينة حية'],
    'soon'        => ['en' => 'Links coming soon', 'ar' => 'الروابط قريباً'],
    'h_edu'       => ['en' => 'Education & Certificates', 'ar' => 'التعليم والشهادات'],
    'h_exp'       => ['en' => 'My Journey', 'ar' => 'المسيرة والخبرات'],
    'h_contact'   => ['en' => 'Get in Touch', 'ar' => 'تواصل معي'],
    'm_email'     => ['en' => 'Email', 'ar' => 'البريد الإلكتروني'],
    'm_wa'        => ['en' => 'WhatsApp', 'ar' => 'واتساب'],
    'm_wa_cta'    => ['en' => 'Chat with me', 'ar' => 'راسلني مباشرة'],
    'm_tg'        => ['en' => 'Telegram', 'ar' => 'تيليغرام'],
    'copy'        => ['en' => 'Copy', 'ar' => 'نسخ'],
    'copied'      => ['en' => 'Copied', 'ar' => 'تم النسخ'],
    'copy_aria'   => ['en' => 'Copy email address', 'ar' => 'نسخ عنوان البريد'],
    'l_name'      => ['en' => 'Your Name', 'ar' => 'الاسم الكامل'],
    'l_email'     => ['en' => 'Email Address', 'ar' => 'البريد الإلكتروني'],
    'l_msg'       => ['en' => 'Message', 'ar' => 'رسالتك'],
    'send'        => ['en' => 'Send Message', 'ar' => 'إرسال الرسالة'],
    'hint'        => ['en' => 'This opens your email app with the message ready to send.', 'ar' => 'سيفتح تطبيق البريد لديك والرسالة جاهزة للإرسال.'],
    'opening'     => ['en' => 'Opening your email app...', 'ar' => 'جارٍ فتح تطبيق البريد...'],
    'subject'     => ['en' => 'Portfolio message from', 'ar' => 'رسالة من الموقع من'],
    'sending'     => ['en' => 'Sending...', 'ar' => 'جاري الإرسال...'],
    'fill'        => ['en' => 'Please fill in all fields correctly.', 'ar' => 'يرجى تعبئة جميع الحقول بشكل صحيح.'],
    'net'         => ['en' => 'Network error. Please try again.', 'ar' => 'حدث خطأ في الاتصال، يرجى المحاولة مجدداً.'],
    'rights'      => ['en' => 'All rights reserved.', 'ar' => 'جميع الحقوق محفوظة.'],
    'to_top'      => ['en' => 'Back to top', 'ar' => 'العودة للأعلى'],
  ],
];

// Language: ?lang= > cookie > browser, default English
$L = $_COOKIE['lang'] ?? '';
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'ar'], true)) {
  setcookie('lang', $_GET['lang'], ['expires' => time() + 31536000, 'path' => '/', 'samesite' => 'Lax']);
  header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
  exit;
}
if (!in_array($L, ['en', 'ar'], true)) {
  $L = str_starts_with(strtolower($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''), 'ar') ? 'ar' : 'en';
}
$O = $L === 'ar' ? 'en' : 'ar';
$dir = $L === 'ar' ? 'rtl' : 'ltr';
$_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(16));

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function t($v): string { global $L; return is_array($v) ? (string)($v[$L] ?? $v['en'] ?? '') : (string)$v; }
function x($v): string { return e(t($v)); }
function real($u): bool { return is_string($u) && $u !== '' && $u !== '#' && stripos($u, 'YOUR_USERNAME') === false; }

function social_icon(string $k): string
{
  $p = [
    'github'   => '<path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/>',
    'linkedin' => '<path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>',
    'telegram' => '<path d="M23.91 3.79 20.3 20.84c-.25 1.21-.98 1.5-1.98.94l-5.47-4.03-2.64 2.54c-.29.29-.54.54-1.1.54l.39-5.58s10.15-9.17 10.15-9.17c.44-.39-.1-.61-.68-.22L6.62 13.03l-5.39-1.68c-1.17-.37-1.19-1.17.24-1.73L22.38 2.2c.97-.37 1.82.22 1.53 1.59z"/>',
    'youtube'  => '<path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>',
    'whatsApp' => '<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>',
    'mail'     => '<path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round" d="M3 5.5h18v13H3zM3 6.5l9 6.5 9-6.5"/>',
  ];
  $d = $p[$k] ?? '<path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M10 13a5 5 0 0 0 7.07 0l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71M14 11a5 5 0 0 0-7.07 0l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>';
  return '<svg class="ic ic-' . e($k) . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">' . $d . '</svg>';
}
function social_links(array $social): string
{
  $out = '<div class="socials">';
  foreach ($social as $s) {
    $k = (string)($s['key'] ?? 'link');
    $out .= '<a class="soc s-' . e($k) . '" href="' . e($s['url']) . '" target="_blank" rel="noopener noreferrer" aria-label="' . e($s['label'] ?? $k) . '">'
      . social_icon($k) . '<span class="soc-tx">' . e($s['label'] ?? $k) . '</span></a>';
  }
  return $out . '</div>';
}

$u = $c['ui'];
$has = fn(string $f): bool => is_file(__DIR__ . '/' . $f);

// Resolves project image from 'img' key first, then falls back to slug.(png|jpg|jpeg|webp)
$projectImg = function (array $p) use ($has): ?string {
  $img = ltrim((string)($p['img'] ?? ''), '/');
  if ($img !== '') {
    $path = str_contains($img, '/') ? $img : 'assets/img/' . $img;
    if ($has($path)) return $path;
  }
  $slug = (string)($p['slug'] ?? '');
  if ($slug !== '') {
    foreach (['png', 'jpg', 'jpeg', 'webp'] as $ext) {
      $path = 'assets/img/' . $slug . '.' . $ext;
      if ($has($path)) return $path;
    }
  }
  return null;
};

$name = t($c['name']);
$social = array_values(array_filter($c['social'], fn($s) => real($s['url'] ?? '')));
$byKey = [];
foreach ($social as $s) $byKey[strtolower($s['key'])] = $s['url'];
$photo = null;
foreach (['me.jpg', 'me.jpeg', 'me.webp', 'me.png'] as $f) {
  if ($has('assets/img/' . $f)) { $photo = 'assets/img/' . $f; break; }
}
$mailto = ($c['form_mode'] ?? 'mailto') !== 'server';
$ld = [
  '@context' => 'https://schema.org', '@type' => 'Person', 'name' => $name, 'jobTitle' => t($c['role']), 'url' => $c['site'],
  'address' => ['@type' => 'PostalAddress', 'addressLocality' => $c['location']['en']],
  'alumniOf' => 'University of Aleppo', 'sameAs' => array_values($byKey),
];
$fav = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop stop-color='%23B44BFF'/%3E%3Cstop offset='1' stop-color='%23FF5FA8'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='64' height='64' rx='16' fill='%2305050C'/%3E%3Ctext x='32' y='45' font-size='36' font-family='Arial' font-weight='800' text-anchor='middle' fill='url(%23g)'%3EH%3C/text%3E%3C/svg%3E";
?>
<!doctype html>
<html lang="<?= $L ?>" dir="<?= $dir ?>">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= e($name) ?> | <?= x($c['role']) ?></title>
  <meta name="description" content="<?= x($c['intro']) ?>">
  <meta name="author" content="<?= e($name) ?>">
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= e($name) ?> | <?= x($c['role']) ?>">
  <meta property="og:description" content="<?= x($c['intro']) ?>">
  <meta property="og:locale" content="<?= $L === 'ar' ? 'ar_AR' : 'en_US' ?>">
  <meta name="theme-color" content="#05050C">
  <link rel="icon" href="<?= $fav ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;800&family=Sora:wght@400;600;800&family=JetBrains+Mono:wght@400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css?v=<?= @filemtime(__DIR__ . '/assets/style.css') ?: 1 ?>">
  <style>
/* Loaded after style.css: overrides + new components */

/* WhatsApp icon: brand green */
.soc.s-whatsapp .ic,.soc.s-whatsApp .ic,.ic-whatsapp,.ic-whatsApp{color:#25D366!important;fill:#25D366!important}
.soc.s-whatsapp:hover,.soc.s-whatsApp:hover{border-color:#25D366!important;background:rgba(37,211,102,.12)!important;box-shadow:0 0 22px rgba(37,211,102,.35)!important}

/* Smaller, calmer project cards + automatic image dimming */
.cards{grid-template-columns:repeat(auto-fill,minmax(290px,1fr))!important;gap:20px!important}
.cards .card{padding:16px!important;gap:10px!important;border-radius:20px!important}
.cards .pv{position:relative;height:128px!important;border-radius:14px!important;transform:none!important}
.cards .pv img{width:100%;height:100%;object-fit:cover;filter:brightness(.76) saturate(.95);transition:transform .45s cubic-bezier(.2,.8,.2,1),filter .35s ease}
.cards .pv:has(img)::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(16,8,36,.22) 0%,rgba(5,5,12,.58) 100%);pointer-events:none;transition:opacity .35s ease}
.cards .card:hover .pv img,.cards .card:active .pv img{filter:brightness(1) saturate(1.06);transform:scale(1.05)}
.cards .card:hover .pv:has(img)::after,.cards .card:active .pv:has(img)::after{opacity:.18}
.cards .pn{display:flex;flex-direction:column;align-items:center;gap:2px}
.cards .pn b{font-size:48px;font-weight:800;line-height:1}
.cards .pn small{font:400 12px 'JetBrains Mono',monospace;color:#8F7DB0}
.cards .card h3{font-size:18px!important;line-height:1.35!important;transform:none!important}
.cards .card p{font-size:14px!important;line-height:1.55!important;display:-webkit-box;-webkit-line-clamp:3;line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;flex:0 0 auto!important;min-height:4.65em}
.cards .tags li{font-size:11px!important;padding:3px 10px!important}
.cards .row{margin-top:auto!important}
.cards .row .btn{min-height:40px!important;padding:0 14px!important;font-size:13px!important}
.soon{display:inline-flex;align-items:center;min-height:40px;font:400 12px 'JetBrains Mono',monospace;color:#8F7DB0}
html[lang=ar] .soon,html[lang=ar] .cards .pn small{font-family:'Cairo',sans-serif}

/* Photo placeholder: monogram instead of a developer hint */
.ring .mono{display:grid;place-items:center}
.ring .mono b{font:800 clamp(72px,12vw,132px)/1 'Sora','Cairo',sans-serif;letter-spacing:-.04em}

/* Contact helpers */
.copy{flex:none;min-height:40px;padding:0 16px;border-radius:999px;border:1px solid rgba(180,75,255,.5);background:transparent;color:#D9B8FF;font:600 13px 'Sora','Cairo',sans-serif;cursor:pointer;transition:background .2s}
.copy:hover{background:rgba(180,75,255,.18)}.copy.ok{border-color:#3DFFA2;color:#3DFFA2}
.hint{margin:-8px 0 20px;font-size:13px;color:var(--m)}
  </style>
  <noscript><style>.rv{opacity:1!important;transform:none!important}</style></noscript>
  <script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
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
          <a class="btn ghost" href="assets/Hasan_Shhade_CV.pdf" download><?= x($u['cv']) ?></a>
          <a class="btn ghost gallery-shortcut" href="gallery.php"><span data-l="ar">معرضي الإبداعي</span><span data-l="en">Creative Gallery</span></a>
        </div>
        <ul class="hchips">
          <?php foreach ($c['hero_tags'] as $tg): ?><li><?= x($tg) ?></li><?php endforeach; ?>
        </ul>
      </div>

      <div class="orb">
        <div class="ring">
          <?php if ($photo): ?>
            <img src="<?= e($photo) ?>" alt="<?= e($name) ?>" width="440" height="440">
          <?php else: ?>
            <span class="mono"><b class="gt">HS</b></span>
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
        <?= social_links($social) ?>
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
            <ul class="tags"><?php foreach ($items as $i): ?><li><?= x($i) ?></li><?php endforeach; ?></ul>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section id="work" class="wrap sec">
      <h2><?= x($u['h_work']) ?></h2>
      <div class="cards">
        <?php foreach ($c['projects'] as $idx => $p):
          $repo = real($p['repo'] ?? '');
          $demo = real($p['demo'] ?? '');
          $pImg = $projectImg($p);
        ?>
          <article class="card">
            <div class="pv">
              <?php if ($pImg !== null): ?>
                <img src="<?= e($pImg) ?>" alt="<?= x($p['title']) ?> <?= x($u['shot']) ?>" loading="lazy" width="640" height="400">
              <?php else: ?>
                <div class="pn"><b class="gt"><?= str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) ?></b><small><?= e($p['tags'][0] ?? '') ?></small></div>
              <?php endif; ?>
            </div>
            <h3><?= x($p['title']) ?></h3>
            <p><?= x($p['desc']) ?></p>
            <ul class="tags"><?php foreach ($p['tags'] as $tg): ?><li><?= e($tg) ?></li><?php endforeach; ?></ul>
            <div class="row">
              <?php if ($repo): ?><a class="btn ghost sm" href="<?= e($p['repo']) ?>" target="_blank" rel="noopener noreferrer"><?= x($u['repo']) ?></a><?php endif; ?>
              <?php if ($demo): ?><a class="btn sm" href="<?= e($p['demo']) ?>" target="_blank" rel="noopener noreferrer"><?= x($u['demo']) ?></a><?php endif; ?>
              <?php if (!$repo && !$demo): ?><span class="soon"><?= x($u['soon']) ?></span><?php endif; ?>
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
          <button type="button" class="copy" data-copy="<?= e($c['email']) ?>" data-done="<?= x($u['copied']) ?>" aria-label="<?= x($u['copy_aria']) ?>"><?= x($u['copy']) ?></button>
          <p><?= x($c['location']) ?></p>
          <?= social_links($social) ?>
        </div>
        <form id="<?= $mailto ? 'mf' : 'cf' ?>" class="glass form" action="contact.php" method="post" novalidate data-to="<?= e($c['email']) ?>" data-subject="<?= x($u['subject']) ?>" data-opening="<?= x($u['opening']) ?>" data-sending="<?= x($u['sending']) ?>" data-fill="<?= x($u['fill']) ?>" data-net="<?= x($u['net']) ?>">
          <?php if (!$mailto): ?>
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
            <input type="hidden" name="lang" value="<?= $L ?>">
            <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
          <?php endif; ?>
          <label for="n"><?= x($u['l_name']) ?></label>
          <input id="n" name="name" required maxlength="80" autocomplete="name">
          <label for="m"><?= x($u['l_email']) ?></label>
          <input id="m" name="email" type="email" required autocomplete="email" dir="ltr">
          <label for="g"><?= x($u['l_msg']) ?></label>
          <textarea id="g" name="message" rows="5" required minlength="10" maxlength="<?= $mailto ? 1500 : 3000 ?>"></textarea>
          <?php if ($mailto): ?><p class="hint"><?= x($u['hint']) ?></p><?php endif; ?>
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
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7" /></svg>
  </a>

  <script src="assets/main.js?v=<?= @filemtime(__DIR__ . '/assets/main.js') ?: 1 ?>" defer></script>
  <script>
(() => {
  const $ = (s, r = document) => r.querySelector(s);

  document.addEventListener('click', async e => {
    const b = e.target.closest('[data-copy]'); if (!b) return;
    const old = b.textContent;
    try {
      await navigator.clipboard.writeText(b.dataset.copy);
      b.textContent = b.dataset.done; b.classList.add('ok');
      setTimeout(() => { b.textContent = old; b.classList.remove('ok'); }, 1800);
    } catch { /* clipboard blocked */ }
  });

  const f = $('#mf');
  if (f) {
    const st = $('#st');
    f.addEventListener('submit', e => {
      e.preventDefault();
      if (!f.checkValidity()) { st.textContent = f.dataset.fill; st.className = 'err'; return; }
      const d = new FormData(f);
      const name = String(d.get('name') ?? '').trim(), mail = String(d.get('email') ?? '').trim(), msg = String(d.get('message') ?? '').trim();
      const body = msg + '\n\n' + name + ' <' + mail + '>';
      st.textContent = f.dataset.opening; st.className = 'ok';
      location.href = 'mailto:' + f.dataset.to + '?subject=' + encodeURIComponent(f.dataset.subject + ' ' + name) + '&body=' + encodeURIComponent(body);
    });
  }
})();
  </script>
</body>

</html>
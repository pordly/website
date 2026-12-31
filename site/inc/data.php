<?php
/**
 * Site content: products, client work, services and industries.
 * Add an item to a list here and it appears in the menu, the pages and the footer.
 */

/** Unsplash photos. See README.md for photographers and licence. */
const PHOTOS = [
    'team'      => ['1690378820474-b468b8ee64d3', 'Three colleagues working together around two laptops in a bright office'],
    'sketch'    => ['1576153192396-180ecef2a715', 'A hand drawing app screens on paper'],
    'code'      => ['1555066931-4365d14bab8c', 'A laptop showing source code'],
    'phone'     => ['1609921141835-710b7fa6e438', 'A hand holding a phone with a finance app open'],
    'servers'   => ['1558494949-ef010cbdcc31', 'Server racks with network cables and green lights'],
    'cables'    => ['1544197150-b99a580bb7a8', 'Network cables plugged into a numbered patch panel'],
    'ai'        => ['1759661990336-51bd4b951fea', 'A desk with screens of machine learning code'],
    'testing'   => ['1619410283995-43d9134e7656', 'A code editor with a project open'],
    'support'   => ['1766066014237-00645c74e9c6', 'A support agent with a headset smiling at her desk'],
    'classroom' => ['1742549586702-c23994895082', 'Students writing an exam in a classroom'],
    'train'     => ['1566296314736-6eaac1ca0cb9', 'A blue train crossing the Nine Arches Bridge in Ella, Sri Lanka'],
    'health'    => ['1666886573531-48d2e3c2b684', 'A doctor showing a patient something on a tablet'],
    'shop'      => ['1556742049-0cfed4f6a45d', 'A customer paying by phone at a shop counter'],
    'touch'     => ['1512428559087-560fa5ceab42', 'A person in a white shirt using a phone'],
];

const PRODUCTS = [
    [
        'name'    => 'Prodly LMS',
        'url'     => 'https://lms.prodlysoftwares.com/',
        'label'   => 'Education',
        'title'   => 'Run tuition classes without the paperwork',
        'text'    => 'Take fees, mark attendance, share recordings and hold exams from a phone. Owners, teachers, students and parents each see only their own side.',
        'points'  => [
            'Attendance by scanning ID cards with any phone',
            'Fees by cash, bank slip or card, with receipts',
            'Hall and online classes, recordings and homework',
            'Exams that mark themselves, plus paper exams',
        ],
        'note'    => 'Free for 30 days. No card needed.',
        'desktop' => 'lms-desktop.webp',
        'phone'   => 'lms-phone.webp',
    ],
];

/** Client sites on the portfolio and home pages. Thumbnails are 1200 x 648 screenshots in assets/img. */
const WORK = [
    [
        'name'  => 'Sri Lanka Tour Gate',
        'url'   => 'https://srilankatourgate.com/',
        'label' => 'Travel',
        'text'  => 'A website for a tour company in Colombo. Travellers can compare routes and prices, browse experiences around the island, and ask for a trip of their own.',
        'image' => 'work-sri-lanka-tour-gate.webp',
    ],
    [
        'name'  => 'CIGS GemLab',
        'url'   => 'https://cigs.lk/',
        'label' => 'Gem testing',
        'text'  => 'A website for the Ceylon Institute of Gemmological Sciences. It presents the lab’s testing and certification services, and lets people verify a gem certificate online.',
        'image' => 'work-cigs-gemlab.webp',
    ],
    [
        'name'  => 'Wonderway Travels',
        'url'   => 'https://wonderwaytravels.com/',
        'label' => 'Travel',
        'text'  => 'A website for a travel company with holidays in Sri Lanka and abroad. Visitors can explore destinations, activities, cruises and packages, or ask for a tailor-made trip.',
        'image' => 'work-wonderway-travels.webp',
    ],
];

const SERVICES = [
    'ai-powered-app-development' => [
        'name'  => 'AI-powered app development',
        'icon'  => 'brain',
        'photo' => 'ai',
        'tags'  => 'ChatGPT, Gemini, Llama, Midjourney, Stable Diffusion, Vertex AI',
        'intro' => 'Put AI to work on a real task: answering customers, reading documents, sorting requests or drafting content your team can check and send.',
        'parts' => [
            ['Assistants that know your business', 'Chat and search over your own documents, products and policies, with a link back to the source of each answer.'],
            ['Documents turned into data', 'Pull names, dates and totals out of invoices, forms and photos, then send them to the system that needs them.'],
            ['Images and content', 'Generate product images, descriptions and first drafts inside your own workflow, with a person approving the result.'],
            ['Costs and quality under control', 'We test answers against real examples, log usage and choose a model that fits your budget.'],
        ],
        'tech'  => ['Models' => ['ChatGPT', 'Gemini', 'Llama'], 'Images' => ['Midjourney', 'Stable Diffusion'], 'Platform' => ['Vertex AI', 'Python', 'Node.js']],
    ],
    'api-integrations' => [
        'name'  => 'API integrations',
        'icon'  => 'webhook',
        'photo' => 'cables',
        'tags'  => 'HubSpot, Twilio, Stripe, PayPal, SendGrid, Google Maps, social media, GitHub',
        'intro' => 'Connect the tools you already use, so orders, payments and customer details move by themselves and nobody types the same thing twice.',
        'parts' => [
            ['Payments', 'Take cards and online payments, handle refunds, and match each payment to its order.'],
            ['Messages', 'Send SMS, WhatsApp and email at the right moment: confirmations, reminders and receipts.'],
            ['CRM and marketing', 'Keep contacts, leads and campaigns in step between your website, CRM and mailing tools.'],
            ['Your own API', 'Give partners and mobile apps a documented, secure way to work with your system.'],
        ],
        'tech'  => ['Payments' => ['Stripe', 'PayPal'], 'Messaging' => ['Twilio', 'SendGrid'], 'Business tools' => ['HubSpot', 'Google Maps', 'GitHub', 'Social media']],
    ],
    'user-experience-design' => [
        'name'  => 'User experience design',
        'icon'  => 'pen-tool',
        'photo' => 'sketch',
        'tags'  => 'Wireframing, prototyping, high-fidelity design, Figma',
        'intro' => 'See and try your product before it is built. We design screens around what people came to do, then test them while changes are still cheap.',
        'parts' => [
            ['Wireframes', 'Simple layouts that settle what goes on each screen and how people move between them.'],
            ['Clickable prototypes', 'A working model for your phone or browser, so you can show customers and investors early.'],
            ['High-fidelity design', 'Final screens in your colours and type, for mobile and desktop, ready for developers.'],
            ['Design systems', 'A shared set of buttons, forms and rules that keeps new screens consistent.'],
        ],
        'tech'  => ['Design' => ['Figma', 'Wireframing', 'High-fidelity design'], 'Testing ideas' => ['Prototyping', 'Usability tests']],
    ],
    'full-stack-development' => [
        'name'  => 'Full stack development',
        'icon'  => 'app-window',
        'photo' => 'code',
        'tags'  => 'React, Node.js, Spring Boot, Postgres, MongoDB, APIs, serverless, microservices',
        'intro' => 'Web applications built from the screen to the database: customer portals, booking systems, dashboards and the internal tools that run your day.',
        'parts' => [
            ['Front end', 'Fast, accessible screens that work on an old phone as well as a new laptop.'],
            ['Back end', 'The rules, permissions and data behind your product, written to be read and changed later.'],
            ['Serverless', 'Pay for what you use and skip server upkeep, when that suits the way your traffic behaves.'],
            ['Microservices', 'Split a large system into parts that can be released separately, when size calls for it.'],
        ],
        'tech'  => ['Front end' => ['React', 'TypeScript'], 'Back end' => ['Node.js', 'Spring Boot', 'REST APIs'], 'Data' => ['PostgreSQL', 'MongoDB']],
    ],
    'mobile-app-development' => [
        'name'  => 'Mobile app development',
        'icon'  => 'smartphone',
        'photo' => 'phone',
        'tags'  => 'Hybrid, Flutter, React Native',
        'intro' => 'One codebase, both app stores. We build Android and iPhone apps that feel at home on each and cost less to keep up to date.',
        'parts' => [
            ['Android and iPhone together', 'Flutter or React Native, chosen for your product and the people who will maintain it.'],
            ['Works on a weak signal', 'Screens that keep working offline and catch up when the connection returns.'],
            ['Phone features', 'Camera, location, notifications, QR scanning and fingerprint sign-in where they help.'],
            ['Store release', 'We prepare the listings, handle the review process and ship updates.'],
        ],
        'tech'  => ['Frameworks' => ['Flutter', 'React Native', 'Hybrid apps'], 'Release' => ['Google Play', 'App Store']],
    ],
    'cloud-enablement' => [
        'name'  => 'Cloud enablement',
        'icon'  => 'cloud',
        'photo' => 'servers',
        'tags'  => 'DevOps, MLOps, GitHub Actions, Terraform, Ansible',
        'intro' => 'Move to the cloud, or tidy up what is already there, so releases are routine and the monthly bill makes sense.',
        'parts' => [
            ['Migration', 'Plan the move, copy the data, and switch over with a way back if something goes wrong.'],
            ['Automatic releases', 'Every change is built, tested and deployed the same way, without a late night.'],
            ['Infrastructure as code', 'Servers and settings written down in files, so an environment can be rebuilt on demand.'],
            ['MLOps', 'Train, version and deploy machine learning models with the same care as the rest of your code.'],
        ],
        'tech'  => ['Automation' => ['GitHub Actions', 'Terraform', 'Ansible'], 'Practice' => ['DevOps', 'MLOps']],
    ],
    'application-testing' => [
        'name'  => 'Application testing',
        'icon'  => 'monitor-check',
        'photo' => 'testing',
        'tags'  => 'Manual, automation, Playwright, BrowserStack',
        'intro' => 'Find the problems before your customers do. We test by hand and by script, on the phones and browsers people really use.',
        'parts' => [
            ['Manual testing', 'A person works through your product the way a customer would, and reports what is confusing as well as what is broken.'],
            ['Automated tests', 'Scripts check sign-in, checkout and other key paths on every release.'],
            ['Real devices', 'Checks across browsers, screen sizes and phone models.'],
            ['Clear reports', 'Each issue comes with steps, a screenshot and how serious it is, so you can decide what to fix first.'],
        ],
        'tech'  => ['Tools' => ['Playwright', 'BrowserStack'], 'Approach' => ['Manual testing', 'Test automation']],
    ],
    'support-and-maintenance' => [
        'name'  => 'Support and maintenance',
        'icon'  => 'wrench',
        'photo' => 'support',
        'tags'  => 'Bug fixes, library updates, backups, monitoring',
        'intro' => 'Software needs care after launch. We keep yours updated, backed up and watched, including systems somebody else built.',
        'parts' => [
            ['Bug fixes', 'Report a problem and we find the cause, fix it and tell you what happened.'],
            ['Library updates', 'Regular updates close security holes before they turn into an emergency.'],
            ['Backups', 'Scheduled copies of your data, with restores tested so you know they work.'],
            ['Monitoring', 'Alerts when a site slows down or stops, so we can act before the phone rings.'],
        ],
        'tech'  => ['Included' => ['Bug fixes', 'Library updates', 'Backups', 'Monitoring']],
    ],
];

const INDUSTRIES = [
    ['Education', 'classroom', 'Attendance, fees, lessons and exams for tuition classes and institutes. This is where our own product, Prodly LMS, comes from.', 'Student and parent portals, online classes, exam marking'],
    ['Travel and booking', 'train', 'Let people check what is free, book and pay in one visit, and give your staff one calendar they can trust.', 'Seat and room booking, itineraries, online payments'],
    ['Retail and services', 'shop', 'Join up the counter, the website and the stock room, so a sale in one place shows up in the others.', 'Online ordering, stock, customer records, receipts'],
    ['Healthcare', 'health', 'Less paper at the front desk, and records that only the right people can open.', 'Appointments, reminders, patient records'],
];

const STEPS = [
    ['Scope', 'We talk through the problem, agree what the first version must do, and write it down with a price.'],
    ['Design', 'You see the screens and click through them before any code is written.'],
    ['Build', 'We build in short rounds and show you working software at the end of each one.'],
    ['Launch and care', 'We put it live, watch it, and keep improving it with you.'],
];

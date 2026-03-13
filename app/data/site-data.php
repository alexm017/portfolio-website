<?php
declare(strict_types=1);

$siteOwner = [
    'name' => 'AlexM',
    'alias' => '@alexm017',
    'profile_image' => 'assets/images/profile-picture.png',
    'age' => 17,
    'location' => 'Romania',
    'headline' => 'Cybersecurity-first student building secure systems, robots, and practical tools.',
    'bio' => [
        'I am a 17-year-old student from Romania focused on cybersecurity, programming, robotics, and artificial intelligence.',
        'Cybersecurity is my main passion. I spend a large part of my time studying security concepts, testing systems, and understanding how vulnerabilities appear in real software.',
        'I enjoy technical work that combines software, hardware, and security thinking, especially projects with measurable, real-world behavior.',
    ],
    'contact' => [
        'email' => 'contact@alexm.sh',
        'discord' => 'alexm017',
        'discord_url' => 'https://discord.com/users/@alexm017',
        'github' => 'https://github.com/alexm017',
        'tryhackme' => 'https://tryhackme.com/p/xAlexRo',
        'hackthebox' => 'https://app.hackthebox.com/users/534519',
        'linkedin' => 'https://www.linkedin.com/in/alexm017/',
        'x' => 'https://x.com/alexm017_',
    ],
    'education' => 'High-school student (Romania)',
];

$navItems = [
    ['key' => 'writeups', 'label' => 'Writeups', 'href' => '/writeups'],
    ['key' => 'achievements', 'label' => 'Achievements', 'href' => '/achievements'],
    ['key' => 'projects', 'label' => 'Projects', 'href' => '/projects'],
    ['key' => 'about', 'label' => 'About', 'href' => '/about'],
];

$focusAreas = [
    'Web security and ethical hacking',
    'Network and traffic analysis',
    'System-level security research',
    'Reverse engineering (learning stage)',
    'Secure system design',
];

$writeups = [
    [
        'slug' => 'jwt-key-confusion-lab',
        'date' => 'March, 2026',
        'title' => 'JWT Key Confusion in Lab Environments',
        'tags' => ['Web', 'Auth', 'Crypto'],
        'summary' => 'How weak key validation and algorithm confusion let attackers forge privileged tokens.',
        'key_points' => [
            'Mapped token validation flows and identified mixed symmetric/asymmetric trust assumptions.',
            'Built a reproducible exploitation chain with safe test fixtures.',
            'Documented hardening checks for key selection and algorithm pinning.',
        ],
    ],
    [
        'slug' => 'blind-ssrf-internal-metadata',
        'date' => 'February, 2026',
        'title' => 'Blind SSRF to Internal Metadata Access',
        'tags' => ['Web', 'SSRF', 'Cloud'],
        'summary' => 'A step-by-step method to detect and validate blind SSRF paths with out-of-band telemetry.',
        'key_points' => [
            'Used controlled DNS callbacks to prove request reachability.',
            'Separated false positives from exploitable fetch behavior.',
            'Prepared remediation guidance for request brokers and allowlists.',
        ],
    ],
    [
        'slug' => 'traffic-anomaly-hunting',
        'date' => 'January, 2026',
        'title' => 'Traffic Anomaly Hunting in Mixed School Networks',
        'tags' => ['Network', 'Blue Team'],
        'summary' => 'Practical baseline-and-deviation techniques for identifying suspicious host behavior.',
        'key_points' => [
            'Defined low-noise baselines for DNS and HTTP activity.',
            'Flagged command-and-control like timing patterns.',
            'Proposed low-cost alerting with practical thresholds.',
        ],
    ],
    [
        'slug' => 'unsafe-file-upload-chain',
        'date' => 'December, 2025',
        'title' => 'Unsafe File Upload to Code Execution Chain',
        'tags' => ['Web', 'RCE'],
        'summary' => 'Breaking down upload validation mistakes that can end in remote code execution.',
        'key_points' => [
            'Bypassed extension checks using content-type and parser mismatches.',
            'Validated execution impact in isolated lab conditions.',
            'Added layered controls: type verification, storage isolation, and no-exec paths.',
        ],
    ],
];

$achievementsByYear = [
    '2026' => [
        '🥈 2nd place - Regional FTC Think Award with Team AlphaBit.',
    ],
    '2025' => [
        '10th place - National Cybersecurity Olympiad (10th Grade).',
        '🥇 1st place - Regional Cybersecurity Olympiad.',
        '6th place - National Acadnet Computers Section, plus Bronze Medal and special recognition (Mentiune).',
        '🥉 3rd place - Regional Acadnet Computers Section (Top 15 National level).',
        '🥇 1st place - Regional FTC Think Award with Team AlphaBit.',
        '🥇 1st place - Regional InfoEducatie.',
        'Top 10 in the country - Microsoft Office Specialist Word national championship.',
        'Top 10 national level - Microsoft Office Specialist Word qualification stage.',
        '🥈 2nd place - Regional History digital project competition 2025.',
        '4th place - Regional Cloudflight Coding Contest (5katz).',
        'PT1 earned (September 2, 2025).',
    ],
    '2024' => [
        '🥉 3rd place - National Cybersecurity Olympiad.',
        '🥇 1st place - Regional Cybersecurity Olympiad.',
        '🥇 1st place - National FTC Think Award with Team AlphaBit.',
        '🥈 2nd place - Regional FTC Think Award with Team AlphaBit.',
        '🥇 1st place - Regional History digital project competition 2024.',
        'Special recognition - county-level award for national results.',
        'Special recognition - Regional TIC Olympiad.',
    ],
    '2023' => [
        '🥇 1st place - Tribot contest, Robotics Trophy Robotor 2023.',
        '🥈 2nd place - Freestyle contest, Robotics Trophy Robotor 2023.',
        'Special recognition - Regional Informatics Olympiad.',
    ],
    '2022' => [
        '🥈 2nd place - Freestyle contest, Robotics Trophy Robotor 2022.',
        'eWPTXv2 earned (June 25, 2022).',
        'eCPPT earned (January 13, 2022).',
        'Received reward for responsible vulnerability disclosure (February-March 2022).',
    ],
    '2021' => [
        'eJPT earned (August 1, 2021).',
    ],
];

$certifications = [
    'eJPT (eLearnSecurity Junior Penetration Tester).',
    'eCPPT (eLearnSecurity Certified Professional Penetration Tester).',
    'eWPTXv2 (eLearnSecurity Web Application Penetration Tester eXtreme).',
    'PT1 (Junior Penetration Tester).',
];

$certificationLinks = [
    ['name' => 'eJPT', 'url' => 'https://certs.ine.com/4880a90a-2388-4d52-80b0-a1fb5eb089f2'],
    ['name' => 'eCPPT', 'url' => 'https://certs.ine.com/461a1fd8-0917-4b34-9f0c-a29fdf91e43d#acc.zyTr1wx6'],
    ['name' => 'eWPTXv2', 'url' => 'https://certs.ine.com/ac556ed0-f722-4826-9666-27f8a5f4aef2#acc.1oEM9Wx6'],
    ['name' => 'eWPTX', 'url' => 'https://certs.ine.com/ac556ed0-f722-4826-9666-27f8a5f4aef2#acc.1oEM9Wx6'],
    ['name' => 'PT1', 'url' => 'https://assets.tryhackme.com/certification-certificate/68b363b51918ac6475b829b0.pdf'],
];

$achievementLinks = [
    ['name' => 'Regional FTC Think Award', 'url' => 'https://alphabit.ro/'],
    ['name' => 'National FTC Think Award', 'url' => 'https://alphabit.ro/'],
    ['name' => 'FTC Think Award', 'url' => 'https://alphabit.ro/'],
    ['name' => 'Regional Acadnet Computers Section', 'url' => 'https://www.acadnet.ro/rezultate'],
    ['name' => 'National Acadnet Computers Section', 'url' => 'https://www.acadnet.ro/rezultate'],
    ['name' => 'Acadnet Computers Section', 'url' => 'https://www.acadnet.ro/rezultate'],
    ['name' => 'Regional Informatics Olympiad', 'url' => 'https://sepi.ro/oni2023'],
    ['name' => 'Informatics Olympiad', 'url' => 'https://sepi.ro/oni2023'],
    ['name' => 'Regional TIC Olympiad', 'url' => 'https://onti-edu.ro/'],
    ['name' => 'TIC Olympiad', 'url' => 'https://onti-edu.ro/'],
    ['name' => 'Robotics Trophy Robotor', 'url' => 'https://www.facebook.com/RobotorX/'],
    ['name' => 'county-level award for national results', 'url' => 'https://hunedoarainfo.ro/gala-excelentei-hunedorene-2024-premiaza-elevi-si-personalitati-remarcabile/'],
    ['name' => 'Regional InfoEducatie', 'url' => 'https://infoeducatie.ro/'],
    ['name' => 'InfoEducatie', 'url' => 'https://infoeducatie.ro/'],
    ['name' => 'Regional Cybersecurity Olympiad', 'url' => 'https://onsc.ro/'],
    ['name' => 'National Cybersecurity Olympiad', 'url' => 'https://onsc.ro/'],
    ['name' => 'Cybersecurity Olympiad', 'url' => 'https://onsc.ro/'],
    ['name' => 'Regional Cloudflight Coding Contest', 'url' => 'https://register.codingcontest.org/contest/5773/results'],
    ['name' => 'Cloudflight Coding Contest', 'url' => 'https://register.codingcontest.org/contest/5773/results'],
    ['name' => 'Microsoft Office Specialist Word', 'url' => 'https://certipro.ro/rezultate-calificare-la-etapa-nationala-a-campionatului-mondial-microsoft-office-specialist-2025/'],
    ['name' => 'Regional History digital project competition 2025', 'url' => 'https://forum.isj.hd.edu.ro/viewtopic.php?t=31104'],
    ['name' => 'History digital project competition 2025', 'url' => 'https://forum.isj.hd.edu.ro/viewtopic.php?t=31104'],
    ['name' => 'Regional History digital project competition 2024', 'url' => 'https://forum.isj.hd.edu.ro/viewtopic.php?t=30330'],
    ['name' => 'History digital project competition 2024', 'url' => 'https://forum.isj.hd.edu.ro/viewtopic.php?t=30330'],
];

$competitionDiplomas = [
    [
        'year' => '2026',
        'result' => '2nd place',
        'competition' => 'Regional FTC Think Award (Team AlphaBit)',
        'proof_url' => 'https://alphabit.ro/',
        'proof_label' => 'Official source',
        'diploma_pdf' => 'assets/diplomas/3rd_place_cyber_2024.pdf',
        'diploma_rotation' => 'ccw',
    ],
    ['year' => '2025', 'result' => '10th place', 'competition' => 'National Cybersecurity Olympiad (10th Grade)', 'proof_url' => 'https://onsc.ro/', 'proof_label' => 'Olympiad website'],
    ['year' => '2025', 'result' => '1st place', 'competition' => 'Regional Cybersecurity Olympiad', 'proof_url' => 'https://onsc.ro/', 'proof_label' => 'Olympiad website'],
    ['year' => '2025', 'result' => '6th place', 'competition' => 'National Acadnet Computers Section', 'proof_url' => 'https://www.acadnet.ro/rezultate', 'proof_label' => 'Official results'],
    ['year' => '2025', 'result' => '3rd place', 'competition' => 'Regional Acadnet Computers Section', 'proof_url' => 'https://www.acadnet.ro/rezultate', 'proof_label' => 'Official results'],
    ['year' => '2025', 'result' => '1st place', 'competition' => 'Regional FTC Think Award (Team AlphaBit)', 'proof_url' => 'https://alphabit.ro/', 'proof_label' => 'Official source'],
    ['year' => '2025', 'result' => '1st place', 'competition' => 'Regional InfoEducatie', 'proof_url' => 'https://infoeducatie.ro/', 'proof_label' => 'Competition website'],
    ['year' => '2025', 'result' => 'Top 10', 'competition' => 'Microsoft Office Specialist Word National Championship', 'proof_url' => 'https://certipro.ro/rezultate-calificare-la-etapa-nationala-a-campionatului-mondial-microsoft-office-specialist-2025/', 'proof_label' => 'Official results'],
    ['year' => '2025', 'result' => 'Top 10', 'competition' => 'Microsoft Office Specialist Word Qualification Stage', 'proof_url' => 'https://certipro.ro/rezultate-calificare-la-etapa-nationala-a-campionatului-mondial-microsoft-office-specialist-2025/', 'proof_label' => 'Official results'],
    ['year' => '2025', 'result' => '2nd place', 'competition' => 'Regional History digital project competition 2025', 'proof_url' => 'https://forum.isj.hd.edu.ro/viewtopic.php?t=31104', 'proof_label' => 'Forum results post'],
    ['year' => '2025', 'result' => '4th place', 'competition' => 'Regional Cloudflight Coding Contest (5katz)', 'proof_url' => 'https://register.codingcontest.org/contest/5773/results', 'proof_label' => 'Contest results'],
    ['year' => '2024', 'result' => '3rd place', 'competition' => 'National Cybersecurity Olympiad', 'proof_url' => 'https://onsc.ro/', 'proof_label' => 'Olympiad website'],
    ['year' => '2024', 'result' => '1st place', 'competition' => 'Regional Cybersecurity Olympiad', 'proof_url' => 'https://onsc.ro/', 'proof_label' => 'Olympiad website'],
    ['year' => '2024', 'result' => '1st place', 'competition' => 'National FTC Think Award (Team AlphaBit)', 'proof_url' => 'https://alphabit.ro/', 'proof_label' => 'Official source'],
    ['year' => '2024', 'result' => '2nd place', 'competition' => 'Regional FTC Think Award (Team AlphaBit)', 'proof_url' => 'https://alphabit.ro/', 'proof_label' => 'Official source'],
    ['year' => '2024', 'result' => '1st place', 'competition' => 'Regional History digital project competition 2024', 'proof_url' => 'https://forum.isj.hd.edu.ro/viewtopic.php?t=30330', 'proof_label' => 'Forum results post'],
    ['year' => '2024', 'result' => 'Special recognition', 'competition' => 'County-level award for national results', 'proof_url' => 'https://hunedoarainfo.ro/gala-excelentei-hunedorene-2024-premiaza-elevi-si-personalitati-remarcabile/', 'proof_label' => 'Press coverage'],
    ['year' => '2024', 'result' => 'Special recognition', 'competition' => 'Regional TIC Olympiad', 'proof_url' => 'https://onti-edu.ro/', 'proof_label' => 'Olympiad website'],
    ['year' => '2023', 'result' => '1st place', 'competition' => 'Tribot contest, Robotics Trophy Robotor 2023', 'proof_url' => 'https://www.facebook.com/RobotorX/', 'proof_label' => 'Competition page'],
    ['year' => '2023', 'result' => '2nd place', 'competition' => 'Freestyle contest, Robotics Trophy Robotor 2023', 'proof_url' => 'https://www.facebook.com/RobotorX/', 'proof_label' => 'Competition page'],
    ['year' => '2023', 'result' => 'Special recognition', 'competition' => 'Regional Informatics Olympiad', 'proof_url' => 'https://sepi.ro/oni2023', 'proof_label' => 'Olympiad page'],
    ['year' => '2022', 'result' => '2nd place', 'competition' => 'Freestyle contest, Robotics Trophy Robotor 2022', 'proof_url' => 'https://www.facebook.com/RobotorX/', 'proof_label' => 'Competition page'],
];

$cybersecurityActivity = [
    'TryHackMe streak of almost 3 years with top 1000 global ranking.',
    'HackTheBox: top 1000 global ranking, completed 170 rooms, and reached Pro Hacker rank.',
    'Completed INE learning tracks including eJPT, eWPT, eWPTX, and eCPTX preparation paths.',
    'Participated in CTF competitions including Intigriti, Pwnx, and THM CTF.',
];

$projects = [
    [
        'name' => 'ZeroSec',
        'date' => '2026',
        'domain' => 'Cybersecurity Project (In Progress)',
        'summary' => 'Initial public repository reserved for ZeroSec security tooling and future research code.',
        'details' => [
            'Current public version is intentionally minimal and acts as the project namespace.',
            'Planned as a dedicated space for upcoming cybersecurity-focused implementations.',
        ],
        'stack' => ['Cybersecurity', 'Security Tooling', 'In Progress'],
        'repo_url' => 'https://github.com/alexm017/ZeroSec',
        'repo_label' => 'alexm017/ZeroSec',
    ],
    [
        'name' => 'openml-web',
        'date' => '2026',
        'domain' => 'Open Source ML Platform',
        'summary' => 'A fully open-source web platform dedicated to machine learning resources and applications for robotics competitions.',
        'details' => [
            'Built as a full PHP platform with API routes, administrative sections, community uploads, and model-specific pages.',
            'Organized around practical robotics use-cases with sections like 2D/3D sample detection and FTC Decode resources.',
            'Designed to publish training material, examples, and reusable ML content in one centralized portal.',
        ],
        'stack' => ['PHP', 'MySQL', 'JavaScript', 'Apache2'],
        'repo_url' => 'https://github.com/alexm017/openml-web',
        'repo_label' => 'alexm017/openml-web',
    ],
    [
        'name' => 'AlphaBit-Decode-2026',
        'date' => '2026',
        'domain' => 'FTC Robotics Codebase',
        'summary' => 'Robot codebase for the 2025-2026 FIRST Tech Challenge season (DECODE).',
        'details' => [
            'Maintained in FTC SDK structure with FtcRobotController and TeamCode modules.',
            'Used for autonomous and tele-op development in Android Studio with season-specific tuning.',
            'Includes simulator/testing modules for pathing and behavior iteration before competition runs.',
        ],
        'stack' => ['Java', 'FTC SDK', 'Android Studio', 'Gradle'],
        'repo_url' => 'https://github.com/alexm017/AlphaBit-Decode-2026',
        'repo_label' => 'alexm017/AlphaBit-Decode-2026',
    ],
    [
        'name' => 'financial-history-web',
        'date' => '2026',
        'domain' => 'Educational Web Platform',
        'summary' => 'A financial history platform analyzing the dichotomy between free-market risks and state-controlled economies.',
        'details' => [
            'Explores financial crises, market psychology (greed vs fear), and the long-term effects of economic policy.',
            'Implements a full content website with account flows and topic pages like capital, control, and chronology.',
            'Published as a live deployment for public access and competition presentation.',
        ],
        'stack' => ['PHP', 'MySQL', 'Apache2', 'JavaScript'],
        'repo_url' => 'https://github.com/alexm017/financial-history-web',
        'repo_label' => 'alexm017/financial-history-web',
        'live_url' => 'https://finance.alphabit.ro/',
    ],
    [
        'name' => 'traces-of-time-web',
        'date' => '2025 - 2026',
        'domain' => 'History Education Platform',
        'summary' => 'An educational website focused on Holocaust history, remembrance, and contextual learning.',
        'details' => [
            'Presents historical context, timelines, films/books resources, and map-based learning content.',
            'Includes account registration/login and an AI-assisted chat endpoint for guided exploration.',
            'Built with clean route handling and responsive content delivery for both desktop and mobile.',
        ],
        'stack' => ['PHP', 'JavaScript', 'MySQL', 'Apache2'],
        'repo_url' => 'https://github.com/alexm017/traces-of-time-web',
        'repo_label' => 'alexm017/traces-of-time-web',
        'live_url' => 'https://history.alphabit.ro/',
    ],
    [
        'name' => 'AlphaBit-IntoTheDeep-2025',
        'date' => '2025',
        'domain' => 'FTC Robotics Codebase',
        'summary' => 'Robot codebase for the 2024-2025 FIRST Tech Challenge season (INTO THE DEEP).',
        'details' => [
            'Served as the previous-season FTC software baseline before migrating to DECODE.',
            'Built on the FTC SDK stack with TeamCode customizations for match-ready opmodes.',
            'Captures season-specific control logic and code organization used by Team AlphaBit.',
        ],
        'stack' => ['Java', 'FTC SDK', 'Android Studio', 'Gradle'],
        'repo_url' => 'https://github.com/alexm017/AlphaBit-IntoTheDeep-2025',
        'repo_label' => 'alexm017/AlphaBit-IntoTheDeep-2025',
    ],
    [
        'name' => 'zippy-web',
        'date' => '2025',
        'domain' => 'Autonomous Drone Platform',
        'summary' => 'A drone platform engineered for lightweight package delivery and real-time air-quality monitoring.',
        'details' => [
            'Combines delivery workflows and environmental telemetry in a single web and mobile ecosystem.',
            'Documents hardware integration for sensors, GPS, GSM communication, and operator control flows.',
            'Includes dashboard and AI-assistant integration patterns for monitoring, support, and alerts.',
        ],
        'stack' => ['TypeScript', 'React Native / Expo', 'PHP', 'MySQL'],
        'repo_url' => 'https://github.com/alexm017/zippy-web',
        'repo_label' => 'alexm017/zippy-web',
    ],
];

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Portfolio;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Service;
use App\Models\Experience;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Portfolio ──────────────────────────────────────
        Portfolio::create([
            'name'             => 'Vivek Kumar',
            'tagline'          => 'Full Stack Web Developer',
            'bio'              => 'Passionate developer building modern web apps with PHP, Laravel, Python & Django. Fresh talent with real project experience — ready to deliver.',
            'about'            => "Hi! I'm Vivek Kumar, a passionate Full Stack Web Developer from India. I have 3–6 months of hands-on experience building modern, responsive web applications using PHP, Laravel, Python, and Django.",
            'about_extra'      => "I enjoy turning ideas into clean, functional code. From designing database schemas in MySQL to building beautiful UIs with Bootstrap — I'm committed to writing quality code and delivering real value.",
            'email'            => 'vivek@example.com',
            'phone'            => '+91 98765 43210',
            'location'         => 'India',
            'resume_url'       => '#',
            'github'           => 'https://github.com',
            'linkedin'         => 'https://linkedin.com',
            'years_experience' => 0,
            'projects_count'   => 5,
            'clients_count'    => 3,
            'degree'           => 'B.Tech — Computer Science',
            'university'       => 'State University, India',
            'graduation_year'  => '2020 — 2024',
        ]);

        // ── Skills ──────────────────────────────────────────
        $skills = [
            // Frontend
            ['name'=>'HTML5',        'category'=>'Frontend',          'proficiency'=>85,'icon'=>'🌐','sort_order'=>1],
            ['name'=>'CSS3',         'category'=>'Frontend',          'proficiency'=>80,'icon'=>'🎨','sort_order'=>2],
            ['name'=>'Bootstrap 5',  'category'=>'Frontend',          'proficiency'=>80,'icon'=>'📐','sort_order'=>3],
            ['name'=>'JavaScript',   'category'=>'Frontend',          'proficiency'=>65,'icon'=>'📜','sort_order'=>4],
            // Backend
            ['name'=>'PHP 8',        'category'=>'Backend',           'proficiency'=>75,'icon'=>'🐘','sort_order'=>1],
            ['name'=>'Laravel',      'category'=>'Backend',           'proficiency'=>70,'icon'=>'🚀','sort_order'=>2],
            ['name'=>'Python 3',     'category'=>'Backend',           'proficiency'=>70,'icon'=>'🐍','sort_order'=>3],
            ['name'=>'Django',       'category'=>'Backend',           'proficiency'=>65,'icon'=>'🌿','sort_order'=>4],
            // Database & Tools
            ['name'=>'MySQL',        'category'=>'Database & Tools',  'proficiency'=>75,'icon'=>'🗄️','sort_order'=>1],
            ['name'=>'Git & GitHub', 'category'=>'Database & Tools',  'proficiency'=>70,'icon'=>'🌿','sort_order'=>2],
            ['name'=>'REST APIs',    'category'=>'Database & Tools',  'proficiency'=>65,'icon'=>'🔌','sort_order'=>3],
            ['name'=>'VS Code',      'category'=>'Database & Tools',  'proficiency'=>90,'icon'=>'💻','sort_order'=>4],
        ];
        foreach ($skills as $s) Skill::create($s);

        // ── Projects ────────────────────────────────────────
        $projects = [
            [
                'title'       => 'Wedding Management System',
                'description' => 'A complete wedding management web app built with PHP & MySQL. Manage venues, guest lists, invitations, vendor bookings, and event schedules — all in one place.',
                'tech_stack'  => 'PHP,MySQL,Bootstrap,CSS3,JavaScript',
                'featured'    => true,
                'sort_order'  => 1,
                'live_url'    => '#',
                'github_url'  => '#',
            ],
            [
                'title'       => 'Gym Management System',
                'description' => 'Full gym management system with member registration, subscription plans, attendance tracking, trainer assignment, and monthly billing using Laravel & MySQL.',
                'tech_stack'  => 'Laravel,PHP,MySQL,Bootstrap,JavaScript',
                'featured'    => true,
                'sort_order'  => 2,
                'live_url'    => '#',
                'github_url'  => '#',
            ],
            [
                'title'       => 'School Management System',
                'description' => 'Comprehensive school ERP with student enrollment, attendance, fee management, result sheets, and teacher dashboard. Built with Python Django & MySQL.',
                'tech_stack'  => 'Python,Django,MySQL,Bootstrap,HTML5',
                'featured'    => true,
                'sort_order'  => 3,
                'live_url'    => '#',
                'github_url'  => '#',
            ],
            [
                'title'       => 'Personal Portfolio',
                'description' => 'My own developer portfolio showcasing projects, skills, and contact form. Built with Laravel, Blade templates, and Tailwind CSS — fully responsive.',
                'tech_stack'  => 'Laravel,Blade,Tailwind CSS,MySQL',
                'featured'    => false,
                'sort_order'  => 4,
                'live_url'    => '#',
                'github_url'  => '#',
            ],
            [
                'title'       => 'E-Commerce Store',
                'description' => 'Responsive online shopping store with product catalog, cart functionality, order management, and admin panel built with PHP & MySQL.',
                'tech_stack'  => 'PHP,MySQL,Bootstrap,JavaScript,CSS3',
                'featured'    => false,
                'sort_order'  => 5,
                'live_url'    => '#',
                'github_url'  => '#',
            ],
        ];
        foreach ($projects as $p) Project::create($p);

        // ── Services ────────────────────────────────────────
        $services = [
            ['title'=>'Website Development',    'description'=>'Responsive websites using HTML5, CSS3, Bootstrap & JavaScript. Clean, fast, and mobile-first design.','icon'=>'🌐','price'=>2500,  'sort_order'=>1],
            ['title'=>'PHP / Laravel Apps',      'description'=>'Custom web applications and APIs with PHP 8 and Laravel. CRUD, authentication, and admin panels.','icon'=>'🐘','price'=>5000,  'sort_order'=>2],
            ['title'=>'Python / Django Apps',    'description'=>'Backend development with Python and Django. Clean MVC architecture, REST APIs, and admin dashboard.','icon'=>'🐍','price'=>5000,  'sort_order'=>3],
            ['title'=>'MySQL Database Design',   'description'=>'Efficient relational database schemas, optimised queries, stored procedures, and migration scripts.','icon'=>'🗄️','price'=>2000, 'sort_order'=>4],
            ['title'=>'Responsive UI (Bootstrap)','description'=>'Bootstrap 5 based pixel-perfect layouts that look great on all screen sizes, from mobile to desktop.','icon'=>'📱','price'=>1500, 'sort_order'=>5],
            ['title'=>'Bug Fixing & Support',    'description'=>'Debugging, performance fixes, and ongoing maintenance for existing PHP/Python web projects.','icon'=>'🔧','price'=>500,   'sort_order'=>6],
        ];
        foreach ($services as $s) Service::create($s);

        // ── Experience ──────────────────────────────────────
        $experiences = [
            [
                'position'    => 'Freelance Web Developer',
                'company'     => 'Self Employed',
                'description' => 'Building client websites and web applications independently. Projects include Wedding Management System, Gym Management System, School Management System, and E-Commerce Store using PHP, Laravel, Python, and Django.',
                'start_date'  => '2025-01-01',
                'end_date'    => null,
                'sort_order'  => 1,
            ],
            [
                'position'    => 'Web Development Intern',
                'company'     => 'Local Tech Company',
                'description' => 'Worked as a full stack development intern for 6 months. Developed and maintained web pages using HTML, CSS, Bootstrap, and PHP. Learned Laravel framework and built CRUD applications with MySQL database.',
                'start_date'  => '2024-07-01',
                'end_date'    => '2024-12-31',
                'sort_order'  => 2,
            ],
        ];
        foreach ($experiences as $e) Experience::create($e);
    }
}

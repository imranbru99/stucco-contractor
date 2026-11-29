<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(480) 555-0100',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@sierracaststucco.com'],
            [
                'name' => 'Elena Vargas',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(480) 555-0101',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'crew@sierracaststucco.com'],
            [
                'name' => 'Noah Reyes',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(480) 555-0102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'SierraCast Stucco Co.',
            'company_phone' => '(480) 555-0194',
            'company_email' => 'hello@sierracaststucco.com',
            'whatsapp' => '14805550194',
            'service_area' => 'Phoenix, Scottsdale, Mesa & East Valley',
            'tax_rate' => '8.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Metal Lath Rolls (27x96)', 'sku' => 'STC-LATH-27', 'category' => 'lath', 'unit_cost' => 42, 'unit_price' => 78, 'stock_qty' => 64],
            ['name' => 'Scratch / Brown Base Mix (bag)', 'sku' => 'STC-BASE-80', 'category' => 'base', 'unit_cost' => 14, 'unit_price' => 26, 'stock_qty' => 220],
            ['name' => 'Finish Coat Sand Texture Kit', 'sku' => 'STC-FIN-SND', 'category' => 'finish', 'unit_cost' => 38, 'unit_price' => 72, 'stock_qty' => 48],
            ['name' => 'Acrylic Color Coat — Desert Sage', 'sku' => 'STC-ACR-DS', 'category' => 'acrylic', 'unit_cost' => 55, 'unit_price' => 98, 'stock_qty' => 36],
            ['name' => 'Acrylic Color Coat — Canyon Clay', 'sku' => 'STC-ACR-CC', 'category' => 'acrylic', 'unit_cost' => 55, 'unit_price' => 98, 'stock_qty' => 28],
            ['name' => 'Weep Screed 7/8" Bundle', 'sku' => 'STC-WEEP-78', 'category' => 'trim', 'unit_cost' => 62, 'unit_price' => 110, 'stock_qty' => 22],
            ['name' => 'Control Joint Expansion Kit', 'sku' => 'STC-CJ-10', 'category' => 'trim', 'unit_cost' => 48, 'unit_price' => 86, 'stock_qty' => 30],
            ['name' => 'Foam Accent Band Kit (10 ft)', 'sku' => 'STC-ACC-10', 'category' => 'accent', 'unit_cost' => 35, 'unit_price' => 68, 'stock_qty' => 40],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'kit', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Chen', 'email' => 'ava@example.com', 'phone' => '(480) 555-3301', 'company' => null, 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85255', 'address' => '8821 Via Linda'],
            ['name' => 'Marcus Holt', 'email' => 'marcus@desertlinehomes.com', 'phone' => '(602) 555-3310', 'company' => 'Desertline Homes', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85016', 'address' => '4100 E Camelback Rd'],
            ['name' => 'Sofia Alvarez', 'email' => 'ops@eastvalleyretail.com', 'phone' => '(480) 555-3399', 'company' => 'East Valley Retail Plaza', 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85210', 'address' => '1200 S Country Club Dr'],
            ['name' => 'Ryan Patel', 'email' => 'ryan.patel@example.com', 'phone' => '(480) 555-3188', 'company' => null, 'city' => 'Chandler', 'state' => 'AZ', 'zip' => '85226', 'address' => '74 Ocotillo Ridge'],
            ['name' => 'Lila Brooks', 'email' => 'lila@sunridgehoa.org', 'phone' => '(623) 555-3177', 'company' => 'Sunridge HOA', 'city' => 'Gilbert', 'state' => 'AZ', 'zip' => '85296', 'address' => '900 Val Vista Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Rear elevation crack remediation', 'service_type' => 'repair', 'status' => 'scheduled', 'sq_ft' => 420, 'quoted_amount' => 4850],
            ['customer' => 1, 'title' => 'Custom home traditional 3-coat', 'service_type' => 'three_coat', 'status' => 'in_progress', 'sq_ft' => 6400, 'quoted_amount' => 76800],
            ['customer' => 2, 'title' => 'Plaza façade acrylic recolor', 'service_type' => 'color_coat', 'status' => 'quoted', 'sq_ft' => 9800, 'quoted_amount' => 52400],
            ['customer' => 3, 'title' => 'Garage wing patch & texture match', 'service_type' => 'repair', 'status' => 'completed', 'sq_ft' => 280, 'quoted_amount' => 3100, 'final_amount' => 3280],
            ['customer' => 4, 'title' => 'HOA common-wall accent bands', 'service_type' => 'accents', 'status' => 'invoiced', 'sq_ft' => 1600, 'quoted_amount' => 18600, 'final_amount' => 18250],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for SierraCast ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * 0.086, 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * 1.086, 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * 1.086, 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Crack assess — Chen'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'measure',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Plaza color coat day 1'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(9)->setTime(6, 30),
                'ends_at' => now()->addDays(9)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Hairline Cracks Appear After Monsoon Season',
                'excerpt' => 'Thermal swing and splash-back are the usual suspects — here is how SierraCast diagnoses them.',
                'cover' => 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=1400&q=80',
                'body' => "Hairline cracks after monsoon season look alarming, but many are shallow finish movements from rapid wet/dry cycles. The danger is when cracks align with flashing failures or irrigation hitting the wall.\n\nSierraCast probes for soft sheathing, checks weep screeds, and only then stitches and texture-matches. If your cracks keep widening after every storm, stop patching with caulk and book an assessment.",
            ],
            [
                'title' => 'Traditional 3-Coat vs Acrylic Finish: Which Fits Your Home?',
                'excerpt' => 'Mass and fire resistance vs flexibility and color range — match the system to the elevation.',
                'cover' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1400&q=80',
                'body' => "Traditional three-coat stucco is still the workhorse for Arizona custom homes that want cement mass and longevity. Acrylic finishes shine when you need elasticity and a wide color palette over a sound base.\n\nNeither system forgives skipped paper, bad lath, or clogged weeps. Choose chemistry for the climate — and hire crews who respect the wall assembly underneath.",
            ],
            [
                'title' => 'Never Paint Stucco With Ordinary House Paint',
                'excerpt' => 'Film-forming paints trap vapor. Breathable color coats keep walls healthy.',
                'cover' => 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=1400&q=80',
                'body' => "Painting stucco with standard acrylic house paint can seal moisture into the assembly. In Phoenix heat that often shows up as blistering, dark staining, or soft patches behind the film.\n\nSierraCast specifies mineral or acrylic color coats designed for cementitious walls. Recolor when UV fade is uneven — do not trap the wall.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Cracking at window corners', 'body' => "1. Check for missing control joints and corner reinforcement.\n2. Probe for water staining under the sill flashing.\n3. Cut back to sound stucco, install mesh reinforcement, and rebuild coats.\n4. Finish-match texture after proper cure."],
            ['category' => 'issues', 'title' => 'Hollow sound behind finish coat', 'body' => "Delamination from the brown coat or base often sounds hollow. SierraCast taps the wall, marks loose areas, removes failed film, and re-keys a compatible system. Do not paint over hollow zones."],
            ['category' => 'guides', 'title' => 'Traditional 3-coat job timeline', 'body' => "Day 0: Weather protection, paper & lath.\nDay 1–2: Scratch coat.\nCure window: Brown coat after scratch sets.\nCure window: Finish / acrylic after brown cures.\nProtect elevations through punch-list and irrigation setbacks."],
            ['category' => 'guides', 'title' => 'How to care for new stucco', 'body' => "Keep sprinklers off walls. Clear weep screeds of mulch and soil. Avoid pressure washing for the first month. Use only breathable cleaners and color coats recommended for cementitious finishes."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.\n1. Add customers in CRM.\n2. Create a Job/Project with sq ft and quote.\n3. Schedule appointments for measure/install.\n4. Convert completed jobs to invoices and record payments.\n5. Use AI Studio for blog drafts and troubleshooting suggestions.\n6. Update company Settings for phone, WhatsApp, and tax rate."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.\nManager: jobs, inventory, invoices, scheduling.\nStaff: field-facing records and appointment updates.\nAssign roles on the Users resource."],
            ['category' => 'troubleshoot', 'title' => 'Job running over material estimate', 'body' => "Check actual wall area vs quote. Confirm extra coats due to porous brown coat. Log additional kits on the job notes, create a change-order invoice line, and update inventory stock quantities."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache. The public chatbot and AI Studio will prefer live models when keys are present."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}

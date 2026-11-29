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
                'phone' => '(614) 555-0170',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ventwright.example'],
            [
                'name' => 'Elena Brooks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(614) 555-0171',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'tech@ventwright.example'],
            [
                'name' => 'Jordan Miles',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(614) 555-0172',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ventwright Dryer Care',
            'company_phone' => '(614) 555-0174',
            'company_email' => 'hello@ventwright.example',
            'whatsapp' => '16145550174',
            'service_area' => 'Columbus, Dublin, Westerville & Central Ohio',
            'tax_rate' => '7.5',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Residential Full-Run Cleaning', 'sku' => 'SVC-RES-1', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 189, 'stock_qty' => 999],
            ['name' => 'Camera Inspection Add-On', 'sku' => 'SVC-CAM-1', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 99, 'stock_qty' => 999],
            ['name' => 'Multifamily Stack Cleaning', 'sku' => 'SVC-MF-1', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Rotary Brush Kit (set)', 'sku' => 'TOOL-BR-1', 'category' => 'tools', 'unit_cost' => 38, 'unit_price' => 0, 'stock_qty' => 18],
            ['name' => 'HEPA Vacuum Filter', 'sku' => 'SUP-HEPA-1', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 45, 'stock_qty' => 40],
            ['name' => 'Semi-Rigid Metal Transition (8 ft)', 'sku' => 'PART-HOSE-1', 'category' => 'parts', 'unit_cost' => 18, 'unit_price' => 54, 'stock_qty' => 60],
            ['name' => 'Metal Bird-Guard Cap', 'sku' => 'PART-CAP-1', 'category' => 'parts', 'unit_cost' => 14, 'unit_price' => 48, 'stock_qty' => 35],
            ['name' => 'Booster Fan Install Support', 'sku' => 'SVC-BOOST-1', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 425, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Ortiz', 'email' => 'maya@example.com', 'phone' => '(614) 555-2201', 'company' => null, 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43212', 'address' => '1840 West Fifth Ave'],
            ['name' => 'Chris Lang', 'email' => 'chris@glenwoodpm.com', 'phone' => '(614) 555-2210', 'company' => 'Glenwood Property Mgmt', 'city' => 'Dublin', 'state' => 'OH', 'zip' => '43017', 'address' => '5500 Frantz Rd'],
            ['name' => 'Priya Shah', 'email' => 'ops@riverbendflats.com', 'phone' => '(614) 555-2299', 'company' => 'Riverbend Flats', 'city' => 'Westerville', 'state' => 'OH', 'zip' => '43081', 'address' => '120 N State St'],
            ['name' => 'Evan Cole', 'email' => 'evan.cole@example.com', 'phone' => '(614) 555-2188', 'company' => null, 'city' => 'Upper Arlington', 'state' => 'OH', 'zip' => '43221', 'address' => '2100 Arlington Ave'],
            ['name' => 'Grace Kim', 'email' => 'grace@oakstreetlaundry.com', 'phone' => '(614) 555-2177', 'company' => 'Oak Street Laundry', 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43201', 'address' => '980 N High St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Slow dry — two-story residential', 'service_type' => 'residential', 'status' => 'scheduled', 'sq_ft' => 28, 'quoted_amount' => 219],
            ['customer' => 1, 'title' => 'Building A laundry stack sweep', 'service_type' => 'multifamily', 'status' => 'in_progress', 'sq_ft' => 120, 'quoted_amount' => 1850],
            ['customer' => 2, 'title' => 'Unit 3C camera inspection', 'service_type' => 'camera', 'status' => 'quoted', 'sq_ft' => 35, 'quoted_amount' => 289],
            ['customer' => 3, 'title' => 'Roof cap + bird nest clear', 'service_type' => 'cap_repair', 'status' => 'completed', 'sq_ft' => 22, 'quoted_amount' => 265, 'final_amount' => 255],
            ['customer' => 4, 'title' => 'Coin laundry bank maintenance', 'service_type' => 'commercial', 'status' => 'invoiced', 'sq_ft' => 90, 'quoted_amount' => 980, 'final_amount' => 960],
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
                    'notes' => 'Seeded demo dryer vent job for Ventwright ERP. sq_ft stores duct run length in feet.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * 0.075, 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * 1.075, 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * 1.075, 2) : 0,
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
            ['title' => 'Residential clean — Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'cleaning',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Stack sweep — Glenwood Bldg A'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'multifamily',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Slow Dry Times Usually Mean a Dirty Vent',
                'excerpt' => 'Before you replace the dryer, check the full duct run — lint dams and crushed elbows are the usual culprits in Columbus homes.',
                'cover' => 'https://images.unsplash.com/photo-1610557892470-55d9e80c0bce?auto=format&fit=crop&w=1400&q=80',
                'body' => "Clothes that need two or three cycles often point to restricted venting, not a failing machine. Lint packs into elbows, vinyl hose collapses, and exterior dampers stick shut.\n\nVentwright clears the full run with rotary brushes and HEPA vacuum, then notes hose condition so you can replace unsafe transitions with semi-rigid metal.",
            ],
            [
                'title' => 'Lint Fire Risk: What Homeowners Should Watch For',
                'excerpt' => 'Scorched smells, hot exterior caps, and lint around the dryer cabinet are early warnings — schedule a full-run clean before they escalate.',
                'cover' => 'https://images.unsplash.com/photo-1582735689369-4fe89db7114c?auto=format&fit=crop&w=1400&q=80',
                'body' => "Lint is highly flammable. Clean the trap after every load, keep the transition short and smooth, and never ignore a burning odor. Professional full-run cleaning every 12–18 months is the baseline for most Central Ohio households — sooner with pets or long duct runs.",
            ],
            [
                'title' => 'Multifamily Laundry Stacks Need a Maintenance Plan',
                'excerpt' => 'Shared trunks load differently than single homes. Property managers who schedule recurring cleans avoid overheating and tenant complaints.',
                'cover' => 'https://images.unsplash.com/photo-1460317440166-cc28afee0d78?auto=format&fit=crop&w=1400&q=80',
                'body' => "Apartment and condo laundry rooms feed vertical and horizontal trunks that accumulate lint faster under heavy use. Ventwright coordinates access, brushes main trunks and branches, and logs unit-level notes so maintenance knows which stacks need booster fans or roof-cap upgrades.",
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
            ['category' => 'issues', 'title' => 'Dryer still slow after cleaning the lint trap', 'body' => "1. Check the transition hose for crush or vinyl collapse.\n2. Inspect the exterior damper — it should open under airflow.\n3. Schedule a full-run professional cleaning.\n4. Consider camera scoping if dry times stay long."],
            ['category' => 'issues', 'title' => 'Burning smell during a dry cycle', 'body' => "Stop the dryer, clear the trap, and feel the exterior cap for excess heat. Do not keep running the machine. Call Ventwright for an urgent full-run clean and inspection — lint ignition risk is real."],
            ['category' => 'guides', 'title' => 'Homeowner checklist before the tech arrives', 'body' => "Clear the dryer area. Note gate codes and pets. Empty the lint trap. If possible, share dryer model and approximate duct exit (wall vs roof). Have payment ready for add-on hose or cap parts."],
            ['category' => 'guides', 'title' => 'How often to clean dryer vents', 'body' => "Most homes: every 12–18 months.\nLarge families / pets / long runs: every 6–12 months.\nMultifamily laundry rooms: quarterly or semi-annual.\nCommercial banks: per cycle volume — often monthly or quarterly."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.\n1. Add customers.\n2. Create a job with duct length (sq_ft field) and quote.\n3. Schedule cleaning or inspection visits.\n4. Track brush, hose, and cap inventory.\n5. Invoice and record payments.\n6. Use AI Studio for blog drafts.\n7. Update Settings for phone, WhatsApp, tax."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.\nManager: jobs, inventory, invoices, scheduling.\nStaff: field-facing records and appointment updates.\nAssign roles on the Users resource."],
            ['category' => 'troubleshoot', 'title' => 'Brush kit stock shows zero but techs have sets', 'body' => "Check open jobs still holding kits. Return tools on completed projects. Adjust stock_qty on Products after physical count."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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

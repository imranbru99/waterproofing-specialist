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
                'phone' => '(216) 555-0225',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@drykeel.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(216) 555-0225',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'field@drykeel.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(216) 555-0225',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Drykeel Waterproofing',
            'company_phone' => '(216) 555-0225',
            'company_email' => 'hello@drykeel.example',
            'whatsapp' => '12165550225',
            'service_area' => 'Cleveland, Lakewood, Parma & Northeast Ohio suburbs',
            'tax_rate' => '8.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Sump Pump 1/3 HP', 'sku' => 'WP-PUMP-13', 'category' => 'sump', 'unit_cost' => 18, 'unit_price' => 220, 'stock_qty' => 12],
            ['name' => 'Battery Backup Kit', 'sku' => 'WP-BATT-1', 'category' => 'sump', 'unit_cost' => 10, 'unit_price' => 480, 'stock_qty' => 6],
            ['name' => 'Interior Drain Tile (lf)', 'sku' => 'WP-DRAIN-LF', 'category' => 'interior', 'unit_cost' => 500, 'unit_price' => 0, 'stock_qty' => 300],
            ['name' => 'Exterior Membrane Roll', 'sku' => 'WP-MEMB-RL', 'category' => 'exterior', 'unit_cost' => 30, 'unit_price' => 0, 'stock_qty' => 20],
            ['name' => 'Crack Injection Kit', 'sku' => 'WP-INJ-KIT', 'category' => 'injection', 'unit_cost' => 25, 'unit_price' => 95, 'stock_qty' => 15],
            ['name' => 'Vapor Barrier Roll', 'sku' => 'WP-VAP-RL', 'category' => 'crawl', 'unit_cost' => 20, 'unit_price' => 0, 'stock_qty' => 12],
            ['name' => 'Drainage Board Sheet', 'sku' => 'WP-BOARD-1', 'category' => 'exterior', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 25],
            ['name' => 'Crew Day (waterproof)', 'sku' => 'SVC-CREW-DAY', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 1100, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Pat Murphy', 'email' => 'pat@lakewood.example', 'phone' => '(216) 555-7701', 'company' => null, 'city' => 'Lakewood', 'state' => 'OH', 'zip' => '44107', 'address' => '1450 Belle Ave'],
            ['name' => 'Linda Cho', 'email' => 'linda@parmahomes.example', 'phone' => '(440) 555-7710', 'company' => null, 'city' => 'Parma', 'state' => 'OH', 'zip' => '44129', 'address' => '5600 Ridge Rd'],
            ['name' => 'Greg Walsh', 'email' => 'greg@ohiocity.example', 'phone' => '(216) 555-7799', 'company' => 'Ohio City Rentals', 'city' => 'Cleveland', 'state' => 'OH', 'zip' => '44113', 'address' => '2200 W 25th St'],
            ['name' => 'Nina Brooks', 'email' => 'nina@shaker.example', 'phone' => '(216) 555-7188', 'company' => null, 'city' => 'Shaker Heights', 'state' => 'OH', 'zip' => '44120', 'address' => '16800 S Park Blvd'],
            ['name' => 'Omar Hassan', 'email' => 'omar@commercialdeck.example', 'phone' => '(216) 555-7177', 'company' => 'Parking Deck Ops', 'city' => 'Cleveland', 'state' => 'OH', 'zip' => '44114', 'address' => '100 Public Square'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Interior drain — Lakewood', 'service_type' => 'interior', 'status' => 'scheduled', 'sq_ft' => 80, 'quoted_amount' => 9800],
            ['customer' => 1, 'title' => 'Exterior membrane — Parma', 'service_type' => 'exterior', 'status' => 'in_progress', 'sq_ft' => 120, 'quoted_amount' => 18600],
            ['customer' => 2, 'title' => 'Sump + battery backup', 'service_type' => 'sump', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 2400],
            ['customer' => 3, 'title' => 'Crack injection — Ohio City', 'service_type' => 'injection', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 1850, 'final_amount' => 1850],
            ['customer' => 4, 'title' => 'Crawl encapsulation', 'service_type' => 'crawl', 'status' => 'invoiced', 'sq_ft' => 900, 'quoted_amount' => 7200, 'final_amount' => 7200],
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
                    'notes' => 'Seeded demo job for Drykeel ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.00/100), 2) : 0,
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
            ['title' => 'Moisture assessment — Lakewood'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'assessment',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Excavation start — Parma'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'excavation',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Map Moisture Before You Dig',
                'excerpt' => 'Wrong system, same wet floor.',
                'cover' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Drykeel documents entry points and gutters before proposing drains or membranes.",
            ],
            [
                'title' => 'Sump Capacity Matches Lake-Effect Rain',
                'excerpt' => 'Pumps fail when undersized.',
                'cover' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80',
                'body' => "We pull pump SKUs and backup kits from inventory for storm weeks.",
            ],
            [
                'title' => 'Exterior Membranes Need Drainage Boards',
                'excerpt' => 'Membrane alone is not a system.',
                'cover' => 'https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Backfill windows and board layers are staged on the job card.",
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
            ['category' => 'issues', 'title' => 'Sump runs constantly after install', 'body' => "1. Check float.
2. Confirm discharge path.
3. Look for groundwater surge.
4. Verify pump size."],
            ['category' => 'issues', 'title' => 'Wall still seeps after injection', 'body' => "Reassess crack type, add ports, or escalate to drain system."],
            ['category' => 'guides', 'title' => 'Homeowner prep for interior drain', 'body' => "Clear basement edges. Move storage. Confirm power for sump. Secure pets."],
            ['category' => 'guides', 'title' => 'Waterproof job sequence', 'body' => "Assess.
Quote.
Parts pull.
Install.
Test pump.
Photo notes.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a waterproof job.
3. Schedule crews.
4. Track pumps and membranes.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointments."],
            ['category' => 'troubleshoot', 'title' => 'Pump inventory shows zero', 'body' => "Recount warehouse. Check open jobs holding sump kits."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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

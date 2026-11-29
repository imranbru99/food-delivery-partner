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
                'phone' => '(512) 555-0124',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@routecove.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0124',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@routecove.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0124',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Routecove Delivery',
            'company_phone' => '(512) 555-0124',
            'company_email' => 'hello@routecove.example',
            'whatsapp' => '15125550124',
            'service_area' => 'Austin, Round Rock, South Congress & Travis County',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Insulated Delivery Bag', 'sku' => 'EQ-BAG-1', 'category' => 'equipment', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 120],
            ['name' => 'Cooler Insert Kit', 'sku' => 'EQ-CLR-1', 'category' => 'equipment', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Partner Onboarding Fee', 'sku' => 'SVC-ONB-1', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 199, 'stock_qty' => 999],
            ['name' => 'Route Stop (standard)', 'sku' => 'SVC-STOP-1', 'category' => 'service', 'unit_cost' => 2.5, 'unit_price' => 6.5, 'stock_qty' => 999],
            ['name' => 'Catering Drop Slot', 'sku' => 'SVC-CAT-1', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Courier Shift Hour', 'sku' => 'SVC-SHF-1', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 32, 'stock_qty' => 999],
            ['name' => 'Branded Bag Setup', 'sku' => 'SVC-BRAND-1', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Analytics Report', 'sku' => 'SVC-ANL-1', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 75, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Chen', 'email' => 'maya@eastsidekitchen.example', 'phone' => '(512) 555-3301', 'company' => 'Eastside Kitchen', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78702', 'address' => '900 E 5th St'],
            ['name' => 'Luis Ortega', 'email' => 'ops@socokitchen.example', 'phone' => '(512) 555-3310', 'company' => 'SoCo Kitchen', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1600 S Congress'],
            ['name' => 'Harper Quinn', 'email' => 'harper@roundrockeats.example', 'phone' => '(512) 555-3399', 'company' => 'Round Rock Eats', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '200 N Mays'],
            ['name' => 'Dev Patel', 'email' => 'dev@travisoffice.example', 'phone' => '(512) 555-3188', 'company' => 'Travis Office Collective', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '400 W 2nd'],
            ['name' => 'Nina Brooks', 'email' => 'nina@example.com', 'phone' => '(512) 555-3177', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '2100 S Lamar'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Onboard — Eastside Kitchen', 'service_type' => 'onboard', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 199],
            ['customer' => 1, 'title' => 'Last-mile week — SoCo', 'service_type' => 'lastmile', 'status' => 'in_progress', 'sq_ft' => 420, 'quoted_amount' => 2730],
            ['customer' => 2, 'title' => 'Catering drop — Travis Office', 'service_type' => 'catering', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 180],
            ['customer' => 3, 'title' => 'Bag program — Round Rock Eats', 'service_type' => 'bags', 'status' => 'completed', 'sq_ft' => 40, 'quoted_amount' => 480, 'final_amount' => 480],
            ['customer' => 4, 'title' => 'Analytics — Eastside review', 'service_type' => 'analytics', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 75, 'final_amount' => 75],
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
                    'notes' => 'Seeded demo job for Routecove ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Partner kickoff — Eastside'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'onboard',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Catering drop — Travis Office'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'catering',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Set Route Windows',
                'excerpt' => 'ETAs beat hope.',
                'cover' => 'https://images.unsplash.com/photo-1556740749-887f6717d7e4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Routecove maps prep time against traffic bands so kitchens plate at the right minute.",
            ],
            [
                'title' => 'Reading a Partner SLA Report',
                'excerpt' => 'Late tickets are teachable.',
                'cover' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every week we review dropouts by zone so menus and zones improve together.",
            ],
            [
                'title' => 'Bags That Survive Peak Friday',
                'excerpt' => 'Inventory is the product.',
                'cover' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1200&q=80',
                'body' => "We ticket bag replacements so couriers are not improvising with grocery totes.",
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
            ['category' => 'issues', 'title' => 'Ticket arrived cold', 'body' => "1. Check route ETA vs plate time.
2. Review bag seal notes.
3. Credit per SLA.
4. Adjust prep offset."],
            ['category' => 'issues', 'title' => 'Partner missing from dispatch board', 'body' => "Confirm onboard status, zone assignment, and menu feed. Re-sync from the partner job."],
            ['category' => 'guides', 'title' => 'Prep checklist before partner go-live', 'body' => "1. Confirm zone map.
2. Issue bags.
3. Test menu feed.
4. Book first courier shift."],
            ['category' => 'guides', 'title' => 'From onboard to first Friday peak', 'body' => "Kickoff.
Soft launch.
SLA review.
Scale shifts.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add restaurant partners.
2. Create a route job.
3. Schedule courier shifts.
4. Track bags and coolers.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: routes, inventory, invoices, scheduling.
Staff: dispatch notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Bag inventory shows zero mid-shift', 'body' => "Return bags from completed routes. Adjust after physical count. Check open branded programs."],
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

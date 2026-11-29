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
                'phone' => '(575) 555-7402',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@margincove.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(575) 555-7402',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'stays@margincove.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(575) 555-7402',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Margincove Chapter Desk',
            'company_phone' => '(575) 555-7402',
            'company_email' => 'hello@margincove.example',
            'whatsapp' => '15755557402',
            'service_area' => 'Taos, Northern New Mexico & U.S. writing therapy retreat corridors',
            'tax_rate' => '8.19',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Intake Brief', 'sku' => 'MC-BRIEF', 'category' => 'service', 'unit_cost' => 17, 'unit_price' => 355, 'stock_qty' => 999],
            ['name' => 'Chapter Match Desk', 'sku' => 'MC-CHAP', 'category' => 'service', 'unit_cost' => 13, 'unit_price' => 740, 'stock_qty' => 999],
            ['name' => 'Prose Itinerary', 'sku' => 'MC-PRO', 'category' => 'service', 'unit_cost' => 21, 'unit_price' => 275, 'stock_qty' => 999],
            ['name' => 'Desk Lodging Desk', 'sku' => 'MC-DESK', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 230, 'stock_qty' => 999],
            ['name' => 'Draft Packet Routing', 'sku' => 'MC-DRFT', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Guest Care Pack', 'sku' => 'MC-CARE', 'category' => 'supplies', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 29],
            ['name' => 'Private Concierge Add-On', 'sku' => 'MC-PRIV', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Retreat-Week Support Day', 'sku' => 'MC-SUP', 'category' => 'service', 'unit_cost' => 11, 'unit_price' => 158, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(575) 555-7601', 'company' => null, 'city' => 'Taos', 'state' => 'NM', 'zip' => '87571', 'address' => '216 Paseo del Pueblo Norte'],
            ['name' => 'Evan Brooks', 'email' => 'evan@plazacircuit.example', 'phone' => '(575) 555-7602', 'company' => 'Plaza Circuit', 'city' => 'Taos', 'state' => 'NM', 'zip' => '87571', 'address' => '100 Kit Carson Rd'],
            ['name' => 'Maya Quinn', 'email' => 'ops@arroyoserve.example', 'phone' => '(575) 555-7603', 'company' => 'Arroyo Serve', 'city' => 'Arroyo Seco', 'state' => 'NM', 'zip' => '87514', 'address' => '200 NM-150'],
            ['name' => 'Theo Park', 'email' => 'theo.park@example.com', 'phone' => '(575) 555-7604', 'company' => null, 'city' => 'Ranchos de Taos', 'state' => 'NM', 'zip' => '87557', 'address' => '222 St Francis Plaza'],
            ['name' => 'Avery Ng', 'email' => 'avery@margincovenet.example', 'phone' => '(575) 555-7605', 'company' => 'Margincove Network', 'city' => 'Taos', 'state' => 'NM', 'zip' => '87571', 'address' => '300 Bent St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 355],
            ['customer' => 1, 'title' => 'Chapter - Plaza Circuit', 'service_type' => 'chapter', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 740],
            ['customer' => 2, 'title' => 'Prose - Arroyo Serve', 'service_type' => 'prose', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 275],
            ['customer' => 3, 'title' => 'Desk - Park', 'service_type' => 'desk', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 230, 'final_amount' => 230],
            ['customer' => 4, 'title' => 'Draft - Margincove Net', 'service_type' => 'draft', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 145, 'final_amount' => 145],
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
                    'notes' => 'Seeded demo job for Margincove ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.19/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.19/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.19/100), 2) : 0,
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
            ['title' => 'Brief - Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Chapter - Plaza Circuit'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'chapter',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Intake Briefs Need Chapter Windows on Day One',
                'excerpt' => 'A vague chapter list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1200&q=80',
                'body' => "Margincove keeps desk holds and kit counts on one Taos board.",
            ],
            [
                'title' => 'Prose Itineraries Fail Without Schedule Backups',
                'excerpt' => 'A pin alone is not a writing therapy plan.',
                'cover' => 'https://images.unsplash.com/photo-1433086966358-54859d0ed716?auto=format&fit=crop&w=1200&q=80',
                'body' => "Prose jobs attach protocol notes before deposits lock.",
            ],
            [
                'title' => 'Draft Packets Need Inventory Credits',
                'excerpt' => 'Group chats lose kit counts.',
                'cover' => 'https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Packet jobs publish credits per stay.",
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
            ['category' => 'issues', 'title' => 'Chapter cancelled after retreat nights locked', 'body' => "Open the chapter desk, hold retreat nights, then update the match with alternate desk suites."],
            ['category' => 'issues', 'title' => 'Draft packet short mid-stay', 'body' => "Pull the packet board, reissue notes, then confirm with the desk suite."],
            ['category' => 'guides', 'title' => 'First writing therapy retreat intake checklist', 'body' => "1. List chapter and desk needs.
2. Note draft preferences.
3. Share suite windows.
4. Flag packet budget band."],
            ['category' => 'guides', 'title' => 'From intake to last checkout close', 'body' => "Intake.
Chapter match.
Prose itinerary.
Desk lodging.
Draft packet.
Retreat-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests.
2. Create writing therapy retreat matches.
3. Schedule intakes.
4. Track care packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: stays, inventory, invoices, scheduling.
Staff: booking status and guest updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-stay', 'body' => "Reconcile issued packs against open stays, restock, and pause add-ons until counts match."],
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
    }
}

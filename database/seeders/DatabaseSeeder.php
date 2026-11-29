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
                'phone' => '(713) 555-0613',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@rigmarkequipment.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(713) 555-0613',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'yard@rigmarkequipment.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(713) 555-0613',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Rigmark Equipment',
            'company_phone' => '(713) 555-0613',
            'company_email' => 'hello@rigmarkequipment.example',
            'whatsapp' => '17135550613',
            'service_area' => 'Houston, Pasadena, Pearland, Katy & Gulf Freeway corridor',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Scissor Lift Day', 'sku' => 'EQ-SCI', 'category' => 'equipment', 'unit_cost' => 95, 'unit_price' => 185, 'stock_qty' => 18],
            ['name' => 'Boom Lift Day', 'sku' => 'EQ-BOOM', 'category' => 'equipment', 'unit_cost' => 180, 'unit_price' => 320, 'stock_qty' => 10],
            ['name' => 'Generator 45kW Day', 'sku' => 'EQ-GEN', 'category' => 'equipment', 'unit_cost' => 140, 'unit_price' => 275, 'stock_qty' => 12],
            ['name' => 'Light Tower Night', 'sku' => 'EQ-LT', 'category' => 'equipment', 'unit_cost' => 70, 'unit_price' => 145, 'stock_qty' => 16],
            ['name' => 'Temp Fence Panel Day', 'sku' => 'EQ-FNC', 'category' => 'equipment', 'unit_cost' => 4, 'unit_price' => 9, 'stock_qty' => 400],
            ['name' => 'Compressor Day + Hose Kit', 'sku' => 'EQ-CMP', 'category' => 'equipment', 'unit_cost' => 55, 'unit_price' => 110, 'stock_qty' => 14],
            ['name' => 'Delivery Zone A', 'sku' => 'SVC-DEL', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Harness / PPE Kit', 'sku' => 'SUP-PPE', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 35, 'stock_qty' => 50],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ray Delgado', 'email' => 'ray@gulfcoastgc.example', 'phone' => '(713) 555-7301', 'company' => 'Gulf Coast GC', 'city' => 'Houston', 'state' => 'TX', 'zip' => '77061', 'address' => '8800 Telephone Rd'],
            ['name' => 'Kim Porter', 'email' => 'kim@pearlandbuilds.example', 'phone' => '(713) 555-7310', 'company' => 'Pearland Builds', 'city' => 'Pearland', 'state' => 'TX', 'zip' => '77581', 'address' => '2500 Broadway St'],
            ['name' => 'Omar Hassan', 'email' => 'ops@katyeventco.org', 'phone' => '(713) 555-7399', 'company' => 'Katy Event Co', 'city' => 'Katy', 'state' => 'TX', 'zip' => '77494', 'address' => '500 Pin Oak Rd'],
            ['name' => 'Tina Brooks', 'email' => 'tina.brooks@example.com', 'phone' => '(713) 555-7388', 'company' => null, 'city' => 'Pasadena', 'state' => 'TX', 'zip' => '77506', 'address' => '100 S Shaver St'],
            ['name' => 'Luis Mendez', 'email' => 'luis@shipchannelmech.example', 'phone' => '(713) 555-7377', 'company' => 'Ship Channel Mech', 'city' => 'Houston', 'state' => 'TX', 'zip' => '77012', 'address' => '7200 Navigation Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Scissor week — Gulf Coast GC', 'service_type' => 'lift', 'status' => 'scheduled', 'sq_ft' => 7, 'quoted_amount' => 1295],
            ['customer' => 1, 'title' => 'Generator — Pearland Builds', 'service_type' => 'generator', 'status' => 'in_progress', 'sq_ft' => 5, 'quoted_amount' => 1375],
            ['customer' => 2, 'title' => 'Light towers — Katy Event Co', 'service_type' => 'light', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 435],
            ['customer' => 3, 'title' => 'Fence package — Brooks site', 'service_type' => 'fence', 'status' => 'completed', 'sq_ft' => 14, 'quoted_amount' => 1260, 'final_amount' => 1240],
            ['customer' => 4, 'title' => 'Boom + delivery — Ship Channel', 'service_type' => 'delivery', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 1475, 'final_amount' => 1475],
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
                    'notes' => 'Seeded demo job for Rigmark ERP.',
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
            ['title' => 'Yard pickup — Gulf Coast GC'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(1)->setTime(7, 0),
                'ends_at' => now()->addDays(1)->setTime(8, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Site delivery — Pearland Builds'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'delivery',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Inspection Tags Before the Gate Opens',
                'excerpt' => 'Hours meters do not lie.',
                'cover' => 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1200&q=80',
                'body' => "Rigmark checkout photos catch soft tires and dead batteries before Houston traffic does.",
            ],
            [
                'title' => 'Delivery Windows Need a Site Contact',
                'excerpt' => 'GPS alone is not enough.',
                'cover' => 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every delivery ticket stores who meets the truck and where to stage.",
            ],
            [
                'title' => 'Damage Deposits Without Ambiguity',
                'excerpt' => 'Return checklists protect both sides.',
                'cover' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80',
                'body' => "Yard returns walk the same punch list that left with the unit.",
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
            ['category' => 'issues', 'title' => 'Lift will not start on site', 'body' => "1. Verify fuel/battery.
2. Walk remote sequence.
3. Dispatch swap if needed.
4. Log downtime on the rental."],
            ['category' => 'issues', 'title' => 'Generator overload trip', 'body' => "Confirm load estimate, resize unit, and update the ticket with new SKU."],
            ['category' => 'guides', 'title' => 'Prep your site for delivery', 'body' => "1. Clear staging area.
2. Name a site contact.
3. Note gate codes.
4. Confirm working height for lifts."],
            ['category' => 'guides', 'title' => 'From reservation to return', 'body' => "Reserve.
Deposit.
Inspect out.
Deliver.
Use.
Inspect in.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create rental jobs.
3. Schedule deliveries.
4. Track yard inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: rentals, inventory, invoices, scheduling.
Staff: yard tags and delivery notes."],
            ['category' => 'troubleshoot', 'title' => 'Unit shows available but tagged out', 'body' => "Reconcile Projects status, scan yard board, and correct the asset status."],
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

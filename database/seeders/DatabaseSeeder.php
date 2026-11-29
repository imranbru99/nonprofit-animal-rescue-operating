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
                'phone' => '(828) 555-0137',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@harborpackrescue.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(828) 555-0137',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'care@harborpackrescue.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(828) 555-0137',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Harborpack Animal Rescue',
            'company_phone' => '(828) 555-0137',
            'company_email' => 'hello@harborpackrescue.example',
            'whatsapp' => '18285550137',
            'service_area' => 'Asheville, Hendersonville, Weaverville, Black Mountain & WNC',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Adoption Counseling Hour', 'sku' => 'AR-ADOPT', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Foster Support Visit', 'sku' => 'AR-FOSTER', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Intake Transport Run', 'sku' => 'AR-INTAKE', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Foster Starter Kit', 'sku' => 'SUP-FSK', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Carrier Loaner', 'sku' => 'EQ-CAR', 'category' => 'equipment', 'unit_cost' => 6, 'unit_price' => 0, 'stock_qty' => 30],
            ['name' => 'Medical Care Day Fund', 'sku' => 'SUP-MED', 'category' => 'supplies', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Spay/Neuter Voucher', 'sku' => 'DOC-SN', 'category' => 'supplies', 'unit_cost' => 50, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Donor Receipt Pack', 'sku' => 'DOC-DON', 'category' => 'supplies', 'unit_cost' => 2, 'unit_price' => 0, 'stock_qty' => 500],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Riley Hayes', 'email' => 'riley@example.com', 'phone' => '(828) 555-3301', 'company' => null, 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28801', 'address' => '40 N French Broad Ave'],
            ['name' => 'Jordan Price', 'email' => 'jordan@wncfosters.org', 'phone' => '(828) 555-3310', 'company' => 'WNC Foster Circle', 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28806', 'address' => '900 Haywood Rd'],
            ['name' => 'Sam Rivera', 'email' => 'ops@hendersonvillepets.org', 'phone' => '(828) 555-3399', 'company' => 'Hendersonville Pets United', 'city' => 'Hendersonville', 'state' => 'NC', 'zip' => '28792', 'address' => '200 N Main St'],
            ['name' => 'Alex Kim', 'email' => 'alex.kim@example.com', 'phone' => '(828) 555-3188', 'company' => null, 'city' => 'Black Mountain', 'state' => 'NC', 'zip' => '28711', 'address' => '100 Cherry St'],
            ['name' => 'Casey Boone', 'email' => 'casey@weavervillefriends.org', 'phone' => '(828) 555-3177', 'company' => 'Weaverville Friends of Pets', 'city' => 'Weaverville', 'state' => 'NC', 'zip' => '28787', 'address' => '25 N Main St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Intake — bonded pair dogs', 'service_type' => 'intake', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 0],
            ['customer' => 1, 'title' => 'Foster — WNC Circle litter', 'service_type' => 'foster', 'status' => 'in_progress', 'sq_ft' => 21, 'quoted_amount' => 0],
            ['customer' => 2, 'title' => 'Adoption — Hayes household match', 'service_type' => 'adoption', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 0],
            ['customer' => 3, 'title' => 'Medical hold — dental + spay', 'service_type' => 'medical', 'status' => 'completed', 'sq_ft' => 14, 'quoted_amount' => 0, 'final_amount' => 0],
            ['customer' => 4, 'title' => 'Donor stewardship — spring appeal', 'service_type' => 'donor', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 0, 'final_amount' => 0],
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
                    'notes' => 'Seeded demo job for Harborpack ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Adoption counseling — Riley Hayes'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'adoption',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Foster check-in — WNC Circle'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'foster',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Foster-First Beats Warehouse Capacity',
                'excerpt' => 'Homes heal better than crowded rooms.',
                'cover' => 'https://images.unsplash.com/photo-1548686304-89d188a8000c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Harborpack grows capacity through supported fosters so animals practice household life before adoption.",
            ],
            [
                'title' => 'What Belongs in an Honest Adoption Packet',
                'excerpt' => 'Known medical and behavior notes protect everyone.',
                'cover' => 'https://images.unsplash.com/photo-1601758174114-e711c0cbaa69?auto=format&fit=crop&w=1200&q=80',
                'body' => "We would rather lose a rushed match than send a surprise home.",
            ],
            [
                'title' => 'How Restricted Donations Stay Restricted',
                'excerpt' => 'Board-ready tracking is part of trust.',
                'cover' => 'https://images.unsplash.com/photo-1415369629372-26f2fe60c467?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP tags map gifts to medical holds and care days supporters can understand.",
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
            ['category' => 'issues', 'title' => 'Foster needs emergency backup', 'body' => "1. Call the foster support line.
2. Log the issue on the animal case.
3. Dispatch a transport or backup foster.
4. Update supplies if needed."],
            ['category' => 'issues', 'title' => 'Adoption return within trial', 'body' => "Reopen the case, schedule a counseling debrief, and pause public listing until notes are updated."],
            ['category' => 'guides', 'title' => 'New foster checklist', 'body' => "1. Complete orientation.
2. Receive starter kit.
3. Confirm vet clinic preference.
4. Schedule first check-in."],
            ['category' => 'guides', 'title' => 'From intake to adoption', 'body' => "Intake.
Medical hold if needed.
Foster.
Listing.
Counseling match.
Follow-up."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add animals and fosters.
2. Create intake/adoption cases.
3. Schedule counseling and check-ins.
4. Track kits and vouchers.
5. Record donations/invoices.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: animals, fosters, donations, scheduling.
Staff: case notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Carrier loaner missing after adoption', 'body' => "Return carriers on completed cases. Adjust stock. Charge replacement if lost per foster agreement."],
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

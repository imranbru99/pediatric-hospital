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
                'phone' => '(303) 555-0973',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@larkwingkids.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0973',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@larkwingkids.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0973',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Larkwing Children\'s Hospital',
            'company_phone' => '(303) 555-0973',
            'company_email' => 'hello@larkwingkids.example',
            'whatsapp' => '13035550973',
            'service_area' => 'Aurora, Denver, Boulder & Front Range',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Pediatric ED Pathway', 'sku' => 'LW-EDP', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 850, 'stock_qty' => 999],
            ['name' => 'Inpatient Admission Day', 'sku' => 'LW-ADM', 'category' => 'service', 'unit_cost' => 1440, 'unit_price' => 4200, 'stock_qty' => 999],
            ['name' => 'Specialty OR Coord', 'sku' => 'LW-ORC', 'category' => 'service', 'unit_cost' => 240, 'unit_price' => 9800, 'stock_qty' => 999],
            ['name' => 'Respiratory Care Session', 'sku' => 'LW-RSP', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Family Liaison Update', 'sku' => 'LW-FLI', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Discharge Planning', 'sku' => 'LW-DCP', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Pediatric Neb Kit', 'sku' => 'LW-NEB', 'category' => 'supplies', 'unit_cost' => 35, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Family Welcome Pack', 'sku' => 'LW-FWP', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 100],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Morales', 'email' => 'ava@example.com', 'phone' => '(303) 555-8001', 'company' => null, 'city' => 'Aurora', 'state' => 'CO', 'zip' => '80045', 'address' => '13123 E 16th Ave'],
            ['name' => 'Derek Kim', 'email' => 'derek@denverpeds.example', 'phone' => '(303) 555-8010', 'company' => 'Denver Peds Referral', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80218', 'address' => '1400 E Boulder St'],
            ['name' => 'Priya Shah', 'email' => 'ops@boulderchild.org', 'phone' => '(303) 555-8099', 'company' => 'Boulder Child Network', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '1100 Spruce St'],
            ['name' => 'Marcus Cole', 'email' => 'marcus.cole@example.com', 'phone' => '(720) 555-4188', 'company' => null, 'city' => 'Centennial', 'state' => 'CO', 'zip' => '80112', 'address' => '9200 E Mineral Ave'],
            ['name' => 'Elena Ruiz', 'email' => 'elena@frontrangekids.example', 'phone' => '(303) 555-4177', 'company' => 'Front Range Kids Group', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80205', 'address' => '3400 Blake St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'ED pathway — Morales', 'service_type' => 'ed', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 850],
            ['customer' => 1, 'title' => 'Admission — Denver Peds', 'service_type' => 'admit', 'status' => 'in_progress', 'sq_ft' => 3, 'quoted_amount' => 12600],
            ['customer' => 2, 'title' => 'Specialty OR — Boulder Child', 'service_type' => 'or', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 9800],
            ['customer' => 3, 'title' => 'Respiratory — Cole', 'service_type' => 'resp', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 960, 'final_amount' => 960],
            ['customer' => 4, 'title' => 'Discharge — Front Range Kids', 'service_type' => 'discharge', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 320, 'final_amount' => 320],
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
                    'notes' => 'Seeded demo job for Larkwing ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.31/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2) : 0,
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
            ['title' => 'Family liaison — Morales'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'liaison',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'OR block — Boulder Child'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'or',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Admission Boards Calm Anxious Parents',
                'excerpt' => 'Mystery waits erode trust.',
                'cover' => 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1200&q=80',
                'body' => "Larkwing stores acuity notes on the inpatient job.",
            ],
            [
                'title' => 'Specialty OR Clearance Without Fax Trees',
                'excerpt' => 'Labs need one file.',
                'cover' => 'https://images.unsplash.com/photo-1540541338287-286dd32cdece?auto=format&fit=crop&w=1200&q=80',
                'body' => "We publish NPO windows beside invoices.",
            ],
            [
                'title' => 'Discharge Plans Families Can Actually Follow',
                'excerpt' => 'Scripts and follow-ups must sync.',
                'cover' => 'https://images.unsplash.com/photo-1666214280557-f1b502b0c4f1?auto=format&fit=crop&w=1200&q=80',
                'body' => "Discharge jobs attach appointment boards.",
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
            ['category' => 'issues', 'title' => 'Neb kit stock shows zero', 'body' => "1. Pause non-urgent respiratory starts.
2. Confirm open cases holding kits.
3. Restock after count.
4. Adjust inventory."],
            ['category' => 'issues', 'title' => 'Family welcome pack low', 'body' => "Check open admissions. Restock after count. Note on supply board."],
            ['category' => 'guides', 'title' => 'First pediatric admission checklist', 'body' => "1. Bring insurance cards and meds list.
2. Pack comfort items.
3. Confirm caregiver phone.
4. Ask liaison for next update time."],
            ['category' => 'guides', 'title' => 'From ED to discharge', 'body' => "ED.
Admit.
Specialty/OR.
Liaison updates.
Discharge.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/families.
2. Create hospital cases.
3. Schedule OR/liaison.
4. Track nebs and packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: liaison status updates."],
            ['category' => 'troubleshoot', 'title' => 'OR block double-booked', 'body' => "Check appointment board for overlapping rooms. Move elective cases."],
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

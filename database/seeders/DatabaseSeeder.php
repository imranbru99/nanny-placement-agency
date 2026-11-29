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
                'phone' => '(617) 555-0170',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@hearthmatch.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(617) 555-0170',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'advisors@hearthmatch.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(617) 555-0170',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Hearthmatch Nanny Agency',
            'company_phone' => '(617) 555-0170',
            'company_email' => 'hello@hearthmatch.example',
            'whatsapp' => '16175550170',
            'service_area' => 'Boston, Cambridge, Brookline, Newton & MetroWest',
            'tax_rate' => '6.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Full-Time Placement Fee', 'sku' => 'NP-FT', 'category' => 'service', 'unit_cost' => 800, 'unit_price' => 4200, 'stock_qty' => 999],
            ['name' => 'Part-Time Placement Fee', 'sku' => 'NP-PT', 'category' => 'service', 'unit_cost' => 500, 'unit_price' => 2600, 'stock_qty' => 999],
            ['name' => 'Newborn Specialist Fee', 'sku' => 'NP-NB', 'category' => 'service', 'unit_cost' => 700, 'unit_price' => 3800, 'stock_qty' => 999],
            ['name' => 'Trial Day Coordination', 'sku' => 'NP-TRIAL', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 180, 'stock_qty' => 999],
            ['name' => 'Backup Day Booking', 'sku' => 'NP-BACK', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Background Check Pack', 'sku' => 'SUP-BGC', 'category' => 'supplies', 'unit_cost' => 25, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Candidate Profile Kit', 'sku' => 'SUP-PRF', 'category' => 'supplies', 'unit_cost' => 10, 'unit_price' => 35, 'stock_qty' => 999],
            ['name' => 'Replacement Window Support', 'sku' => 'NP-REP', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 900, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Olivia Grant', 'email' => 'olivia@example.com', 'phone' => '(617) 555-3301', 'company' => null, 'city' => 'Boston', 'state' => 'MA', 'zip' => '02116', 'address' => '200 Boylston St'],
            ['name' => 'Daniel Park', 'email' => 'daniel@cambridgefamily.com', 'phone' => '(617) 555-3310', 'company' => 'Cambridge Family Collective', 'city' => 'Cambridge', 'state' => 'MA', 'zip' => '02139', 'address' => '100 Mass Ave'],
            ['name' => 'Aisha Rahman', 'email' => 'ops@brooklineparents.org', 'phone' => '(617) 555-3399', 'company' => 'Brookline Parents Network', 'city' => 'Brookline', 'state' => 'MA', 'zip' => '02445', 'address' => '333 Washington St'],
            ['name' => 'Ethan Brooks', 'email' => 'ethan.brooks.ma@example.com', 'phone' => '(617) 555-3188', 'company' => null, 'city' => 'Newton', 'state' => 'MA', 'zip' => '02458', 'address' => '100 Walnut St'],
            ['name' => 'Sofia Reyes', 'email' => 'sofia@metrowestkids.org', 'phone' => '(617) 555-3177', 'company' => 'MetroWest Kids Alliance', 'city' => 'Waltham', 'state' => 'MA', 'zip' => '02453', 'address' => '400 Main St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Full-time search — Back Bay twins', 'service_type' => 'fulltime', 'status' => 'scheduled', 'sq_ft' => 45, 'quoted_amount' => 4200],
            ['customer' => 1, 'title' => 'Newborn specialist — Cambridge', 'service_type' => 'newborn', 'status' => 'in_progress', 'sq_ft' => 50, 'quoted_amount' => 3800],
            ['customer' => 2, 'title' => 'Part-time after-school — Brookline', 'service_type' => 'parttime', 'status' => 'quoted', 'sq_ft' => 20, 'quoted_amount' => 2600],
            ['customer' => 3, 'title' => 'Trial days — Newton household', 'service_type' => 'trial', 'status' => 'completed', 'sq_ft' => 25, 'quoted_amount' => 360, 'final_amount' => 360],
            ['customer' => 4, 'title' => 'Backup pool onboarding — Waltham', 'service_type' => 'backup', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 480, 'final_amount' => 470],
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
                    'notes' => 'Seeded demo job for Hearthmatch ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2) : 0,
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
            ['title' => 'Intake consult — Grant family'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Trial day debrief — Newton'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'debrief',
                'starts_at' => now()->addDays(2)->setTime(16, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Trial Days Beat Perfect Résumés',
                'excerpt' => 'Chemistry shows up in the living room, not the PDF.',
                'cover' => 'https://images.unsplash.com/photo-1476703993599-0035a21b17a9?auto=format&fit=crop&w=1200&q=80',
                'body' => "Hearthmatch structures paid trials with feedback forms so both sides decide with data.",
            ],
            [
                'title' => 'Schedule Honesty Prevents Month-Two Turnover',
                'excerpt' => 'Hidden evening expectations break placements.',
                'cover' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1200&q=80',
                'body' => "We document hours, overtime norms, and backup plans on the search brief.",
            ],
            [
                'title' => 'Replacement Windows Need Tracking',
                'excerpt' => 'Guarantee periods fail when dates live only in email.',
                'cover' => 'https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP jobs store guarantee windows so rematches stay fair.",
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
            ['category' => 'issues', 'title' => 'Candidate withdraws after trial', 'body' => "1. Capture trial feedback.
2. Reopen shortlist.
3. Adjust brief if needed.
4. Update search status in ERP."],
            ['category' => 'issues', 'title' => 'Family schedule changes mid-search', 'body' => "Update hours on the job, re-screen shortlist, and reschedule interviews."],
            ['category' => 'guides', 'title' => 'Family intake checklist', 'body' => "1. Define hours and ages.
2. List non-negotiables.
3. Share commute constraints.
4. Set trial budget."],
            ['category' => 'guides', 'title' => 'From intake to start date', 'body' => "Intake.
Shortlist.
Interviews.
Trial.
Offer.
Start paperwork."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add families.
2. Create a search job.
3. Schedule interviews/trials.
4. Track candidate kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: searches, inventory, invoices, scheduling.
Staff: interview and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Background check pack inventory zero', 'body' => "Reorder packs, adjust stock, and pause new onboardings until SKUs return."],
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

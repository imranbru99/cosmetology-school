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
                'phone' => '(615) 555-0188',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@velvetcoil.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(615) 555-0188',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'admissions@velvetcoil.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(615) 555-0188',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Velvetcoil Cosmetology',
            'company_phone' => '(615) 555-0188',
            'company_email' => 'hello@velvetcoil.example',
            'whatsapp' => '16155550188',
            'service_area' => 'Nashville, Franklin, Murfreesboro & Middle Tennessee',
            'tax_rate' => '9.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Cosmetology Diploma Seat', 'sku' => 'COS-DIP', 'category' => 'service', 'unit_cost' => 800, 'unit_price' => 12500, 'stock_qty' => 999],
            ['name' => 'Esthetics Track Seat', 'sku' => 'COS-EST', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 6200, 'stock_qty' => 999],
            ['name' => 'Nail Tech Program Seat', 'sku' => 'COS-NAIL', 'category' => 'service', 'unit_cost' => 300, 'unit_price' => 4800, 'stock_qty' => 999],
            ['name' => 'Board Coaching Block', 'sku' => 'COS-BOARD', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Student Starter Kit', 'sku' => 'SUP-KIT', 'category' => 'supplies', 'unit_cost' => 95, 'unit_price' => 285, 'stock_qty' => 60],
            ['name' => 'Mannequin Head Pack', 'sku' => 'EQ-MANN', 'category' => 'equipment', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Clinic Color Tube Bundle', 'sku' => 'SUP-COLOR', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 68, 'stock_qty' => 120],
            ['name' => 'CE Workshop Seat', 'sku' => 'COS-CE', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 149, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jade Miller', 'email' => 'jade@example.com', 'phone' => '(615) 555-3301', 'company' => null, 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37203', 'address' => '200 4th Ave N'],
            ['name' => 'Priya Santos', 'email' => 'priya@franklinsalon.com', 'phone' => '(615) 555-3310', 'company' => 'Franklin Salon Collective', 'city' => 'Franklin', 'state' => 'TN', 'zip' => '37064', 'address' => '120 3rd Ave S'],
            ['name' => 'Noah Ellis', 'email' => 'ops@murfbeauty.org', 'phone' => '(615) 555-3399', 'company' => 'Murfreesboro Beauty Hub', 'city' => 'Murfreesboro', 'state' => 'TN', 'zip' => '37129', 'address' => '100 W Main St'],
            ['name' => 'Ava Chen', 'email' => 'ava.chen@example.com', 'phone' => '(615) 555-3188', 'company' => null, 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37209', 'address' => '5401 Charlotte Pike'],
            ['name' => 'Riley Brooks', 'email' => 'riley@midtnspa.com', 'phone' => '(615) 555-3177', 'company' => 'Mid TN Spa Partners', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37215', 'address' => '4004 Hillsboro Pike'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Diploma — Jade Miller', 'service_type' => 'diploma', 'status' => 'scheduled', 'sq_ft' => 1500, 'quoted_amount' => 12500],
            ['customer' => 1, 'title' => 'Esthetics — Santos', 'service_type' => 'esthetics', 'status' => 'in_progress', 'sq_ft' => 750, 'quoted_amount' => 6200],
            ['customer' => 2, 'title' => 'Nail tech — Ellis', 'service_type' => 'nails', 'status' => 'quoted', 'sq_ft' => 600, 'quoted_amount' => 4800],
            ['customer' => 3, 'title' => 'Board coaching — Ava Chen', 'service_type' => 'board', 'status' => 'completed', 'sq_ft' => 20, 'quoted_amount' => 320, 'final_amount' => 320],
            ['customer' => 4, 'title' => 'Clinic guest block — Mid TN', 'service_type' => 'clinic', 'status' => 'invoiced', 'sq_ft' => 8, 'quoted_amount' => 240, 'final_amount' => 240],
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
                    'notes' => 'Seeded demo job for Velvetcoil ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2) : 0,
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
            ['title' => 'Diploma theory — Jade'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'theory',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Clinic floor — Priya Santos'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'clinic',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Clinic Hours That Count Toward the Board',
                'excerpt' => 'Guest services beat mannequin-only weeks.',
                'cover' => 'https://images.unsplash.com/photo-1522335789203-aabd92fc6283?auto=format&fit=crop&w=1200&q=80',
                'body' => "Velvetcoil schedules student clinics so clock hours include real client work.",
            ],
            [
                'title' => 'Sanitation Habits Boards Actually Check',
                'excerpt' => 'Logs matter as much as the blowout.',
                'cover' => 'https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=1200&q=80',
                'body' => "We tie sterilization drills to each practical block.",
            ],
            [
                'title' => 'Building a Portfolio Before Graduation',
                'excerpt' => 'Photos and service notes should not be last-minute.',
                'cover' => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clinic jobs store before/after notes students can reuse.",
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
            ['category' => 'issues', 'title' => 'Missed clinic floor hours', 'body' => "1. Notify the floor manager.
2. Request a make-up clinic slot.
3. Do not log hours you did not work.
4. Update the enrollment record."],
            ['category' => 'issues', 'title' => 'Kit items missing before practical', 'body' => "Check kit inventory on the enrollment, request a restock, and confirm before board coaching."],
            ['category' => 'guides', 'title' => 'Prep for your campus tour', 'body' => "1. Bring questions about clock hours.
2. Ask about clinic guest volume.
3. Review kit costs.
4. Confirm start dates."],
            ['category' => 'guides', 'title' => 'From enrollment to board day', 'body' => "Enroll.
Theory blocks.
Clinic rotations.
Board coaching.
Exam.
Invoice closed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add students/clients.
2. Create an enrollment job.
3. Schedule theory and clinics.
4. Track kits and mannequins.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: enrollments, inventory, invoices, scheduling.
Staff: intake and clinic desk updates."],
            ['category' => 'troubleshoot', 'title' => 'Clinic chair double-booked', 'body' => "Check appointment overlaps, move the later guest, and confirm station on the job."],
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

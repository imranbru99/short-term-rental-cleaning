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
                'phone' => '(512) 555-0515',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@turnnest.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0515',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'turns@turnnest.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0515',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Turnnest Clean',
            'company_phone' => '(512) 555-0515',
            'company_email' => 'hello@turnnest.example',
            'whatsapp' => '15125550515',
            'service_area' => 'Austin, Round Rock, Cedar Park, South Congress & Central Texas STRs',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Same-Day Turnover', 'sku' => 'STR-TURN', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'Deep Clean', 'sku' => 'STR-DEEP', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Linen Swap Set', 'sku' => 'STR-LIN', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Mid-Stay Refresh', 'sku' => 'STR-MID', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Owner Quality Check', 'sku' => 'STR-QC', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Offsite Laundry Bundle', 'sku' => 'STR-LAU', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Toiletry Restock Kit', 'sku' => 'SUP-TOI', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 100],
            ['name' => 'Trash Bag Case', 'sku' => 'SUP-BAG', 'category' => 'supplies', 'unit_cost' => 16, 'unit_price' => 0, 'stock_qty' => 40],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Morales', 'email' => 'ava@sochohosts.example', 'phone' => '(512) 555-4401', 'company' => 'SoCo Hosts', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1400 S Congress'],
            ['name' => 'Ben Okonkwo', 'email' => 'ben.okonkwo@example.com', 'phone' => '(512) 555-4410', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '200 W 2nd St'],
            ['name' => 'Chloe Park', 'email' => 'ops@roundrockstays.example', 'phone' => '(512) 555-4499', 'company' => 'Round Rock Stays', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '100 E Main'],
            ['name' => 'Diego Ruiz', 'email' => 'diego.ruiz@example.com', 'phone' => '(512) 555-4188', 'company' => null, 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '500 S Bell'],
            ['name' => 'Hannah Lee', 'email' => 'hannah@eastsideunits.example', 'phone' => '(512) 555-4177', 'company' => 'Eastside Units', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78702', 'address' => '1100 E 6th St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Turnover — SoCo Hosts duplex', 'service_type' => 'turnover', 'status' => 'scheduled', 'sq_ft' => 1100, 'quoted_amount' => 185],
            ['customer' => 1, 'title' => 'Deep clean — Okonkwo condo', 'service_type' => 'deep', 'status' => 'in_progress', 'sq_ft' => 900, 'quoted_amount' => 320],
            ['customer' => 2, 'title' => 'Linen swap route — Round Rock Stays', 'service_type' => 'linen', 'status' => 'quoted', 'sq_ft' => 0, 'quoted_amount' => 220],
            ['customer' => 3, 'title' => 'Mid-stay — Eastside Units', 'service_type' => 'midstay', 'status' => 'completed', 'sq_ft' => 850, 'quoted_amount' => 95, 'final_amount' => 95],
            ['customer' => 4, 'title' => 'Owner QC — Ruiz Cedar Park', 'service_type' => 'owner', 'status' => 'invoiced', 'sq_ft' => 1400, 'quoted_amount' => 75, 'final_amount' => 75],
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
                    'notes' => 'Seeded demo job for Turnnest ERP.',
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
            ['title' => 'Checkout turn — SoCo Hosts'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'turnover',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(14, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Deep clean — Okonkwo'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'deep',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(13, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Photo Checklists Stop Guest Surprises',
                'excerpt' => 'If the bed is not photographed, assume it is not ready.',
                'cover' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1200&q=80',
                'body' => "Turnnest uploads turn photos so Austin hosts confirm before check-in.",
            ],
            [
                'title' => 'Linen Pars Belong on the Property Record',
                'excerpt' => 'Running out of towels mid-weekend hurts reviews.',
                'cover' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1200&q=80',
                'body' => "We track sets per unit on the job.",
            ],
            [
                'title' => 'Mid-Stay Refreshes Keep Long Bookings Happy',
                'excerpt' => 'Trash and towels matter on day four.',
                'cover' => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=1200&q=80',
                'body' => "Light refreshes protect multi-night stays without a full turnover.",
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
            ['category' => 'issues', 'title' => 'Checkout late — turn window compressed', 'body' => "1. Confirm new ETA.
2. Reassign crew if needed.
3. Prioritize beds/baths.
4. Notify host with photos."],
            ['category' => 'issues', 'title' => 'Missing toiletries after turn', 'body' => "Restock from kit, update inventory, note on checklist."],
            ['category' => 'guides', 'title' => 'Host prep for turnover day', 'body' => "1. Share lock codes.
2. Confirm checkout time.
3. Note special instructions.
4. Keep linen pars updated."],
            ['category' => 'guides', 'title' => 'From booking to guest-ready', 'body' => "Book.
Access.
Clean.
Photo checklist.
Restock.
Confirm.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add host clients.
2. Create a turn job.
3. Schedule the window.
4. Track linen/supplies.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: turns, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Toiletry kit stock shows zero', 'body' => "Reorder kits. Adjust inventory. Link kits to open turns."],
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

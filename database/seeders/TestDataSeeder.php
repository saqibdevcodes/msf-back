<?php

namespace Database\Seeders;

use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class TestDataSeeder extends Seeder
{
    private function timestamps($now)
    {
        return [
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }

    public function run(): void
    {
        $requiredTables = [
            'roles','users','gadget_inventory','shoppers','projects','project_files',
            'branches','assignments','media','expenses','reviews','review_media',
            'payments','bank_details','audit_logs','notifications',
        ];

        foreach ($requiredTables as $table) {
            if (!Schema::hasTable($table)) return;
        }

        $faker = Faker::create();
        $now = now();

        $adminId = DB::table('users')->where('email', 'admin@example.com')->value('id');
        $shopperRoleId = DB::table('roles')->where('name', 'SHOPPER')->value('id');

        if (!$adminId || !$shopperRoleId) return;

        // ================== GADGETS ==================
        $gadgetIds = [];
        $gadgetData = [];

        for ($i = 0; $i < 5; $i++) {
            $id = (string) Str::uuid();
            $gadgetIds[] = $id;

            $gadgetData[] = array_merge([
                'id' => $id,
                'device_name' => $faker->randomElement(['Android','iPhone','Samsung','Xiaomi']).' '.$faker->randomElement(['A','Pro','Max']).'-'.$faker->numberBetween(10,99),
                'imei' => (string) $faker->unique()->numerify('###############'),
                'status' => $faker->randomElement(['AVAILABLE','ASSIGNED','MAINTENANCE']),
            ], $this->timestamps($now));
        }
        DB::table('gadget_inventory')->insert($gadgetData);

        // ================== USERS + SHOPPERS ==================
        $shopperIds = [];

        for ($i = 0; $i < 8; $i++) {
            $userId = (string) Str::uuid();

            DB::table('users')->insert(array_merge([
                'id' => $userId,
                'first_name' => $faker->firstName(),
                'last_name' => $faker->lastName(),
                'email' => $faker->unique()->safeEmail(),
                'password' => bcrypt('password'),
                'phone' => $faker->optional()->e164PhoneNumber(),
                'status' => 'ACTIVE',
                'role_id' => $shopperRoleId,
            ], $this->timestamps($now)));

            $shopperId = (string) Str::uuid();
            $shopperIds[] = $shopperId;

            DB::table('shoppers')->insert(array_merge([
                'id' => $shopperId,
                'user_id' => $userId,
                'region' => $faker->randomElement(['Central','North','South','East','West']),
                'city' => $faker->city(),
                'experience_years' => $faker->numberBetween(0,10),
                'gender' => $faker->randomElement(['Male','Female']),
                'age' => $faker->numberBetween(18,55),
                'has_vehicle' => $faker->boolean(40),
                'gadget_id' => $faker->optional(0.7)->randomElement($gadgetIds),
            ], $this->timestamps($now)));
        }

        // ================== PROJECTS ==================
        $projectIds = [];

        for ($i = 0; $i < 3; $i++) {
            $id = (string) Str::uuid();
            $projectIds[] = $id;

            $start = now()->addDays($faker->numberBetween(-30,10));
            $end = (clone $start)->addDays($faker->numberBetween(5,30));

            DB::table('projects')->insert(array_merge([
                'id' => $id,
                'name' => 'Project '.$faker->words(3,true),
                'description' => $faker->optional()->paragraph(),
                'start_date' => $start,
                'end_date' => $end,
                'base_payment' => $faker->randomFloat(2,50,300),
                'travel_allowance' => $faker->randomFloat(2,0,50),
                'food_allowance' => $faker->randomFloat(2,0,50),
                'type' => $faker->randomElement(['AUDIT','MYSTERY_SHOPPING','SURVEY']),
            ], $this->timestamps($now)));
        }

        // ================== BRANCHES ==================
        $branchIdsByProject = [];

        foreach ($projectIds as $projectId) {
            $branchIdsByProject[$projectId] = [];

            for ($i = 0; $i < 5; $i++) {
                $id = (string) Str::uuid();
                $branchIdsByProject[$projectId][] = $id;

                DB::table('branches')->insert(array_merge([
                    'id' => $id,
                    'project_id' => $projectId,
                    'name' => 'Branch '.$faker->company(),
                    'address' => $faker->streetAddress(),
                    'region' => $faker->randomElement(['Central','North','South','East','West']),
                    'city' => $faker->city(),
                    'latitude' => $faker->latitude(),
                    'longitude' => $faker->longitude(),
                    'qr_code' => $faker->optional()->uuid(),
                    'task_code' => strtoupper($faker->bothify('TASK-####-??')),
                ], $this->timestamps($now)));
            }
        }

        // ================== ASSIGNMENTS + RELATED ==================
        $assignmentIds = [];

        for ($i = 0; $i < 15; $i++) {
            $projectId = $faker->randomElement($projectIds);
            $branchId = $faker->randomElement($branchIdsByProject[$projectId]);
            $shopperId = $faker->randomElement($shopperIds);

            $id = (string) Str::uuid();
            $assignmentIds[] = $id;

            $start = now()->addDays($faker->numberBetween(-10,10))->addMinutes($faker->numberBetween(0,600));
            $end = $faker->boolean(70) ? (clone $start)->addMinutes($faker->numberBetween(30,240)) : null;

            DB::table('assignments')->insert(array_merge([
                'id' => $id,
                'project_id' => $projectId,
                'branch_id' => $branchId,
                'shopper_id' => $shopperId,
                'assigned_by' => $adminId,
                'start_time' => $start,
                'end_time' => $end,
                'base_payment' => $faker->randomFloat(2,50,200),
                'travel_allowance' => $faker->randomFloat(2,0,50),
                'food_allowance' => $faker->randomFloat(2,0,50),
                'advance_paid' => $faker->boolean(25) ? $faker->randomFloat(2,0,50) : null,
                'status' => $faker->randomElement(['ASSIGNED','IN_PROGRESS','SUBMITTED','APPROVED','REJECTED']),
            ], $this->timestamps($now)));

            // MEDIA
            for ($m = 0; $m < $faker->numberBetween(0,3); $m++) {
                DB::table('media')->insert(array_merge([
                    'id' => (string) Str::uuid(),
                    'assignment_id' => $id,
                    'type' => $faker->randomElement(['VIDEO','IMAGE','AUDIO']),
                    'file_url' => 'https://example.test/media/'.Str::uuid(),
                    'device_id' => $faker->optional()->bothify('DEV-########'),
                    'camera_type' => $faker->optional()->randomElement(['FRONT','BACK']),
                    'resolution' => $faker->optional()->randomElement(['720p','1080p','4K']),
                    'latitude' => $faker->optional()->latitude(),
                    'longitude' => $faker->optional()->longitude(),
                    'watermark_verified' => $faker->boolean(60),
                    'timestamp_verified' => $faker->boolean(70),
                    'ai_score' => $faker->optional()->randomFloat(2,0,100),
                    'ai_status' => $faker->optional()->randomElement(['OK','FLAGGED']),
                ], $this->timestamps($now)));
            }

            // EXPENSES
            for ($e = 0; $e < $faker->numberBetween(0,2); $e++) {
                DB::table('expenses')->insert(array_merge([
                    'id' => (string) Str::uuid(),
                    'assignment_id' => $id,
                    'type' => $faker->randomElement(['TRAVEL','FOOD','PARKING']),
                    'amount' => $faker->randomFloat(2,1,50),
                    'receipt_url' => $faker->optional()->url(),
                    'ocr_amount' => $faker->optional()->randomFloat(2,1,50),
                    'status' => $faker->randomElement(['PENDING','APPROVED','REJECTED']),
                ], $this->timestamps($now)));
            }

            // REVIEWS
            if ($faker->boolean(60)) {
                $reviewId = (string) Str::uuid();

                DB::table('reviews')->insert(array_merge([
                    'id' => $reviewId,
                    'assignment_id' => $id,
                    'given_by' => $adminId,
                    'role' => 'ADMIN',
                    'text' => $faker->optional()->sentence(12),
                ], $this->timestamps($now)));

                if ($faker->boolean(50)) {
                    DB::table('review_media')->insert(array_merge([
                        'id' => (string) Str::uuid(),
                        'review_id' => $reviewId,
                        'type' => $faker->randomElement(['IMAGE','VOICE']),
                        'file_url' => 'https://example.test/review-media/'.Str::uuid(),
                    ], $this->timestamps($now)));
                }
            }
        }

        // ================== PAYMENTS ==================
        foreach (array_slice($shopperIds, 0, 5) as $shopperId) {
            $projectId = $faker->randomElement($projectIds);

            DB::table('payments')->insert(array_merge([
                'id' => (string) Str::uuid(),
                'shopper_id' => $shopperId,
                'project_id' => $projectId,
                'total_amount' => $faker->randomFloat(2,100,600),
                'approved_expenses' => $faker->randomFloat(2,0,120),
                'advance' => $faker->randomFloat(2,0,100),
                'final_amount' => 0,
                'status' => $faker->randomElement(['PENDING','APPROVED','PAID']),
                'payment_method' => $faker->optional()->randomElement(['BANK','CASH','WALLET']),
                'transaction_ref' => $faker->optional()->bothify('TXN-########'),
            ], $this->timestamps($now)));
        }

        // ================== BANK ==================
        foreach (DB::table('users')->limit(5)->pluck('id') as $userId) {
            DB::table('bank_details')->insert(array_merge([
                'id' => (string) Str::uuid(),
                'user_id' => $userId,
                'account_number' => $faker->bankAccountNumber(),
                'iban' => $faker->optional()->iban(),
                'bank_name' => $faker->company().' Bank',
                'wallet_type' => $faker->optional()->randomElement(['EASYPAISA','JAZZCASH','PAYPAL']),
            ], $this->timestamps($now)));
        }

        // ================== AUDIT ==================
        for ($i = 0; $i < 15; $i++) {
            DB::table('audit_logs')->insert(array_merge([
                'id' => (string) Str::uuid(),
                'user_id' => $faker->boolean(80) ? $adminId : null,
                'action' => $faker->sentence(),
                'entity_type' => $faker->randomElement(['ASSIGNMENT','PROJECT','PAYMENT']),
                'entity_id' => (string) Str::uuid(),
            ], $this->timestamps($now)));
        }

        // ================== NOTIFICATIONS ==================
        foreach (DB::table('users')->limit(10)->pluck('id') as $userId) {
            DB::table('notifications')->insert(array_merge([
                'id' => (string) Str::uuid(),
                'user_id' => $userId,
                'title' => $faker->sentence(4),
                'message' => $faker->sentence(12),
                'is_read' => $faker->boolean(30),
            ], $this->timestamps($now)));
        }
    }
}

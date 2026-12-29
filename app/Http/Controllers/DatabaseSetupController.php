<?php

namespace App\Http\Controllers;

use App\Models\AdminUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use PDO;

class DatabaseSetupController extends Controller
{
    public function setup(Request $request)
    {
        $defaultConnection = config('database.default');
        $dbConfig = config("database.connections.{$defaultConnection}", []);
        $dbName = $dbConfig['database'] ?? '';
        $steps = [];
        $tablesStatus = [];
        $error = null;
        $defaultAdminCreated = false;
        $defaultAdminEmail = env('ADMIN_DEFAULT_EMAIL', 'admin@pearlconrail.com');
        $defaultAdminPassword = env('ADMIN_DEFAULT_PASSWORD', 'Admin@12345');

        try {
            // 1. Ensure database exists
            if ($defaultConnection === 'mysql') {
                $host = $dbConfig['host'] ?? '127.0.0.1';
                $port = $dbConfig['port'] ?? '3306';
                $username = $dbConfig['username'] ?? 'root';
                $password = $dbConfig['password'] ?? '';
                $charset = $dbConfig['charset'] ?? 'utf8mb4';
                $collation = $dbConfig['collation'] ?? 'utf8mb4_unicode_ci';

                try {
                    $dsn = "mysql:host={$host};port={$port};charset={$charset}";
                    $pdo = new PDO($dsn, $username, $password, [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_TIMEOUT => 5,
                    ]);
                    $safeDbName = str_replace('`', '``', $dbName);
                    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$safeDbName}` CHARACTER SET {$charset} COLLATE {$collation}");
                    $steps[] = [
                        'label' => "MySQL database `{$dbName}` verified / created.",
                        'status' => 'ok',
                    ];
                } catch (\Throwable $e) {
                    $steps[] = [
                        'label' => "Could not run CREATE DATABASE directly (normal on shared hosting if DB already exists): " . $e->getMessage(),
                        'status' => 'warn',
                    ];
                }

                DB::purge($defaultConnection);
                DB::reconnect($defaultConnection);
            } elseif ($defaultConnection === 'sqlite') {
                $sqlitePath = str_starts_with($dbName, DIRECTORY_SEPARATOR) || preg_match('/^[A-Za-z]:\\\\/', $dbName)
                    ? $dbName
                    : base_path($dbName);
                $dir = dirname($sqlitePath);
                if (!File::isDirectory($dir)) {
                    File::makeDirectory($dir, 0755, true);
                }
                if (!File::exists($sqlitePath)) {
                    File::put($sqlitePath, '');
                    $steps[] = [
                        'label' => "SQLite database file created at {$sqlitePath}.",
                        'status' => 'ok',
                    ];
                } else {
                    $steps[] = [
                        'label' => "SQLite database file already exists at {$sqlitePath}.",
                        'status' => 'ok',
                    ];
                }
                config(["database.connections.sqlite.database" => $sqlitePath]);
                DB::purge('sqlite');
                DB::reconnect('sqlite');
            }

            // 2. Test connection
            DB::connection()->getPdo();
            $steps[] = [
                'label' => "Database connection successful ({$defaultConnection}).",
                'status' => 'ok',
            ];

            // 3. Create / verify tables safely (idempotent)
            $tables = [
                'admin_users' => function (Blueprint $table) {
                    $table->id();
                    $table->string('name', 120);
                    $table->string('email', 150)->unique();
                    $table->string('password');
                    $table->string('role', 50)->default('admin');
                    $table->boolean('is_active')->default(true);
                    $table->timestamp('last_login_at')->nullable();
                    $table->timestamps();
                },
                'enquiries' => function (Blueprint $table) {
                    $table->id();
                    $table->string('full_name', 150);
                    $table->string('company_name', 150);
                    $table->string('country', 100)->nullable();
                    $table->string('phone_number', 50)->nullable();
                    $table->string('email_address', 150);
                    $table->string('subject', 200)->nullable();
                    $table->text('message');
                    $table->string('referral_source', 100)->nullable();
                    $table->string('status', 30)->default('new');
                    $table->text('admin_notes')->nullable();
                    $table->string('ip_address', 64)->nullable();
                    $table->timestamps();
                },
                'blogs' => function (Blueprint $table) {
                    $table->id();
                    $table->string('title', 255);
                    $table->string('slug', 255)->unique();
                    $table->string('image', 255)->nullable();
                    $table->longText('description');
                    $table->boolean('is_active')->default(true);
                    $table->string('meta_title', 255)->nullable();
                    $table->text('seo_keywords')->nullable();
                    $table->string('geo_region', 50)->nullable();
                    $table->string('geo_place_name', 120)->nullable();
                    $table->text('meta_description')->nullable();
                    $table->timestamps();
                },
                'visitors' => function (Blueprint $table) {
                    $table->id();
                    $table->string('ip_address', 64)->unique();
                    $table->string('country', 100)->nullable();
                    $table->string('country_code', 10)->nullable();
                    $table->string('region', 100)->nullable();
                    $table->string('city', 100)->nullable();
                    $table->string('isp', 150)->nullable();
                    $table->decimal('latitude', 10, 7)->nullable();
                    $table->decimal('longitude', 10, 7)->nullable();
                    $table->text('user_agent')->nullable();
                    $table->string('browser', 80)->nullable();
                    $table->string('platform', 80)->nullable();
                    $table->string('device', 40)->nullable();
                    $table->string('referrer', 500)->nullable();
                    $table->string('first_page', 500)->nullable();
                    $table->string('last_page', 500)->nullable();
                    $table->unsignedBigInteger('visits_count')->default(1);
                    $table->timestamp('first_visited_at')->nullable();
                    $table->timestamp('last_visited_at')->nullable();
                    $table->timestamps();
                },
                'visitor_page_visits' => function (Blueprint $table) {
                    $table->id();
                    $table->foreignId('visitor_id')->constrained('visitors')->cascadeOnDelete();
                    $table->string('ip_address', 64)->index();
                    $table->string('page_url', 500);
                    $table->string('page_path', 255);
                    $table->string('page_title', 255)->nullable();
                    $table->string('referrer', 500)->nullable();
                    $table->timestamp('visited_at')->nullable();
                    $table->timestamps();
                },
            ];

            foreach ($tables as $tableName => $callback) {
                $existed = Schema::hasTable($tableName);
                if (!$existed) {
                    Schema::create($tableName, $callback);
                    $tablesStatus[] = [
                        'name' => $tableName,
                        'action' => 'Created',
                        'rows' => DB::table($tableName)->count(),
                    ];
                } else {
                    $tablesStatus[] = [
                        'name' => $tableName,
                        'action' => 'Already Exists (Verified)',
                        'rows' => DB::table($tableName)->count(),
                    ];
                }
            }

            // 3b. Ensure new SEO / ARO / GEO columns exist on existing `blogs` table
            if (Schema::hasTable('blogs')) {
                $blogNewColumns = [
                    'meta_title' => fn (Blueprint $t) => $t->string('meta_title', 255)->nullable()->after('is_active'),
                    'seo_keywords' => fn (Blueprint $t) => $t->text('seo_keywords')->nullable()->after('meta_title'),
                    'geo_region' => fn (Blueprint $t) => $t->string('geo_region', 50)->nullable()->after('seo_keywords'),
                    'geo_place_name' => fn (Blueprint $t) => $t->string('geo_place_name', 120)->nullable()->after('geo_region'),
                    'meta_description' => fn (Blueprint $t) => $t->text('meta_description')->nullable()->after('geo_place_name'),
                ];
                $addedBlogCols = [];
                foreach ($blogNewColumns as $col => $definition) {
                    if (!Schema::hasColumn('blogs', $col)) {
                        Schema::table('blogs', function (Blueprint $table) use ($definition) {
                            $definition($table);
                        });
                        $addedBlogCols[] = $col;
                    }
                }
                if (!empty($addedBlogCols)) {
                    $list = implode(', ', $addedBlogCols);
                    $steps[] = [
                        'label' => "Added new columns to `blogs` table: {$list}.",
                        'status' => 'ok',
                    ];
                    foreach ($tablesStatus as &$row) {
                        if ($row['name'] === 'blogs') {
                            $row['action'] = "Updated (Added: {$list})";
                        }
                    }
                    unset($row);
                }
            }

            // 4. Keep Laravel migrations table in sync
            try {
                if (File::isDirectory(database_path('migrations'))) {
                    Artisan::call('migrate', ['--force' => true]);
                    $migrateOutput = trim(Artisan::output());
                    $steps[] = [
                        'label' => 'Migrations synced: ' . ($migrateOutput ?: 'Nothing to migrate.'),
                        'status' => 'ok',
                    ];
                }
            } catch (\Throwable $e) {
                $steps[] = [
                    'label' => 'Migration sync notice: ' . $e->getMessage(),
                    'status' => 'warn',
                ];
            }

            // 5. Ensure default admin user exists
            if (AdminUser::count() === 0) {
                AdminUser::create([
                    'name' => 'Pearlcon Admin',
                    'email' => $defaultAdminEmail,
                    'password' => Hash::make($defaultAdminPassword),
                    'role' => 'super_admin',
                    'is_active' => true,
                ]);
                $defaultAdminCreated = true;
                $steps[] = [
                    'label' => "Default admin account created ({$defaultAdminEmail}).",
                    'status' => 'ok',
                ];
            } else {
                $steps[] = [
                    'label' => 'Admin account(s) already exist — no changes made to existing logins.',
                    'status' => 'ok',
                ];
            }

            // Refresh row counts
            foreach ($tablesStatus as &$row) {
                if (Schema::hasTable($row['name'])) {
                    $row['rows'] = DB::table($row['name'])->count();
                }
            }
            unset($row);

            // 6. Ensure upload directory exists
            $uploadDir = public_path('uploads/blogs');
            if (!File::isDirectory($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
                $steps[] = [
                    'label' => 'Created upload folder: public/uploads/blogs',
                    'status' => 'ok',
                ];
            } else {
                $steps[] = [
                    'label' => 'Upload folder verified: public/uploads/blogs',
                    'status' => 'ok',
                ];
            }
        } catch (\Throwable $e) {
            $error = $e->getMessage();
        }

        if ($request->query('format') === 'json') {
            return response()->json([
                'success' => $error === null,
                'connection' => $defaultConnection,
                'database' => $dbName,
                'error' => $error,
                'steps' => $steps,
                'tables' => $tablesStatus,
                'default_admin_created' => $defaultAdminCreated,
                'admin_login_url' => route('admin.login'),
            ], $error ? 500 : 200);
        }

        return view('setup-database', compact(
            'defaultConnection',
            'dbName',
            'steps',
            'tablesStatus',
            'error',
            'defaultAdminCreated',
            'defaultAdminEmail',
            'defaultAdminPassword'
        ));
    }
}

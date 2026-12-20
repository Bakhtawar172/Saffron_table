<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Shared helpers for the admin / kitchen / delivery / order-desk panels. */
class Ops
{
    /** Same clock as the old site (Pakistan time) and make sure the ops tables/columns exist. */
    public static function boot(): void
    {
        date_default_timezone_set('Asia/Karachi');
        DB::statement("SET time_zone = '+05:00'");

        if (session('ops_schema_late_v2')) {
            return;
        }
        $cols = [
            'user_id' => 'INT NULL', 'item_ids' => 'VARCHAR(255) NULL',
            'order_type' => "VARCHAR(20) NOT NULL DEFAULT 'delivery'",
            'eta_at' => 'DATETIME NULL', 'accepted_at' => 'DATETIME NULL',
            'kitchen_staff_id' => 'INT NULL', 'kitchen_supervisor_id' => 'INT NULL',
            'delivery_staff_id' => 'INT NULL', 'delivery_supervisor_id' => 'INT NULL',
            'prep_eta_at' => 'DATETIME NULL', 'prep_started_at' => 'DATETIME NULL',
            'ready_at' => 'DATETIME NULL', 'dispatched_at' => 'DATETIME NULL',
            'delivered_at' => 'DATETIME NULL', 'order_taker_id' => 'INT NULL',
            'order_taking_supervisor_id' => 'INT NULL',
            'source' => "VARCHAR(20) NOT NULL DEFAULT 'restaurant'",
            // late-delivery tracking
            'promised_eta_at' => 'DATETIME NULL',
            'late_minutes' => 'INT NOT NULL DEFAULT 0',
            'late_level' => "VARCHAR(20) NOT NULL DEFAULT 'on_time'",
            'late_reason' => 'VARCHAR(255) NULL',
            'penalty_amount' => 'INT NOT NULL DEFAULT 0',
            'penalty_status' => 'VARCHAR(20) NULL',
            // late-kitchen tracking
            'promised_prep_eta_at' => 'DATETIME NULL',
            'kitchen_late_minutes' => 'INT NOT NULL DEFAULT 0',
            'kitchen_late_level' => "VARCHAR(20) NOT NULL DEFAULT 'on_time'",
            'kitchen_late_reason' => 'VARCHAR(255) NULL',
            'kitchen_penalty_amount' => 'INT NOT NULL DEFAULT 0',
            'kitchen_penalty_status' => 'VARCHAR(20) NULL',
        ];
        foreach ($cols as $c => $def) {
            if (! Schema::hasColumn('orders', $c)) {
                DB::statement("ALTER TABLE orders ADD COLUMN $c $def");
            }
        }
        DB::statement('CREATE TABLE IF NOT EXISTS staff_members(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,role VARCHAR(40) NOT NULL,phone VARCHAR(40) NULL,active TINYINT NOT NULL DEFAULT 1,created TIMESTAMP DEFAULT CURRENT_TIMESTAMP)');
        DB::statement('CREATE TABLE IF NOT EXISTS order_activity(id INT AUTO_INCREMENT PRIMARY KEY,order_id INT NOT NULL,actor VARCHAR(100) NOT NULL,action VARCHAR(160) NOT NULL,details TEXT NULL,created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX(order_id))');
        DB::statement('CREATE TABLE IF NOT EXISTS kitchen_pin(id INT PRIMARY KEY,pin VARCHAR(255))');
        DB::statement('CREATE TABLE IF NOT EXISTS delivery_pin(id INT PRIMARY KEY,pin VARCHAR(255))');
        session(['ops_schema_late_v2' => 1]);
    }

    /** Late-delivery rules. Change the numbers here (Rs.) to change the policy. */
    public const LATE_APOLOGY_MAX = 5;   // 1-5 min late  -> apology only
    public const LATE_PENALTY_MAX = 7;   // 6-7 min late  -> penalty
    public const PENALTY_RS = 100;       // penalty for 6-7 min
    public const SEVERE_PENALTY_RS = 300; // 8+ min late (optional tier, set 0 to disable)

    public const KITCHEN_PENALTY_RS = 100;        // kitchen 6-7 min late
    public const KITCHEN_SEVERE_PENALTY_RS = 300; // kitchen 8+ min late (0 = disable)

    /** Same minute limits as delivery, separate amounts. @return array{0:string,1:int} */
    public static function kitchenLateness(int $min): array
    {
        if ($min <= 0) {
            return ['on_time', 0];
        }
        if ($min <= self::LATE_APOLOGY_MAX) {
            return ['apology', 0];
        }
        if ($min <= self::LATE_PENALTY_MAX) {
            return ['penalty', self::KITCHEN_PENALTY_RS];
        }

        return ['severe', self::KITCHEN_SEVERE_PENALTY_RS];
    }

    /** @return array{0:string,1:int} [level, penalty amount] */
    public static function lateness(int $min): array
    {
        if ($min <= 0) {
            return ['on_time', 0];
        }
        if ($min <= self::LATE_APOLOGY_MAX) {
            return ['apology', 0];
        }
        if ($min <= self::LATE_PENALTY_MAX) {
            return ['penalty', self::PENALTY_RS];
        }

        return ['severe', self::SEVERE_PENALTY_RS];
    }

    public static function rows(string $sql, array $bind = []): array
    {
        return array_map(fn ($r) => (array) $r, DB::select($sql, $bind));
    }

    public static function row(string $sql, array $bind = []): ?array
    {
        return self::rows($sql, $bind)[0] ?? null;
    }

    public static function value(string $sql, array $bind = [])
    {
        $r = self::row($sql, $bind);

        return $r ? array_values($r)[0] : null;
    }

    public static function staff(string $role): array
    {
        return self::rows('SELECT * FROM staff_members WHERE active=1 AND role=? ORDER BY name', [$role]);
    }

    public static function event(int $id, string $action, string $details = ''): void
    {
        $actor = 'System';
        if (session('admin')) {
            $actor = 'Admin';
        } elseif (session('kitchen')) {
            $actor = 'Kitchen Team';
        } elseif (session('delivery')) {
            $actor = 'Delivery Team';
        }
        DB::table('order_activity')->insert(['order_id' => $id, 'actor' => $actor, 'action' => $action, 'details' => $details]);
    }
}

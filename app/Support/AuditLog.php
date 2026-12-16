<?php
namespace App\Support;
use Illuminate\Support\Facades\DB;
final class AuditLog {
    public static function record(int $actor,string $action,string $target): void {
        DB::table('audit_logs')->insert(['actor_id'=>$actor,'action'=>$action,'target'=>$target,'created_at'=>now()]);
    }
}

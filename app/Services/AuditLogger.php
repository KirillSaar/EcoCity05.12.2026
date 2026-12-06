<?php
namespace App\Services;
use App\Models\AuditLog;
class AuditLogger {
 public function record(string $action, string $type, ?int $id=null, array $old=[], array $new=[]): void {
  $clean=static function(array $v): array { foreach(['password','token','token_hash','remember_token','secret'] as $k) unset($v[$k]); return $v; };
  AuditLog::create(['user_id'=>auth()->id(),'action'=>$action,'subject_type'=>$type,'subject_id'=>$id,'old_values'=>$clean($old),'new_values'=>$clean($new),'ip_address'=>request()->ip(),'created_at'=>now()]);
 }
}

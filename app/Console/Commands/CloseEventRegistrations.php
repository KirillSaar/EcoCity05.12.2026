<?php
namespace App\Console\Commands;
use Illuminate\Console\Command; use App\Models\Event; use App\Enums\EventStatus; use App\Services\EventStatusService;
class CloseEventRegistrations extends Command {
 protected $signature='events:close-registrations'; protected $description='Закрывает регистрацию мероприятий по окончании установленного срока';
 public function handle(EventStatusService $service): int { $ids=Event::where('status','open')->where('registration_ends_at','<=',now())->orderBy('id')->pluck('id');$count=0;foreach($ids as $id){$event=Event::find($id);if($event&&$event->status==='open'){$service->change($event,EventStatus::Closed,'Автоматическое закрытие системой');$count++;}}$this->info("Обработано мероприятий: {$count}");return self::SUCCESS; }
}

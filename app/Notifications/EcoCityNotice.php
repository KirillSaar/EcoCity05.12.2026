<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable; use Illuminate\Notifications\Notification;
class EcoCityNotice extends Notification { use Queueable; public function __construct(private string $message, private string $url='/', private array $meta=[]) {} public function via(object $notifiable): array { return ['database']; } public function toArray(object $notifiable): array { return ['message'=>$this->message,'url'=>$this->url,'meta'=>$this->meta]; } }

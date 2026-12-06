<?php
namespace App\Mail;
use Illuminate\Bus\Queueable; use Illuminate\Mail\Mailable; use Illuminate\Contracts\Queue\ShouldQueue; use Illuminate\Queue\SerializesModels; use App\Models\Event;
class EventCancelledMail extends Mailable implements ShouldQueue { use Queueable,SerializesModels; public function __construct(public Event $event,public string $reason){} public function build(): self{return $this->subject('Мероприятие EcoCity отменено')->view('emails.event-cancelled');} }

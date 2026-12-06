<?php
namespace App\Mail;
use Illuminate\Bus\Queueable; use Illuminate\Mail\Mailable; use Illuminate\Queue\SerializesModels;
class VolunteerRejectedMail extends Mailable { use Queueable,SerializesModels; public function __construct(public string $reason){} public function build(): self{return $this->subject('Решение по заявке EcoCity')->view('emails.volunteer-rejected');} }

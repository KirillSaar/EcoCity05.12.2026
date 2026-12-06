<?php
namespace App\Mail;
use Illuminate\Bus\Queueable; use Illuminate\Mail\Mailable; use Illuminate\Queue\SerializesModels;
class VolunteerApprovedMail extends Mailable { use Queueable,SerializesModels; public function __construct(public string $temporaryPassword){} public function build(): self{return $this->subject('Заявка EcoCity одобрена')->view('emails.volunteer-approved');} }

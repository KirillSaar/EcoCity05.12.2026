<?php
namespace App\Enums;
enum TeamApplicationStatus:string { case Pending='pending'; case Approved='approved'; case Rejected='rejected'; case Withdrawn='withdrawn'; case Annulled='annulled'; public function label(): string{return match($this){self::Pending=>'На рассмотрении',self::Approved=>'Одобрена',self::Rejected=>'Отклонена',self::Withdrawn=>'Отозвана',self::Annulled=>'Аннулирована'};} }

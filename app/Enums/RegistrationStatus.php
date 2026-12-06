<?php
namespace App\Enums;
enum RegistrationStatus:string { case Confirmed='confirmed'; case Waitlist='waitlist'; case CancelledByTeam='cancelled_team'; case RemovedByAdmin='removed_admin'; case CancelledWithEvent='cancelled_event'; case Expired='expired'; public function label(): string{return match($this){self::Confirmed=>'Подтверждена',self::Waitlist=>'В листе ожидания',self::CancelledByTeam=>'Отменена командой',self::RemovedByAdmin=>'Исключена администратором',self::CancelledWithEvent=>'Отменена в связи с отменой мероприятия',self::Expired=>'Не подтверждена (лист ожидания истёк)'};} }

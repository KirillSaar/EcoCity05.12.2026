<?php
namespace Tests\Unit;
use App\Enums\EventStatus; use PHPUnit\Framework\Attributes\DataProvider; use PHPUnit\Framework\TestCase;
class EventStatusTest extends TestCase {
 public static function invalidTransitions(): array {return [
  'draft to closed'=>[EventStatus::Draft,EventStatus::Closed], 'draft to completed'=>[EventStatus::Draft,EventStatus::Completed],
  'open to completed'=>[EventStatus::Open,EventStatus::Completed], 'closed to draft'=>[EventStatus::Closed,EventStatus::Draft],
  'completed to open'=>[EventStatus::Completed,EventStatus::Open], 'completed to cancelled'=>[EventStatus::Completed,EventStatus::Cancelled],
  'cancelled to open'=>[EventStatus::Cancelled,EventStatus::Open], 'cancelled to draft'=>[EventStatus::Cancelled,EventStatus::Draft],
  'cancelled to closed'=>[EventStatus::Cancelled,EventStatus::Closed], 'cancelled to completed'=>[EventStatus::Cancelled,EventStatus::Completed],
 ];}
 #[DataProvider('invalidTransitions')]
 public function test_invalid_transitions_are_rejected(EventStatus $from,EventStatus $to): void {self::assertFalse($from->allows($to));}
 public function test_documented_transitions_are_allowed(): void {self::assertTrue(EventStatus::Draft->allows(EventStatus::Open));self::assertTrue(EventStatus::Open->allows(EventStatus::Closed));self::assertTrue(EventStatus::Closed->allows(EventStatus::Completed));self::assertTrue(EventStatus::Open->allows(EventStatus::Cancelled));}
 public function test_status_labels_are_russian(): void {self::assertSame('Регистрация открыта',EventStatus::Open->label());}
}

<?php
namespace Tests\Unit;
use App\Services\PhoneNormalizer; use Illuminate\Validation\ValidationException; use PHPUnit\Framework\TestCase;
class PhoneNormalizerTest extends TestCase {
 public function test_normalizes_kazakhstan_numbers(): void { $service=new PhoneNormalizer();self::assertSame('+77011234567',$service->normalize('8 (701) 123-45-67')); }
 public function test_rejects_invalid_numbers(): void { $this->expectException(ValidationException::class);(new PhoneNormalizer())->normalize('12345'); }
}

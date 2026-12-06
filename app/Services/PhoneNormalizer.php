<?php
namespace App\Services;
use Illuminate\Validation\ValidationException;
class PhoneNormalizer { public function normalize(string $phone): string { $digits=preg_replace('/\D+/','',$phone); if (strlen($digits)===11 && $digits[0]==='8') $digits='7'.substr($digits,1); if (strlen($digits)!==11 || $digits[0]!=='7') throw ValidationException::withMessages(['phone'=>'Укажите корректный номер телефона Казахстана.']); return '+'.$digits; } public function format(?string $phone): string { if (!$phone) return ''; $d=preg_replace('/\D+/','',$phone); return strlen($d)===11 ? '+7 ('.substr($d,1,3).') '.substr($d,4,3).'-'.substr($d,7,2).'-'.substr($d,9,2) : $phone; } }

<?php
declare(strict_types=1);

namespace App\Core;

/** Collects one message per field. Values are read as trimmed UTF-8 strings. */
final class Validator
{
    /** @var array<string,string> */
    private array $errors = [];

    /** @param array<string,mixed> $input */
    public function __construct(private readonly array $input)
    {
    }

    public function text(string $key, string $label, int $max, bool $required = true, int $min = 0): string
    {
        $value = $this->input[$key] ?? '';
        $value = is_string($value) && mb_check_encoding($value, 'UTF-8') ? trim($value) : '';
        if ($value === '') {
            if ($required) {
                $this->fail($key, t('Enter :label.', ['label' => $label]));
            }
        } elseif (mb_strlen($value) > $max) {
            $this->fail($key, t('Keep :label under :max characters.', ['label' => $label, 'Label' => self::capital($label), 'max' => $max]));
        } elseif (mb_strlen($value) < $min) {
            $this->fail($key, t(':Label needs at least :min characters.', ['label' => $label, 'Label' => self::capital($label), 'min' => $min]));
        }
        return $value;
    }

    public function number(string $key, string $label, float $min, float $max, bool $required = true): ?float
    {
        $raw = str_replace([' ', ','], ['', '.'], $this->text($key, $label, 20, $required));
        if ($raw === '') {
            return null;
        }
        if (!is_numeric($raw) || (float) $raw < $min || (float) $raw > $max) {
            $this->fail($key, t(':Label must be a number from :min to :max.', ['Label' => self::capital($label), 'min' => $min, 'max' => $max]));
            return null;
        }
        return round((float) $raw, 2);
    }

    public function email(string $key, bool $required = false): string
    {
        $value = $this->text($key, t('an email address'), 190, $required);
        if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->fail($key, t('Enter an email like name@example.com.'));
        }
        return $value;
    }

    /** Algerian mobile or landline, stored as 0XXXXXXXXX. */
    public function phone(string $key): string
    {
        $value = $this->text($key, t('a phone number'), 30);
        if ($value === '') {
            return '';
        }
        $digits = preg_replace('/[\s().-]+/', '', $value);
        $digits = preg_replace('/^(\+|00)213\(?0?\)?/', '0', $digits);
        if (!preg_match('/^0([567]\d{8}|[2-4]\d{7})$/', $digits)) {
            $this->fail($key, t('Enter an Algerian phone number, for example 0550 12 34 56.'));
        }
        return $digits;
    }

    private static function capital(string $text): string
    {
        return mb_strtoupper(mb_substr($text, 0, 1)) . mb_substr($text, 1);
    }

    public function fail(string $key, string $message): void
    {
        $this->errors[$key] ??= $message;
    }

    public function passes(): bool
    {
        return $this->errors === [];
    }

    /** @return array<string,string> */
    public function errors(): array
    {
        return $this->errors;
    }
}

<?php
declare(strict_types=1);

/**
 * Server-Side Input Validation Helper
 */
class Validator
{
    private array $data;
    private array $errors = [];

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public static function make(array $data): self
    {
        return new self($data);
    }

    public function required(string $field, string $label): self
    {
        $val = trim((string) ($this->data[$field] ?? ''));
        if ($val === '') {
            $this->errors[$field] = "{$label} is required.";
        }
        return $this;
    }

    public function minLength(string $field, int $min, string $label): self
    {
        $val = trim((string) ($this->data[$field] ?? ''));
        if ($val !== '' && mb_strlen($val) < $min) {
            $this->errors[$field] = "{$label} must be at least {$min} characters.";
        }
        return $this;
    }

    public function maxLength(string $field, int $max, string $label): self
    {
        $val = trim((string) ($this->data[$field] ?? ''));
        if ($val !== '' && mb_strlen($val) > $max) {
            $this->errors[$field] = "{$label} must not exceed {$max} characters.";
        }
        return $this;
    }

    public function email(string $field, string $label = 'Email address'): self
    {
        $val = trim((string) ($this->data[$field] ?? ''));
        if ($val !== '' && !filter_var($val, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "Please enter a valid {$label}.";
        }
        return $this;
    }

    public function username(string $field, string $label = 'Username'): self
    {
        $val = trim((string) ($this->data[$field] ?? ''));
        if ($val !== '' && !preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', $val)) {
            $this->errors[$field] = "{$label} must be 3–50 characters and contain only letters, numbers, underscores, dots, or hyphens.";
        }
        return $this;
    }

    public function phone(string $field, string $label = 'Phone number'): self
    {
        $val = trim((string) ($this->data[$field] ?? ''));
        if ($val !== '' && !preg_match('/^[0-9+\-\s()]{7,30}$/', $val)) {
            $this->errors[$field] = "Please enter a valid {$label}.";
        }
        return $this;
    }

    public function year(string $field, string $label = 'Graduation year'): self
    {
        $val = trim((string) ($this->data[$field] ?? ''));
        if ($val !== '') {
            $maxYear = (int) date('Y') + 1;
            if (!ctype_digit($val) || (int) $val < 1950 || (int) $val > $maxYear) {
                $this->errors[$field] = "{$label} must be a valid year between 1950 and {$maxYear}.";
            }
        }
        return $this;
    }

    public function positiveAmount(string $field, string $label = 'Amount'): self
    {
        $val = trim((string) ($this->data[$field] ?? ''));
        if ($val !== '' && (!is_numeric($val) || (float) $val <= 0 || (float) $val > 9999999999.99)) {
            $this->errors[$field] = "{$label} must be a positive monetary figure.";
        }
        return $this;
    }

    public function date(string $field, string $label = 'Date'): self
    {
        $val = trim((string) ($this->data[$field] ?? ''));
        if ($val !== '' && strtotime($val) === false) {
            $this->errors[$field] = "Please provide a valid {$label}.";
        }
        return $this;
    }

    public function in(string $field, array $allowed, string $label): self
    {
        $val = (string) ($this->data[$field] ?? '');
        if ($val !== '' && !in_array($val, $allowed, true)) {
            $this->errors[$field] = "Invalid selection for {$label}.";
        }
        return $this;
    }

    public function passwordStrength(string $field, string $label = 'Password'): self
    {
        $val = (string) ($this->data[$field] ?? '');
        if ($val !== '') {
            if (strlen($val) < 8) {
                $this->errors[$field] = "{$label} must be at least 8 characters long.";
            } elseif (!preg_match('/[A-Za-z]/', $val) || !preg_match('/[0-9]/', $val)) {
                $this->errors[$field] = "{$label} must include both letters and numbers.";
            }
        }
        return $this;
    }

    public function matches(string $field, string $otherField, string $message): self
    {
        $v1 = (string) ($this->data[$field] ?? '');
        $v2 = (string) ($this->data[$otherField] ?? '');
        if ($v1 !== $v2) {
            $this->errors[$otherField] = $message;
        }
        return $this;
    }

    public function addError(string $field, string $message): self
    {
        $this->errors[$field] = $message;
        return $this;
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): string
    {
        return (string) (reset($this->errors) ?: 'Validation failed.');
    }
}

<?php


namespace App\Helpers;

/**
 * Clase de validacion de datos del lado del servidor.
 * Todas las validaciones son estaticas y reutilizables.
 * 
 * Reglas generales:
 * - Campos numericos enteros: solo digitos 0-9 (sin comas, sin puntos, sin letras)
 * - Campos numericos monetarios: digitos 0-9, punto (.) como separador de miles, coma (,) como separador decimal
 * - Campos opcionales: se permiten valores vacios/nulos
 */
class Validator
{
    private array $errors = [];
    private array $data = [];

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Validar campo requerido (no vacio).
     */
    public function required(string $field, string $label): self
    {
        $value = $this->data[$field] ?? '';
        if (is_string($value)) {
            $value = trim($value);
        }
        if (empty($value) && $value !== '0') {
            $this->errors[$field] = "El campo '{$label}' es obligatorio.";
        }
        return $this;
    }

    /**
     * Validar campo opcional (puede estar vacio).
     * Si esta vacio, no se aplican mas validaciones.
     */
    public function optional(string $field): bool
    {
        $value = $this->data[$field] ?? '';
        if (is_string($value)) {
            $value = trim($value);
        }
        return empty($value) && $value !== '0';
    }

    /**
     * Validar longitud minima.
     */
    public function minLength(string $field, string $label, int $min): self
    {
        if (isset($this->errors[$field])) return $this;
        $value = trim($this->data[$field] ?? '');
        if (mb_strlen($value) < $min) {
            $this->errors[$field] = "El campo '{$label}' debe tener al menos {$min} caracteres.";
        }
        return $this;
    }

    /**
     * Validar longitud maxima.
     */
    public function maxLength(string $field, string $label, int $max): self
    {
        if (isset($this->errors[$field])) return $this;
        $value = trim($this->data[$field] ?? '');
        if (mb_strlen($value) > $max) {
            $this->errors[$field] = "El campo '{$label}' no debe exceder {$max} caracteres.";
        }
        return $this;
    }

    /**
     * Validar formato de email.
     */
    public function email(string $field, string $label): self
    {
        if (isset($this->errors[$field])) return $this;
        if ($this->optional($field)) return $this;
        $value = trim($this->data[$field] ?? '');
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "El campo '{$label}' no tiene un formato de correo valido.";
        }
        return $this;
    }

    /**
     * Validar que sea solo numeros enteros (0-9).
     * No permite comas, puntos, letras ni caracteres especiales.
     */
    public function integer(string $field, string $label): self
    {
        if (isset($this->errors[$field])) return $this;
        if ($this->optional($field)) return $this;
        $value = trim($this->data[$field] ?? '');
        if (!preg_match('/^\d+$/', $value)) {
            $this->errors[$field] = "El campo '{$label}' debe contener solo numeros enteros (0-9).";
        }
        return $this;
    }

    /**
     * Validar numero monetario.
     * Solo digitos 0-9, punto (.) como separador de miles, coma (,) como separador decimal.
     * No se permiten letras ni otros caracteres.
     */
    public function monetary(string $field, string $label): self
    {
        if (isset($this->errors[$field])) return $this;
        if ($this->optional($field)) return $this;
        $value = trim($this->data[$field] ?? '');
        // Formato: opcionalmente puntos como miles, coma como decimal
        if (!preg_match('/^(\d{1,3}(\.\d{3})*|\d+)(,\d{1,2})?$/', $value)) {
            $this->errors[$field] = "El campo '{$label}' debe ser un valor numerico valido. Use punto (.) como separador de miles y coma (,) como separador decimal.";
        }
        return $this;
    }

    /**
     * Validar RIF venezolano.
     * Formato: J-12345678-9 (tipo + 8 digitos + digito verificador)
     */
    public function rif(string $field, string $label): self
    {
        if (isset($this->errors[$field])) return $this;
        if ($this->optional($field)) return $this;
        $value = trim($this->data[$field] ?? '');
        if (!RifHelper::validar($value)) {
            $this->errors[$field] = "El campo '{$label}' no tiene un formato de RIF valido. Ejemplo: J-12345678-9.";
        }
        return $this;
    }

    /**
     * Validar cedula venezolana.
     * Formato: V-12345678 o E-12345678 (solo numeros despues del tipo)
     */
    public function cedula(string $field, string $label): self
    {
        if (isset($this->errors[$field])) return $this;
        if ($this->optional($field)) return $this;
        $value = trim($this->data[$field] ?? '');
        $limpio = preg_replace('/[^a-zA-Z0-9]/', '', $value);
        if (!preg_match('/^[VEJP]\d{5,8}$/', strtoupper($limpio))) {
            $this->errors[$field] = "El campo '{$label}' no tiene un formato de cedula valido. Ejemplo: V-12345678.";
        }
        return $this;
    }

    /**
     * Validar telefono.
     * Solo numeros, guiones, parentesis, espacios y signo +.
     */
    public function telefono(string $field, string $label): self
    {
        if (isset($this->errors[$field])) return $this;
        if ($this->optional($field)) return $this;
        $value = trim($this->data[$field] ?? '');
        if (!preg_match('/^[\d\-\(\)\s\+]+$/', $value)) {
            $this->errors[$field] = "El campo '{$label}' contiene caracteres no validos. Solo se permiten numeros, guiones, parentesis y espacios.";
        }
        if (strlen(preg_replace('/\D/', '', $value)) < 7) {
            $this->errors[$field] = "El campo '{$label}' debe tener al menos 7 digitos numericos.";
        }
        return $this;
    }

    /**
     * Validar que un valor sea mayor que cero.
     */
    public function greaterThanZero(string $field, string $label): self
    {
        if (isset($this->errors[$field])) return $this;
        $value = $this->data[$field] ?? 0;
        if ((float) $value <= 0) {  
            $this->errors[$field] = "El campo '{$label}' debe ser mayor que cero.";
        }
        return $this;
    }

    /**
     * Validar que dos campos coincidan.
     */
    public function matches(string $field, string $label, string $field2, string $label2): self
    {
        if (isset($this->errors[$field])) return $this;
        $v1 = $this->data[$field] ?? '';
        $v2 = $this->data[$field2] ?? '';
        if ($v1 !== $v2) {
            $this->errors[$field] = "El campo '{$label}' no coincide con '{$label2}'.";
        }
        return $this;
    }

    /**
     * Validar contrasena segura.
     * Minimo 8 caracteres, al menos una mayuscula, una minuscula y un numero.
     */
    public function password(string $field, string $label): self
    {
        if (isset($this->errors[$field])) return $this;
        $value = $this->data[$field] ?? '';
        if (strlen($value) < 8) {
            $this->errors[$field] = "La {$label} debe tener al menos 8 caracteres.";
            return $this;
        }
        if (!preg_match('/[A-Z]/', $value)) {
            $this->errors[$field] = "La {$label} debe contener al menos una letra mayuscula.";
            return $this;
        }
        if (!preg_match('/[a-z]/', $value)) {
            $this->errors[$field] = "La {$label} debe contener al menos una letra minuscula.";
            return $this;
        }
        if (!preg_match('/[0-9]/', $value)) {
            $this->errors[$field] = "La {$label} debe contener al menos un numero.";
            return $this;
        }
        return $this;
    }

    /**
     * Validar formato de fecha (YYYY-MM-DD).
     */
    public function date(string $field, string $label): self
    {
        if (isset($this->errors[$field])) return $this;
        if ($this->optional($field)) return $this;
        $value = trim($this->data[$field] ?? '');
        $d = \DateTime::createFromFormat('Y-m-d', $value);
        if (!$d || $d->format('Y-m-d') !== $value) {
            $this->errors[$field] = "El campo '{$label}' no tiene un formato de fecha valido (AAAA-MM-DD).";
        }
        return $this;
    }

    /**
     * Validar con expresion regular personalizada.
     */
    public function regex(string $field, string $label, string $pattern, string $message): self
    {
        if (isset($this->errors[$field])) return $this;
        if ($this->optional($field)) return $this;
        $value = trim($this->data[$field] ?? '');
        if (!preg_match($pattern, $value)) {
            $this->errors[$field] = $message;
        }
        return $this;
    }

    /**
     * Verificar si hay errores.
     */
    public function fails(): bool
    {
        return !empty($this->errors);
    }

    /**
     * Verificar si pasa todas las validaciones.
     */
    public function passes(): bool
    {
        return empty($this->errors);
    }

    /**
     * Obtener todos los errores.
     */
    public function errors(): array
    {
        return $this->errors;
    }

    /**
     * Obtener el primer error como string.
     */
    public function firstError(): string
    {
        return $this->errors[array_key_first($this->errors)] ?? '';
    }
}

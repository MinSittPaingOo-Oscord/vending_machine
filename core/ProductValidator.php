<?php

class ProductValidator {

    public static function validate(array $data): array {
        $errors = [];

        $name = trim((string) ($data['name'] ?? ''));
        $price = $data['price'] ?? '';
        $quantity = $data['quantityAvailable'] ?? '';

        if ($name === '') {
            $errors['name'] = 'Product name is required.';
        }

        if ($price === '' || $price === null) {
            $errors['price'] = 'Price is required.';
        } elseif (!is_numeric($price) || (float) $price <= 0) {
            $errors['price'] = 'Price must be a positive number greater than 0.';
        }

        if ($quantity === '' || $quantity === null) {
            $errors['quantityAvailable'] = 'Available quantity is required.';
        } elseif (filter_var($quantity, FILTER_VALIDATE_INT) === false || (int) $quantity < 0) {
            $errors['quantityAvailable'] = 'Available quantity must be a non-negative whole number (0 or greater).';
        }

        return $errors;
    }
}
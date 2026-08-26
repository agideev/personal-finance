<?php

class Category extends Model
{
    protected string $table = 'categories';

    // Proteção Mass-Assignment: Impede inserção de campos acidentais/maliciosos
    protected array $fillable = [
        'user_id',
        'name',
        'icon',
        'type'
    ];
}

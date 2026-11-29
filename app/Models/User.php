<?php

class User extends Model
{
    protected string $table = 'users';
    
    // Proteção Mass-Assignment: Impede inserção de campos acidentais/maliciosos
    protected array $fillable = [
        'name',
        'email',
        'password',
        'currency'
    ];
}

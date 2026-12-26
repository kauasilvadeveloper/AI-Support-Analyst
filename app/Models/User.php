<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Avalia o atributo role do usuário autenticado.
     * Compara com o valor fixo 'agent'.
     * Retorna true se for técnico/admin, facilitando Policies e middlewares.
     */
    public function isAgent(): bool
    {
        return $this->role === 'agent';
    }

    /**
     * Define o relacionamento de um cliente com seus chamados.
     * Vincula User.id a Ticket.user_id via Eloquent.
     * Retorna a coleção de tickets abertos por este usuário.
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Define o relacionamento de um técnico com os chamados atribuídos a ele.
     * Vincula User.id a Ticket.assigned_to via Eloquent.
     * Retorna os tickets sob responsabilidade deste técnico.
     */
    public function assignedTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'assigned_to');
    }
}

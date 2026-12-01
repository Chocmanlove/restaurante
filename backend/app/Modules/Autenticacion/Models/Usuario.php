<?php

declare(strict_types=1);

namespace App\Modules\Autenticacion\Models;

use App\Modules\Autenticacion\Notifications\RestablecerContrasena;
use Database\Factories\UsuarioFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Table('usuarios')]
#[Hidden(['contrasena', 'token_recuerdo'])]
#[UseFactory(UsuarioFactory::class)]
final class Usuario extends Authenticatable
{
    use HasFactory, HasUuids, Notifiable, SoftDeletes;

    public const CREATED_AT = 'creado_en';

    public const UPDATED_AT = 'actualizado_en';

    public const DELETED_AT = 'eliminado_en';

    protected $authPasswordName = 'contrasena';

    protected $rememberTokenName = 'token_recuerdo';

    protected $fillable = ['nombre', 'correo', 'celular', 'contrasena', 'rol'];

    /** @return list<string> */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new RestablecerContrasena($token));
    }

    public function getEmailForPasswordReset(): string
    {
        return $this->correo;
    }

    public function routeNotificationForMail(): string
    {
        return $this->correo;
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'contrasena' => 'hashed',
            'rol' => Rol::class,
            'correo_verificado_en' => 'datetime',
        ];
    }
}

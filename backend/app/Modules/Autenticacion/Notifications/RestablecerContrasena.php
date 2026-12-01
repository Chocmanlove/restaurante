<?php

declare(strict_types=1);

namespace App\Modules\Autenticacion\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

final class RestablecerContrasena extends ResetPassword
{
    public function toMail($notifiable): MailMessage
    {
        $enlace = config('app.frontend_url').'/restablecer?'.http_build_query([
            'token' => $this->token,
            'correo' => $notifiable->correo,
        ]);

        return (new MailMessage)
            ->subject('Restablece tu contraseña')
            ->greeting('Hola')
            ->line('Recibimos un pedido para cambiar tu contraseña.')
            ->action('Cambiar contraseña', $enlace)
            ->line('El enlace vence en 60 minutos. Si no lo pediste, ignora este correo.')
            ->salutation('Rincón Criollo');
    }
}

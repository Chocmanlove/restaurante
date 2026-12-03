<?php

declare(strict_types=1);

namespace App\Modules\Autenticacion\Admin;

use App\Core\Crud\RecursoCrud;
use App\Core\Errors\ErrorDominio;
use App\Core\Errors\ErrorGeneral;
use App\Modules\Autenticacion\Mappers\UsuarioMapper;
use App\Modules\Autenticacion\Models\Rol;
use App\Modules\Autenticacion\Models\Usuario;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

final class UsuarioRecurso implements RecursoCrud
{
    public function modelo(): string
    {
        return Usuario::class;
    }

    public function relaciones(): array
    {
        return [];
    }

    public function reglas(?Model $actual): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100'],
            'correo' => ['required', 'email', 'max:150', Rule::unique('usuarios', 'correo')->ignore($actual?->id)],
            'celular' => ['required', 'string', 'max:20'],
            'rol' => ['required', Rule::enum(Rol::class)],
            'contrasena' => [$actual ? 'sometimes' : 'required', 'string', 'min:8', 'max:72'],
        ];
    }

    public function guardar(Model $modelo, array $datos): void
    {
        if ($modelo->exists && $modelo->id === request()->user()->id && $datos['rol'] !== $modelo->rol->value) {
            throw new ErrorDominio(ErrorGeneral::RecursoEnUso, 'No puedes cambiar tu propio rol.');
        }

        $modelo->fill($datos)->save();
    }

    public function mapear(Model $modelo): array
    {
        return UsuarioMapper::aRespuesta($modelo);
    }

    public function desactivar(Model $modelo): void
    {
        if ($modelo->id === request()->user()->id) {
            throw new ErrorDominio(ErrorGeneral::RecursoEnUso, 'No puedes desactivar tu propia cuenta.');
        }

        $modelo->delete();
    }
}

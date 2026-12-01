import { z } from "zod";

const email = z.email("Escribe un correo válido.");
const password = z.string().min(8, "Usa al menos 8 caracteres.").max(72, "Máximo 72 caracteres.");
const match = {
  check: (data: { contrasena: string; contrasena_confirmation: string }) =>
    data.contrasena === data.contrasena_confirmation,
  options: { message: "Las contraseñas no coinciden.", path: ["contrasena_confirmation"] },
};

export const signInSchema = z.object({
  correo: email,
  contrasena: z.string().min(1, "Escribe tu contraseña."),
});

export const signUpSchema = z
  .object({
    nombre: z.string().trim().min(1, "Escribe tu nombre.").max(100),
    correo: email,
    celular: z.string().regex(/^[0-9+ ]{6,20}$/, "Escribe un celular válido."),
    contrasena: password,
    contrasena_confirmation: z.string(),
  })
  .refine(match.check, match.options);

export const recoverSchema = z.object({ correo: email });

export const resetSchema = z
  .object({ contrasena: password, contrasena_confirmation: z.string() })
  .refine(match.check, match.options);

import { z } from "zod";

export const MAX_CV_MB = 5;
const CV_PATTERN = /\.(pdf|docx?)$/i;

const required = (message: string, max: number) => z.string().trim().min(1, message).max(max, `Máximo ${max} caracteres.`);

export const applicationSchema = z.object({
  nombre: required("Escribe tu nombre.", 60),
  apellido: required("Escribe tu apellido.", 60),
  telefono: z.string().regex(/^[0-9+ ]{6,20}$/, "Escribe un número válido."),
  mensaje: required("Cuéntanos algo sobre ti.", 1000),
  cv: z
    .custom<FileList>()
    .refine((files) => files?.length === 1, "Adjunta tu CV.")
    .refine((files) => !files?.[0] || CV_PATTERN.test(files[0].name), "Usa un archivo PDF o Word.")
    .refine((files) => !files?.[0] || files[0].size <= MAX_CV_MB * 1024 * 1024, `El archivo supera los ${MAX_CV_MB} MB.`),
});

export type Application = z.infer<typeof applicationSchema>;

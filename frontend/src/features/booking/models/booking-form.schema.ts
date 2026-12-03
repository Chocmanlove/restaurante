import { z } from "zod";
import { siteConfig } from "@/core/config/site.config";

const count = (min: number) => z.number("Ingrese un número.").int().min(min, `Mínimo ${min}.`).max(10, "Máximo 10.");

export const bookingSchema = z
  .object({
    adultos: count(1),
    ninos: count(0),
    bebes: count(0),
    fecha: z.string().min(1, "Seleccione una fecha."),
    hora: z.string().min(1, "Seleccione una hora."),
    zona_preferida: z.string(),
    ocasion: z.string(),
    movilidad_reducida: z.boolean(),
    alergias: z.string().max(255),
    comentarios: z.string().max(500),
    acepta_politicas: z.boolean().refine((value) => value, "Debe aceptar las políticas para continuar."),
    metodo: z.enum(["tarjeta", "yape"]),
    digitos: z.string().regex(/^\d{4}$/, "Ingrese 4 dígitos."),
  })
  .refine((data) => data.adultos + data.ninos <= siteConfig.maxGuests, {
    message: `Las reservas en línea admiten hasta ${siteConfig.maxGuests} personas.`,
    path: ["adultos"],
  });

export type BookingForm = z.infer<typeof bookingSchema>;

export interface ShiftAvailability {
  uuid: string;
  nombre: string;
  horas: string[];
  zona_disponible: boolean;
}

import { z } from "zod";
import { siteConfig } from "@/core/config/site.config";

const count = (min: number) => z.number("Escribe un número.").int().min(min, `Mínimo ${min}.`).max(10, "Máximo 10.");

export const bookingSchema = z
  .object({
    adultos: count(1),
    ninos: count(0),
    bebes: count(0),
    fecha: z.string().min(1, "Elige una fecha."),
    hora: z.string().min(1, "Elige una hora."),
    zona_preferida: z.string(),
    ocasion: z.string(),
    movilidad_reducida: z.boolean(),
    alergias: z.string().max(255),
    comentarios: z.string().max(500),
  })
  .refine((data) => data.adultos + data.ninos <= siteConfig.maxGuests, {
    message: `En la web se reserva hasta ${siteConfig.maxGuests} personas.`,
    path: ["adultos"],
  });

export type BookingForm = z.infer<typeof bookingSchema>;

export interface ShiftAvailability {
  uuid: string;
  nombre: string;
  horas: string[];
  zona_disponible: boolean;
}

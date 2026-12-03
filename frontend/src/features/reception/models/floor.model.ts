import type { BookingStatus } from "@/shared/models/booking.model";

export interface FloorTable {
  uuid: string;
  numero: string;
  sillas: number;
  zona: { uuid: string; nombre: string };
  estado: BookingStatus | "libre" | "averiada";
  codigo_reserva: string | null;
}

export interface Shift {
  uuid: string;
  nombre: string;
}

export type BookingStatus = "confirmada" | "llego" | "completada" | "cancelada" | "no_llego";

export interface Booking {
  uuid: string;
  codigo: string;
  estado: BookingStatus;
  fecha: string;
  hora: string;
  turno: string;
  nombre_contacto: string;
  celular_contacto: string | null;
  adultos: number;
  ninos: number;
  bebes: number;
  ocasion: string | null;
  movilidad_reducida: boolean;
  alergias: string | null;
  comentarios: string | null;
  mesas: string[];
  zonas: string[];
  zona_respetada?: boolean;
}

export interface Zone {
  uuid: string;
  nombre: string;
}

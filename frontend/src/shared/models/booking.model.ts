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
  fuera_de_horario: boolean;
  platos: OrderLine[];
  total: number | null;
  adelanto: number | null;
  estado_pago: "pagado" | "devuelto" | "retenido" | null;
  devolucion_hasta: string | null;
}

export interface OrderLine {
  nombre: string;
  cantidad: number;
  precio_unitario: number;
}

export interface Zone {
  uuid: string;
  nombre: string;
}

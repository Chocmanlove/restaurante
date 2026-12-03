export interface AuditRecord {
  uuid: string;
  fecha: string;
  usuario: string | null;
  correo: string | null;
  rol: string | null;
  accion: string;
  referencia: string | null;
  exitosa: boolean;
  detalle: Record<string, unknown> | null;
  ip: string | null;
}

export interface AuditPage {
  registros: AuditRecord[];
  pagina: number;
  paginas: number;
  total: number;
}

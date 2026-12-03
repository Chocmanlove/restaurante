export interface Count {
  etiqueta: string;
  valor: number;
}

export interface DishSales {
  nombre: string;
  cantidad: number;
  importe: number;
}

export interface ReportRow {
  estado: string;
  turno: string;
  reservas: number;
  personas: number;
}

export interface Indicators {
  totales: {
    reservas: number;
    personas: number;
    personas_por_reserva: number;
    adelantos_cobrados: number;
    adelantos_devueltos: number;
    consumo_anticipado: number;
    porcentaje_cancelacion: number;
    porcentaje_ausencia: number;
  };
  por_dia: Count[];
  por_estado: Count[];
  por_turno: Count[];
  por_hora: Count[];
  por_zona: Count[];
  por_origen: Count[];
  por_medio_pago: Count[];
  platos: DishSales[];
}

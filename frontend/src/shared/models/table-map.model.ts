export interface MapTable {
  uuid: string;
  numero: string;
  sillas: number;
  zona: string;
  posicion_x: number | null;
  posicion_y: number | null;
  estado: "libre" | "ocupada" | "averiada";
}

export interface TableOption {
  clave: string;
  mesas: string[];
  sillas: number;
}

export interface FloorMap {
  mesas: MapTable[];
  opciones: TableOption[];
}

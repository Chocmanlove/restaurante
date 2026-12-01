export interface Dish {
  uuid: string;
  nombre: string;
  descripcion: string;
  precio: number | null;
}

export interface MenuCategory {
  uuid: string;
  nombre: string;
  platos: Dish[];
}

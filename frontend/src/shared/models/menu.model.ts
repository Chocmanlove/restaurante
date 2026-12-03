export interface Dish {
  uuid: string;
  nombre: string;
  descripcion: string;
  precio: number | null;
  imagen: string | null;
  imagen_credito: string | null;
}

export interface MenuCategory {
  uuid: string;
  nombre: string;
  platos: Dish[];
}

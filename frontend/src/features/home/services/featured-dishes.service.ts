import type { FeaturedDish } from "../models/featured-dish.model";

// Platos de ejemplo hasta que exista GET /v1/carta.
const sampleDishes: FeaturedDish[] = [
  {
    id: "lomo-saltado",
    name: "Lomo saltado",
    description: "Carne al wok con cebolla, tomate, papas fritas y arroz.",
    price: null,
  },
  {
    id: "aji-de-gallina",
    name: "Ají de gallina",
    description: "Gallina deshilachada en crema de ají amarillo.",
    price: null,
  },
  {
    id: "arroz-con-pollo",
    name: "Arroz con pollo",
    description: "Arroz verde con culantro, pollo y salsa criolla.",
    price: null,
  },
];

export function getFeaturedDishes(): FeaturedDish[] {
  return sampleDishes;
}

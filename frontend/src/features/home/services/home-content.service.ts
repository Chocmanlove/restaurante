import type { Dish } from "@/shared/models/menu.model";
import type { MenuCategory } from "@/shared/models/menu.model";

const FEATURED = 3;

export function getFeaturedDishes(categories: MenuCategory[] | null): Dish[] {
  const mains = categories?.find((category) => category.nombre === "Platos de fondo") ?? categories?.[0];

  return mains?.platos.slice(0, FEATURED) ?? [];
}

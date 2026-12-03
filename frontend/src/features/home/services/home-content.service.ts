import { connection } from "next/server";
import { getMenu } from "@/features/menu/services/menu.service";
import type { Dish } from "@/shared/models/menu.model";
import type { SiteImage } from "@/shared/models/site-image.model";

const FEATURED = 3;

/** Los favoritos son los primeros platos de fondo de la carta. */
export async function getFeaturedDishes(): Promise<Dish[]> {
  const categories = (await getMenu()) ?? [];
  const mains = categories.find((category) => category.nombre === "Platos de fondo") ?? categories[0];

  return mains?.platos.slice(0, FEATURED) ?? [];
}

export async function getSiteImages(): Promise<SiteImage[]> {
  await connection();
  const apiUrl = process.env.API_URL ?? "http://127.0.0.1:8000";

  try {
    const response = await fetch(`${apiUrl}/v1/imagenes-sitio`, { headers: { Accept: "application/json" } });

    if (!response.ok) return [];

    return ((await response.json()) as { datos: SiteImage[] }).datos;
  } catch {
    return [];
  }
}

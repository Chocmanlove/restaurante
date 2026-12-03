import { connection } from "next/server";
import type { MenuCategory } from "@/shared/models/menu.model";

/** Se ejecuta en el servidor en cada visita; devuelve nulo si la API no responde. */
export async function getMenu(): Promise<MenuCategory[] | null> {
  await connection();
  const apiUrl = process.env.API_URL ?? "http://127.0.0.1:8000";

  try {
    const response = await fetch(`${apiUrl}/v1/carta`, { headers: { Accept: "application/json" } });

    if (!response.ok) return null;

    return ((await response.json()) as { datos: MenuCategory[] }).datos;
  } catch {
    return null;
  }
}

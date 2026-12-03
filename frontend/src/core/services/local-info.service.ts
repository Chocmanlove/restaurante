import { connection } from "next/server";
import type { LocalInfo } from "@/shared/models/local-info.model";

const empty: LocalInfo = { direccion: null, telefono: null, ubicacion_mapa: null };

/** Se lee en cada visita para que los cambios del panel se vean al recargar. */
export async function getLocalInfo(): Promise<LocalInfo> {
  await connection();
  const apiUrl = process.env.API_URL ?? "http://127.0.0.1:8000";

  try {
    const response = await fetch(`${apiUrl}/v1/datos-local`, { headers: { Accept: "application/json" } });

    return response.ok ? ((await response.json()) as { datos: LocalInfo }).datos : empty;
  } catch {
    return empty;
  }
}

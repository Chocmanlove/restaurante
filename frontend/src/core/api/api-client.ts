import { clearSession } from "@/core/services/session.service";
import { ApiError } from "./api-error";

interface RequestOptions {
  method?: "GET" | "POST" | "PUT" | "PATCH" | "DELETE";
  body?: unknown;
}

interface ApiBody<T> {
  estado: "exito" | "error";
  datos: T;
  mensaje: string | null;
  codigo?: string;
  errores?: Record<string, string[]>;
}

function readCookie(name: string): string {
  const match = document.cookie.split("; ").find((cookie) => cookie.startsWith(`${name}=`));

  return match ? decodeURIComponent(match.slice(name.length + 1)) : "";
}

async function csrfHeaders(): Promise<Record<string, string>> {
  await fetch("/sanctum/csrf-cookie", { credentials: "same-origin" });

  return { "X-XSRF-TOKEN": readCookie("XSRF-TOKEN") };
}

export async function apiRequest<T>(path: string, options: RequestOptions = {}): Promise<T> {
  const { method = "GET", body } = options;
  const isForm = body instanceof FormData;
  const response = await fetch(`/v1${path}`, {
    method,
    credentials: "same-origin",
    headers: {
      Accept: "application/json",
      ...(body === undefined || isForm ? {} : { "Content-Type": "application/json" }),
      ...(method === "GET" ? {} : await csrfHeaders()),
    },
    body: isForm ? body : body === undefined ? undefined : JSON.stringify(body),
  });
  const payload = (await response.json()) as ApiBody<T>;

  if (response.ok) {
    return payload.datos;
  }

  if (response.status === 401 && payload.codigo === "NO_AUTENTICADO") {
    clearSession();
  }

  throw new ApiError(
    payload.codigo ?? "ERROR_SERVIDOR",
    payload.mensaje ?? "Ocurrió un error inesperado.",
    response.status,
    payload.errores,
  );
}

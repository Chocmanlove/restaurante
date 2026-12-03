"use client";

import { useApi } from "@/shared/hooks/use-api";
import type { LocalInfo } from "@/shared/models/local-info.model";

export function FooterContact() {
  const { data, error } = useApi<LocalInfo>("/datos-local");

  if (error) return <p role="alert">No se pudo cargar el contacto del local.</p>;
  if (!data) return null;

  return (
    <>
      {data.direccion ? <p>{data.direccion}</p> : null}
      {data.telefono ? <p>{data.telefono}</p> : null}
    </>
  );
}

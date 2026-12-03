"use client";

import { useApi } from "@/shared/hooks/use-api";
import type { LocalInfo } from "@/shared/models/local-info.model";

export function LocalContact() {
  const { data, error } = useApi<LocalInfo>("/datos-local");
  if (error) return <p role="alert">No se pudo cargar la información del local.</p>;
  if (!data) return null;

  const { direccion, telefono } = data;
  const contact = [direccion, telefono].filter(Boolean).join(" · ");

  return contact ? <address className="not-italic">{contact}</address> : null;
}

export function LocalMap() {
  const { data, error, loading } = useApi<LocalInfo>("/datos-local");

  if (error) {
    return <p role="alert" className="flex size-full min-h-60 items-center justify-center">No se pudo cargar la ubicación.</p>;
  }
  if (loading || !data) {
    return <p role="status" className="flex size-full min-h-60 items-center justify-center">Cargando ubicación…</p>;
  }

  if (!data.ubicacion_mapa) {
    return <p className="flex size-full min-h-60 items-center justify-center">Ubicación por confirmar</p>;
  }

  return (
    <iframe
      title="Mapa de ubicación del restaurante"
      src={`https://www.google.com/maps?q=${encodeURIComponent(data.ubicacion_mapa)}&output=embed`}
      loading="lazy"
      referrerPolicy="no-referrer-when-downgrade"
      className="size-full min-h-72 border-0"
    />
  );
}

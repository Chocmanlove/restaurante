"use client";

import { useState } from "react";
import { Button } from "@/components/ui/button";
import { apiRequest } from "@/core/api/api-client";
import { errorMessage } from "@/core/api/api-error";
import { Notice } from "@/shared/components/notice";
import { useApi } from "@/shared/hooks/use-api";

interface ReceivedApplication {
  uuid: string;
  nombre: string;
  apellido: string;
  telefono: string;
  mensaje: string;
  recibida_en: string;
}

const dateFormat = new Intl.DateTimeFormat("es-PE", { dateStyle: "medium", timeZone: "America/Lima" });

export function ApplicationList() {
  const applications = useApi<ReceivedApplication[]>("/admin/postulaciones");
  const [error, setError] = useState<string | null>(null);

  async function remove(item: ReceivedApplication): Promise<void> {
    if (!window.confirm(`¿Eliminar la postulación de ${item.nombre} ${item.apellido} y su CV?`)) return;

    setError(null);
    try {
      await apiRequest(`/admin/postulaciones/${item.uuid}`, { method: "DELETE" });
      applications.reload();
    } catch (cause) {
      setError(errorMessage(cause));
    }
  }

  return (
    <section className="flex flex-col gap-4">
      <h2 className="text-3xl">Postulaciones</h2>
      {error ?? applications.error ? <Notice tone="error">{error ?? applications.error}</Notice> : null}
      {applications.loading ? <p role="status">Cargando…</p> : null}
      {applications.data?.length === 0 ? <p>Todavía no hay postulaciones.</p> : null}
      <ul className="flex flex-col gap-3">
        {applications.data?.map((item) => (
          <li key={item.uuid} className="flex flex-col gap-3 rounded-3xl bg-white p-6 shadow-suave">
            <p>
              <strong>{item.nombre} {item.apellido}</strong> · {item.telefono} · {dateFormat.format(new Date(item.recibida_en))}
            </p>
            <p className="whitespace-pre-line">{item.mensaje}</p>
            <div className="flex flex-wrap gap-3">
              <a href={`/v1/admin/postulaciones/${item.uuid}/cv`} download className="inline-flex min-h-11 items-center rounded-full bg-aji px-5 text-base font-bold text-crema">
                Descargar CV
              </a>
              <Button type="button" variant="outline" onClick={() => remove(item)}>Eliminar</Button>
            </div>
          </li>
        ))}
      </ul>
    </section>
  );
}

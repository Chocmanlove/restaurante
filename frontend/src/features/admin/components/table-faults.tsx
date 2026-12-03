"use client";

import { useState } from "react";
import { apiRequest } from "@/core/api/api-client";
import { errorMessage } from "@/core/api/api-error";
import { Notice } from "@/shared/components/notice";
import { useApi } from "@/shared/hooks/use-api";
import { TableFaultCard, type TableState } from "./table-fault-card";

export function TableFaults() {
  const tables = useApi<TableState[]>("/operacion/mesas");
  const [error, setError] = useState<string | null>(null);
  const [moved, setMoved] = useState<string | null>(null);

  async function change(table: TableState, motivo: string | null): Promise<void> {
    setError(null);
    setMoved(null);
    try {
      const { reubicadas } = await apiRequest<{ reubicadas: { codigo: string; mesas: string[] }[] }>(`/operacion/mesas/${table.uuid}/averia`, { method: "PATCH", body: { motivo } });
      if (reubicadas.length > 0) {
        setMoved(`Reservas reubicadas: ${reubicadas.map((booking) => `${booking.codigo} a ${booking.mesas.join(" + ")}`).join(", ")}.`);
      }
      tables.reload();
    } catch (cause) {
      setError(errorMessage(cause));
    }
  }

  return (
    <section className="flex flex-col gap-4">
      <p>Una mesa inoperativa no se asigna a reservas nuevas hasta que la marques como reparada.</p>
      {error ?? tables.error ? <Notice tone="error">{error ?? tables.error}</Notice> : null}
      {moved ? <Notice tone="success">{moved}</Notice> : null}
      {tables.loading ? <p role="status">Cargando…</p> : null}
      <ul className="grid grid-cols-[repeat(auto-fill,minmax(16rem,1fr))] items-start gap-4">
        {tables.data?.map((table) => <TableFaultCard key={table.uuid} table={table} onChange={change} />)}
      </ul>
    </section>
  );
}

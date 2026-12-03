"use client";

import { useState } from "react";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Field } from "@/shared/components/field";
import { Notice } from "@/shared/components/notice";
import { useApi } from "@/shared/hooks/use-api";
import type { AuditPage } from "../models/audit.model";
import { AuditTable } from "./audit-table";

export function AuditLog() {
  const [filters, setFilters] = useState({ buscar: "", desde: "", hasta: "" });
  const [page, setPage] = useState(1);
  const query = new URLSearchParams({ ...filters, page: String(page) });
  const log = useApi<AuditPage>(`/admin/auditorias?${query}`);

  function filter(name: keyof typeof filters, value: string): void {
    setFilters((current) => ({ ...current, [name]: value }));
    setPage(1);
  }

  return (
    <section className="flex flex-col gap-4">
      <div className="flex flex-wrap items-end gap-3">
        <Field label="Buscar usuario, acción o registro">{(a11y) => <Input {...a11y} type="search" value={filters.buscar} onChange={(e) => filter("buscar", e.target.value)} />}</Field>
        <Field label="Desde">{(a11y) => <Input {...a11y} type="date" value={filters.desde} onChange={(e) => filter("desde", e.target.value)} />}</Field>
        <Field label="Hasta">{(a11y) => <Input {...a11y} type="date" value={filters.hasta} onChange={(e) => filter("hasta", e.target.value)} />}</Field>
        <Button type="button" variant="outline" onClick={log.reload}>Actualizar</Button>
      </div>
      {log.error ? <Notice tone="error">{log.error}</Notice> : null}
      {log.loading ? <p role="status">Cargando…</p> : null}
      {log.data?.total === 0 ? <p>No hay actividad registrada con esos filtros.</p> : null}
      {log.data && log.data.total > 0 ? (
        <>
          <AuditTable records={log.data.registros} />
          <div className="flex flex-wrap items-center gap-3">
            <Button type="button" variant="outline" disabled={page <= 1} onClick={() => setPage(page - 1)}>Anterior</Button>
            <span>Página {log.data.pagina} de {log.data.paginas} · {log.data.total} registros</span>
            <Button type="button" variant="outline" disabled={page >= log.data.paginas} onClick={() => setPage(page + 1)}>Siguiente</Button>
          </div>
        </>
      ) : null}
    </section>
  );
}

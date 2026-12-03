"use client";

import { useState } from "react";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { apiRequest } from "@/core/api/api-client";
import { errorMessage } from "@/core/api/api-error";
import { Notice } from "@/shared/components/notice";
import { useApi } from "@/shared/hooks/use-api";
import type { Resource, Row } from "../models/resource.model";
import { ResourceForm } from "./resource-form";
import { ResourceTable } from "./resource-table";

const searchable = (text: string) => text.normalize("NFD").replace(/\p{Diacritic}/gu, "").toLowerCase();

export function ResourceManager({ resource }: { resource: Resource }) {
  const rows = useApi<Row[]>(`/admin/${resource.path}`);
  const [editing, setEditing] = useState<Row | "new" | null>(null);
  const [search, setSearch] = useState("");
  const [error, setError] = useState<string | null>(null);

  const matches = rows.data?.filter((row) =>
    searchable(resource.columns.map((column) => column.value(row)).join(" ")).includes(searchable(search)),
  );

  async function deactivate(row: Row): Promise<void> {
    if (!window.confirm(`¿Desactivar "${resource.columns[0].value(row)}"?`)) return;

    setError(null);
    try {
      await apiRequest(`/admin/${resource.path}/${row.uuid}`, { method: "DELETE" });
      rows.reload();
    } catch (cause) {
      setError(errorMessage(cause));
    }
  }

  function saved(): void {
    setEditing(null);
    rows.reload();
  }

  return (
    <section className="flex flex-col gap-4">
      <div className="flex flex-wrap items-center justify-between gap-3">
        <Input type="search" aria-label={`Buscar en ${resource.title}`} placeholder="Buscar…" className="max-w-xs bg-white" value={search} onChange={(e) => setSearch(e.target.value)} />
        <Button type="button" onClick={() => setEditing("new")}>Crear</Button>
      </div>
      {editing ? (
        <ResourceForm
          key={editing === "new" ? "new" : editing.uuid}
          resource={resource}
          row={editing === "new" ? null : editing}
          onDone={saved}
          onClose={() => setEditing(null)}
        />
      ) : null}
      {error ?? rows.error ? <Notice tone="error">{error ?? rows.error}</Notice> : null}
      {rows.loading ? <p role="status">Cargando…</p> : null}
      {matches?.length === 0 ? <p>No hay registros.</p> : null}
      {matches && matches.length > 0 ? (
        <ResourceTable resource={resource} rows={matches} onEdit={setEditing} onDeactivate={deactivate} onChange={rows.reload} />
      ) : null}
    </section>
  );
}

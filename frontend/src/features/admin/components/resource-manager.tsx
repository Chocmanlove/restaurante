"use client";

import { useState } from "react";
import { Button } from "@/components/ui/button";
import { apiRequest } from "@/core/api/api-client";
import { errorMessage } from "@/core/api/api-error";
import { Notice } from "@/shared/components/notice";
import { useApi } from "@/shared/hooks/use-api";
import type { Resource, Row } from "../models/resource.model";
import { ResourceForm } from "./resource-form";

export function ResourceManager({ resource }: { resource: Resource }) {
  const rows = useApi<Row[]>(`/admin/${resource.path}`);
  const [editing, setEditing] = useState<Row | "new" | null>(null);
  const [error, setError] = useState<string | null>(null);

  const isActive = (row: Row) => !resource.activeKey || Boolean(row[resource.activeKey]);

  async function deactivate(row: Row): Promise<void> {
    if (!window.confirm(`¿Desactivar "${resource.describe(row)}"?`)) return;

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
        <h2 className="text-3xl">{resource.title}</h2>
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
      <ul className="flex flex-col gap-2">
        {rows.data?.map((row) => (
          <li key={row.uuid} className="flex flex-wrap items-center justify-between gap-3 rounded-3xl bg-white shadow-suave px-5 py-3">
            <span>{resource.describe(row)}{isActive(row) ? "" : " (inactivo)"}</span>
            <span className="flex gap-2">
              <Button type="button" variant="outline" onClick={() => setEditing(row)}>Editar</Button>
              {isActive(row) ? <Button type="button" variant="outline" onClick={() => deactivate(row)}>Desactivar</Button> : null}
            </span>
          </li>
        ))}
      </ul>
    </section>
  );
}

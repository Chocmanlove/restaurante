"use client";

import type { UseFormRegisterReturn } from "react-hook-form";
import { TableMap, tableShape } from "@/shared/components/table-map";
import { useApi } from "@/shared/hooks/use-api";
import type { MapTable } from "@/shared/models/table-map.model";

interface AdminTable {
  uuid: string;
  numero: string;
  sillas: number;
  activa: boolean;
  zona: { nombre: string };
  posicion_x: number | null;
  posicion_y: number | null;
}

export function TableMapField({ label, registration }: { label: string; registration: UseFormRegisterReturn }) {
  const rows = useApi<AdminTable[]>("/admin/mesas");
  const tables: MapTable[] = (rows.data ?? []).filter((row) => row.activa).map((row) => ({ ...row, zona: row.zona.nombre, estado: "libre" }));

  return (
    <fieldset className="col-span-full flex flex-col gap-2">
      <legend className="font-bold">{label}</legend>
      {rows.loading ? <p role="status">Cargando el plano…</p> : (
        // La clave vuelve a marcar las mesas guardadas cuando llegan.
        <TableMap
          key={tables.length}
          tables={tables}
          renderTable={(table) => (
            <label className={`${tableShape(table.sillas)} cursor-pointer border-huacatay bg-white has-checked:border-cafe has-checked:bg-amarillo has-checked:font-bold has-focus-visible:outline-2`}>
              <input type="checkbox" value={table.uuid} className="sr-only" {...registration} />
              <strong>{table.numero}</strong>
              <span>{table.sillas} sillas</span>
            </label>
          )}
        />
      )}
    </fieldset>
  );
}

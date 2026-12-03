import { Button } from "@/components/ui/button";
import type { Resource, Row } from "../models/resource.model";
import { ImageUpload } from "./image-upload";

interface ResourceTableProps {
  resource: Resource;
  rows: Row[];
  onEdit: (row: Row) => void;
  onDeactivate: (row: Row) => void;
  onChange: () => void;
}

export function ResourceTable({ resource, rows, onEdit, onDeactivate, onChange }: ResourceTableProps) {
  const isActive = (row: Row) => !resource.activeKey || Boolean(row[resource.activeKey]);
  const headers = [
    ...(resource.hasImage ? ["Foto"] : []),
    ...resource.columns.map((column) => column.label),
    ...(resource.activeKey ? ["Estado"] : []),
    "Acciones",
  ];

  return (
    <div className="overflow-x-auto rounded-2xl bg-white shadow-suave">
      <table className="w-full text-left text-base">
        <thead className="border-b bg-arena">
          <tr>{headers.map((header) => <th key={header} scope="col" className="px-4 py-3">{header}</th>)}</tr>
        </thead>
        <tbody>
          {rows.map((row) => (
            <tr key={row.uuid} className="border-b last:border-0">
              {resource.hasImage ? (
                <td className="px-4 py-2">
                  <ImageUpload path={`/admin/${resource.path}/${row.uuid}/imagen`} image={row.imagen as string | null} name={String(row.nombre)} onDone={onChange} />
                </td>
              ) : null}
              {resource.columns.map((column) => <td key={column.label} className="px-4 py-2">{column.value(row)}</td>)}
              {resource.activeKey ? (
                <td className="px-4 py-2">
                  <span className={`rounded-full px-3 py-1 text-sm font-bold ${isActive(row) ? "bg-huacatay text-crema" : "bg-arena"}`}>
                    {isActive(row) ? "Activo" : "Inactivo"}
                  </span>
                </td>
              ) : null}
              <td className="px-4 py-2">
                <span className="flex gap-2">
                  <Button type="button" variant="outline" onClick={() => onEdit(row)}>Editar</Button>
                  {isActive(row) ? <Button type="button" variant="outline" onClick={() => onDeactivate(row)}>Desactivar</Button> : null}
                </span>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}

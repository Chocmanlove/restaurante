import type { MapTable } from "@/shared/models/table-map.model";

interface TableMapProps {
  tables: MapTable[];
  renderTable: (table: MapTable) => React.ReactNode;
}

/** Plano por zonas: cada mesa va en la columna y fila guardadas en la base de datos. */
export function TableMap({ tables, renderTable }: TableMapProps) {
  const zones = [...new Set(tables.map((table) => table.zona))];

  return (
    <div className="flex flex-col gap-3">
      {zones.map((zone) => {
        const inZone = tables.filter((table) => table.zona === zone);
        const firstColumn = Math.min(...inZone.map((table) => table.posicion_x ?? 0));
        const firstRow = Math.min(...inZone.map((table) => table.posicion_y ?? 0));

        return (
          <div key={zone} className="overflow-x-auto rounded-3xl border-2 border-dashed border-input bg-crema p-4">
            <p className="mb-3 text-sm font-bold tracking-widest uppercase">{zone}</p>
            <ul className="grid auto-cols-[5.5rem] auto-rows-[5.5rem] gap-4">
              {inZone.map((table) => (
                <li key={table.uuid} style={{ gridColumnStart: (table.posicion_x ?? 0) - firstColumn + 1, gridRowStart: (table.posicion_y ?? 0) - firstRow + 1 }}>
                  {renderTable(table)}
                </li>
              ))}
            </ul>
          </div>
        );
      })}
    </div>
  );
}

export const tableShape = (seats: number) => `flex size-full flex-col items-center justify-center border-2 text-sm leading-tight ${seats <= 2 ? "rounded-full" : "rounded-2xl"}`;

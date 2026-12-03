import type { FloorTable } from "../models/floor.model";

const looks: Record<string, { label: string; className: string }> = {
  libre: { label: "Libre", className: "border-huacatay bg-white" },
  confirmada: { label: "Reservada", className: "border-aji bg-aji text-crema" },
  llego: { label: "Ocupada", className: "border-amarillo bg-amarillo text-cafe" },
  averiada: { label: "Inoperativa", className: "border-dashed border-cafe bg-cafe text-crema" },
  completada: { label: "Atendida", className: "border-border bg-arena" },
};

export function FloorPlan({ tables }: { tables: FloorTable[] }) {
  const zones = [...new Set(tables.map((table) => table.zona.nombre))];

  return (
    <>
      {zones.map((zone) => (
        <div key={zone} className="flex flex-col gap-3">
          <h3 className="font-sans text-lg">{zone}</h3>
          <ul className="grid grid-cols-[repeat(auto-fill,minmax(6.5rem,1fr))] gap-3">
            {tables.filter((table) => table.zona.nombre === zone).map((table) => (
              <li key={table.uuid} className={`rounded-3xl border-2 px-2 py-4 text-center text-base ${looks[table.estado].className}`}>
                <strong>{table.numero}</strong>
                <br />
                {table.sillas} sillas
                <br />
                {looks[table.estado].label}
                {table.codigo_reserva ? <><br /><small>{table.codigo_reserva}</small></> : null}
              </li>
            ))}
          </ul>
        </div>
      ))}
    </>
  );
}

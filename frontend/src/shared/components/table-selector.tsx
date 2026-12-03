import { TableMap, tableShape } from "@/shared/components/table-map";
import type { FloorMap, MapTable } from "@/shared/models/table-map.model";

interface TableSelectorProps {
  map: FloorMap;
  selected: string;
  onSelect: (key: string) => void;
}

const stateLabel = { libre: "Libre", ocupada: "Ocupada", averiada: "Fuera de servicio" };

/** `selected` vacío significa que el restaurante elige la mesa. */
export function TableSelector({ map, selected, onSelect }: TableSelectorProps) {
  const current = map.opciones.find((option) => option.clave === selected);
  const optionsFor = (table: MapTable) => map.opciones.filter((option) => option.mesas.includes(table.uuid));
  const related = current ? map.opciones.filter((option) => option.mesas.some((uuid) => current.mesas.includes(uuid))) : [];

  return (
    <div className="flex flex-col gap-3">
      <TableMap
        tables={map.mesas}
        renderTable={(table) => {
          const options = optionsFor(table);
          const chosen = current?.mesas.includes(table.uuid) ?? false;
          const look = chosen
            ? "border-cafe bg-amarillo font-bold"
            : options.length > 0 ? "border-huacatay bg-white hover:bg-arena" : "cursor-not-allowed border-input bg-arena opacity-60";

          return (
            <button
              type="button"
              disabled={options.length === 0}
              aria-pressed={chosen}
              onClick={() => onSelect(chosen ? "" : options[0].clave)}
              className={`${tableShape(table.sillas)} ${look}`}
            >
              <strong>{table.numero}</strong>
              <span>{table.sillas} sillas</span>
              {table.estado !== "libre" ? <span className="text-xs">{stateLabel[table.estado]}</span> : null}
            </button>
          );
        }}
      />
      {related.length > 1 ? (
        <div className="flex flex-wrap gap-2">
          {related.map((option) => (
            <button key={option.clave} type="button" aria-pressed={option.clave === selected} onClick={() => onSelect(option.clave)} className="min-h-11 rounded-full border border-input bg-white px-4 aria-pressed:border-2 aria-pressed:border-cafe aria-pressed:bg-amarillo">
              {option.clave.replaceAll("+", " + ")} · {option.sillas} sillas
            </button>
          ))}
        </div>
      ) : null}
      <p role="status">
        {current ? `Selección: mesa ${current.clave.replaceAll("+", " + ")}.` : "Sin selección: se asignará la mesa más adecuada."}
        {map.opciones.length === 0 ? " No hay mesas que se puedan elegir para este grupo." : ""}
      </p>
    </div>
  );
}

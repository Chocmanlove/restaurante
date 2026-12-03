import type { Count } from "../models/report.model";
import { ChartCard } from "./chart-card";

const shortDate = (iso: string) => `${iso.slice(8, 10)}/${iso.slice(5, 7)}`;

/** Columnas de una sola serie; cada una muestra su dato al pasar el cursor. */
export function ColumnChart({ title, data }: { title: string; data: Count[] }) {
  const max = Math.max(1, ...data.map((item) => item.valor));

  return (
    <ChartCard title={title} data={data} unit="Reservas" wide>
      <div className="flex gap-2">
        <div className="flex h-48 flex-col justify-between text-right text-xs" aria-hidden="true">
          <span>{max}</span>
          <span>0</span>
        </div>
        <div className="min-w-0 flex-1">
          <div className="flex h-48 items-end gap-0.5 border-b border-input">
            {data.map((item) => (
              <div key={item.etiqueta} className="group flex h-full flex-1 items-end" title={`${shortDate(item.etiqueta)}: ${item.valor} reservas`}>
                <div className="w-full rounded-t bg-aji group-hover:bg-aji-oscuro" style={{ height: `${(item.valor * 100) / max}%` }} />
              </div>
            ))}
          </div>
          <div className="mt-1 flex justify-between text-xs">
            {data.length > 0 ? <span>{shortDate(data[0].etiqueta)}</span> : null}
            {data.length > 1 ? <span>{shortDate(data[data.length - 1].etiqueta)}</span> : null}
          </div>
        </div>
      </div>
    </ChartCard>
  );
}

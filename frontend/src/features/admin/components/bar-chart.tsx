import type { Count } from "../models/report.model";
import { ChartCard } from "./chart-card";

export function BarChart({ title, data, unit = "Reservas" }: { title: string; data: Count[]; unit?: string }) {
  const max = Math.max(1, ...data.map((item) => item.valor));
  const total = data.reduce((sum, item) => sum + item.valor, 0);

  return (
    <ChartCard title={title} data={data} unit={unit}>
      {data.length === 0 ? <p className="text-base">Sin datos en el periodo.</p> : null}
      <ul className="flex flex-col gap-2">
        {data.map((item) => (
          <li key={item.etiqueta} className="grid grid-cols-[minmax(6rem,38%)_1fr_auto] items-center gap-2 text-sm" title={`${item.etiqueta}: ${item.valor} (${Math.round((item.valor * 100) / total)}%)`}>
            <span>{item.etiqueta}</span>
            <span className="h-4">
              <span className="block h-full rounded-r bg-aji" style={{ width: `${(item.valor * 100) / max}%` }} />
            </span>
            <strong>{item.valor}</strong>
          </li>
        ))}
      </ul>
    </ChartCard>
  );
}

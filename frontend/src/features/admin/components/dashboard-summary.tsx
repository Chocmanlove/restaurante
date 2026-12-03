"use client";

import { isoDate } from "@/core/utils/date";
import { Notice } from "@/shared/components/notice";
import { useApi } from "@/shared/hooks/use-api";
import type { Indicators } from "../models/report.model";
import type { Row } from "../models/resource.model";
import { namedStatuses, totalStats } from "../services/report-view";
import { BarChart } from "./bar-chart";
import { ColumnChart } from "./column-chart";
import { StatTiles } from "./stat-tiles";

const period = (from: number, to: number) => `/admin/reportes/panel?desde=${isoDate(from)}&hasta=${isoDate(to)}`;

export function DashboardSummary() {
  const today = useApi<Indicators>(period(0, 0));
  const month = useApi<Indicators>(period(-29, 0));
  const dishes = useApi<Row[]>("/admin/platos");
  const users = useApi<Row[]>("/admin/usuarios");
  const error = today.error ?? month.error ?? dishes.error ?? users.error;

  return (
    <section className="flex flex-col gap-4">
      {error ? <Notice tone="error">{error}</Notice> : null}
      <h2 className="text-2xl">Hoy</h2>
      <StatTiles
        stats={[
          { label: "Reservas de hoy", value: today.data?.totales.reservas ?? "…" },
          { label: "Personas esperadas hoy", value: today.data?.totales.personas ?? "…" },
          { label: "Platos disponibles", value: dishes.data?.filter((dish) => dish.disponible).length ?? "…" },
          { label: "Usuarios", value: users.data?.length ?? "…" },
        ]}
      />
      {month.data ? (
        <>
          <h2 className="text-2xl">Últimos 30 días</h2>
          <StatTiles stats={totalStats(month.data)} />
          <div className="grid grid-cols-[repeat(auto-fit,minmax(18rem,1fr))] gap-4">
            <ColumnChart title="Reservas por día" data={month.data.por_dia} />
            <BarChart title="Platos más pedidos" unit="Unidades" data={month.data.platos.slice(0, 5).map((dish) => ({ etiqueta: dish.nombre, valor: dish.cantidad }))} />
            <BarChart title="Estado de las reservas" data={namedStatuses(month.data.por_estado)} />
          </div>
        </>
      ) : null}
    </section>
  );
}

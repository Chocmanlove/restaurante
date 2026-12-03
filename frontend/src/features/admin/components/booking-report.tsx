"use client";

import { useState } from "react";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { siteConfig } from "@/core/config/site.config";
import { isoDate } from "@/core/utils/date";
import { Field } from "@/shared/components/field";
import { LogoMark } from "@/shared/components/logo";
import { Notice } from "@/shared/components/notice";
import { useApi } from "@/shared/hooks/use-api";
import type { Indicators } from "../models/report.model";
import { namedStatuses, totalStats } from "../services/report-view";
import { BarChart } from "./bar-chart";
import { ColumnChart } from "./column-chart";
import { DishRanking } from "./dish-ranking";
import { StatTiles } from "./stat-tiles";

const printDate = (iso: string) => iso.split("-").reverse().join("/");

const presets = [
  { label: "Últimos 7 días", days: 7 },
  { label: "Últimos 30 días", days: 30 },
  { label: "Últimos 90 días", days: 90 },
];

export function BookingReport() {
  const [from, setFrom] = useState(() => isoDate(-29));
  const [to, setTo] = useState(() => isoDate());
  const report = useApi<Indicators>(from && to ? `/admin/reportes/panel?desde=${from}&hasta=${to}` : null);
  const data = report.data;

  return (
    <section className="flex flex-col gap-4">
      <div className="flex flex-wrap items-end gap-3 print:hidden">
        <Field label="Desde">{(a11y) => <Input {...a11y} type="date" value={from} onChange={(e) => setFrom(e.target.value)} />}</Field>
        <Field label="Hasta">{(a11y) => <Input {...a11y} type="date" value={to} onChange={(e) => setTo(e.target.value)} />}</Field>
        {presets.map((preset) => (
          <Button key={preset.days} type="button" variant="outline" onClick={() => { setFrom(isoDate(1 - preset.days)); setTo(isoDate()); }}>
            {preset.label}
          </Button>
        ))}
        <Button type="button" disabled={!data} onClick={() => window.print()}>Exportar PDF</Button>
      </div>

      <header className="hidden items-center gap-4 border-b-2 border-aji pb-3 print:flex">
        <LogoMark className="size-16" />
        <div>
          <p className="font-titulo text-2xl font-bold text-aji">{siteConfig.name}</p>
          <p className="font-bold">Reporte de gestión de reservas</p>
          <p className="text-sm">Periodo: {printDate(from)} al {printDate(to)} · Emitido el {printDate(isoDate())}</p>
        </div>
      </header>

      {report.error ? <Notice tone="error">{report.error}</Notice> : null}
      {report.loading ? <p role="status">Cargando…</p> : null}
      {data ? (
        <>
          <StatTiles stats={totalStats(data)} />
          <div className="grid grid-cols-[repeat(auto-fit,minmax(18rem,1fr))] gap-4 print:grid-cols-2">
            <ColumnChart title="Reservas por día (sin canceladas ni inasistencias)" data={data.por_dia} />
            <BarChart title="Estado de las reservas" data={namedStatuses(data.por_estado)} />
            <BarChart title="Reservas por turno" data={data.por_turno} />
            <BarChart title="Hora de llegada" data={data.por_hora} />
            <BarChart title="Zona asignada" data={data.por_zona} />
            <BarChart title="Origen" data={data.por_origen} />
            <BarChart title="Medio de pago" data={data.por_medio_pago} />
            <DishRanking dishes={data.platos} />
          </div>
        </>
      ) : null}
    </section>
  );
}

"use client";

import { useState } from "react";
import { Input } from "@/components/ui/input";
import { isoDate } from "@/core/utils/date";
import { Field } from "@/shared/components/field";
import { Notice } from "@/shared/components/notice";
import { useApi } from "@/shared/hooks/use-api";

interface ReportRow {
  estado: string;
  turno: string;
  reservas: number;
  personas: number;
}

export function BookingReport() {
  const [from, setFrom] = useState(() => isoDate(-30));
  const [to, setTo] = useState(() => isoDate(30));
  const report = useApi<ReportRow[]>(from && to ? `/admin/reportes/reservas?desde=${from}&hasta=${to}` : null);

  return (
    <section className="flex flex-col gap-4">
      <h2 className="text-3xl">Reporte de reservas</h2>
      <div className="flex flex-wrap gap-4">
        <Field label="Desde">{(a11y) => <Input {...a11y} type="date" value={from} onChange={(e) => setFrom(e.target.value)} />}</Field>
        <Field label="Hasta">{(a11y) => <Input {...a11y} type="date" value={to} onChange={(e) => setTo(e.target.value)} />}</Field>
      </div>
      {report.error ? <Notice tone="error">{report.error}</Notice> : null}
      {report.data?.length === 0 ? <p>No hay reservas en esas fechas.</p> : null}
      <div className="overflow-x-auto">
        <table className="w-full border-collapse bg-white text-left">
          <thead>
            <tr>{["Turno", "Estado", "Reservas", "Personas"].map((h) => <th key={h} scope="col" className="border p-3">{h}</th>)}</tr>
          </thead>
          <tbody>
            {report.data?.map((row) => (
              <tr key={`${row.turno}-${row.estado}`}>
                <td className="border p-3">{row.turno}</td>
                <td className="border p-3">{row.estado.replace("_", " ")}</td>
                <td className="border p-3">{row.reservas}</td>
                <td className="border p-3">{row.personas}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </section>
  );
}

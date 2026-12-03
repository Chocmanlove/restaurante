"use client";

import { useState } from "react";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";

export interface TableState {
  uuid: string;
  numero: string;
  sillas: number;
  zona: string;
  motivo_averia: string | null;
  reservas_afectadas: { codigo: string; fecha: string; hora: string; nombre_contacto: string; estado: string }[];
}

interface TableFaultCardProps {
  table: TableState;
  onChange: (table: TableState, reason: string | null) => void;
}

export function TableFaultCard({ table, onChange }: TableFaultCardProps) {
  const [reason, setReason] = useState("");
  const broken = table.motivo_averia !== null;

  return (
    <li className={`flex flex-col gap-3 rounded-2xl border-2 bg-white p-5 shadow-suave ${broken ? "border-aji" : "border-transparent"}`}>
      <p>
        <strong>{table.numero}</strong> · {table.sillas} sillas · {table.zona}
      </p>
      {broken ? (
        <>
          <p className="font-bold text-aji">Inoperativa: {table.motivo_averia}</p>
          {table.reservas_afectadas.length > 0 ? (
            <div className="rounded-xl bg-arena p-3 text-base">
              <p className="font-bold">Siguen en esta mesa (cambiar desde Reservas y salón):</p>
              <ul>
                {table.reservas_afectadas.map((booking) => (
                  <li key={booking.codigo}>{booking.fecha} {booking.hora} · {booking.nombre_contacto} ({booking.codigo}){booking.estado === "llego" ? " · en el local" : ""}</li>
                ))}
              </ul>
            </div>
          ) : null}
          <Button type="button" onClick={() => onChange(table, null)}>Marcar como reparada</Button>
        </>
      ) : (
        <form
          className="flex flex-col gap-2"
          onSubmit={(event) => {
            event.preventDefault();
            if (reason.trim()) onChange(table, reason.trim());
          }}
        >
          <Input aria-label={`Motivo de la avería de ${table.numero}`} placeholder="Ej.: pata rota" maxLength={150} required value={reason} onChange={(e) => setReason(e.target.value)} />
          <Button type="submit" variant="outline">Marcar inoperativa</Button>
        </form>
      )}
    </li>
  );
}

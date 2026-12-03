"use client";

import { useState } from "react";
import { useForm, useWatch } from "react-hook-form";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { apiRequest } from "@/core/api/api-client";
import { errorMessage } from "@/core/api/api-error";
import { Field } from "@/shared/components/field";
import { Notice } from "@/shared/components/notice";
import { TableSelector } from "@/shared/components/table-selector";
import { useApi } from "@/shared/hooks/use-api";
import type { Booking } from "@/shared/models/booking.model";
import type { FloorMap } from "@/shared/models/table-map.model";

interface WalkIn {
  nombre_contacto: string;
  celular_contacto: string;
  adultos: number;
  ninos: number;
  fuera_de_horario: boolean;
}

export function WalkInForm({ onCreated }: { onCreated: () => void }) {
  const [result, setResult] = useState<{ ok: boolean; text: string } | null>(null);
  const [open, setOpen] = useState(false);
  const [table, setTable] = useState("");
  const { register, handleSubmit, reset, control, formState } = useForm<WalkIn>({
    defaultValues: { nombre_contacto: "", celular_contacto: "", adultos: 2, ninos: 0, fuera_de_horario: false },
  });

  const [adults, children, afterHours] = useWatch({ control, name: ["adultos", "ninos", "fuera_de_horario"] });
  const guests = (adults || 0) + (children || 0);
  const floor = useApi<FloorMap>(open && guests > 0 ? `/recepcion/mapa?personas=${guests}&fuera_de_horario=${afterHours ? 1 : 0}` : null);
  const chosenTable = floor.data?.opciones.some((option) => option.clave === table) ? table : "";

  const submit = handleSubmit(async (values) => {
    try {
      const body = { ...values, celular_contacto: values.celular_contacto || null, mesa: chosenTable || null };
      const booking = await apiRequest<Booking>("/recepcion/reservas", { method: "POST", body });
      setResult({ ok: true, text: `Ubicar en ${booking.mesas.join(", ")}.` });
      reset();
      setTable("");
      floor.reload();
      onCreated();
    } catch (cause) {
      setResult({ ok: false, text: errorMessage(cause) });
    }
  });

  return (
    <details onToggle={(event) => setOpen(event.currentTarget.open)} className="rounded-3xl bg-white shadow-suave p-5">
      <summary className="cursor-pointer font-bold">Cliente sin reserva</summary>
      <form onSubmit={submit} className="mt-4 grid grid-cols-[repeat(auto-fit,minmax(10rem,1fr))] items-end gap-4">
        <Field label="Nombre">{(a11y) => <Input {...a11y} required {...register("nombre_contacto")} />}</Field>
        <Field label="Celular">{(a11y) => <Input {...a11y} type="tel" {...register("celular_contacto")} />}</Field>
        <Field label="Adultos">{(a11y) => <Input {...a11y} type="number" min={1} required {...register("adultos", { valueAsNumber: true })} />}</Field>
        <Field label="Niños">{(a11y) => <Input {...a11y} type="number" min={0} {...register("ninos", { valueAsNumber: true })} />}</Field>
        <label className="flex min-h-11 items-center gap-3">
          <input type="checkbox" className="size-5" {...register("fuera_de_horario")} />
          Atender fuera de horario
        </label>
        <div className="col-span-full flex flex-col gap-2">
          <p className="font-bold">Mesa (opcional)</p>
          {floor.error ? <Notice tone="error">{floor.error}</Notice> : null}
          {floor.data ? <TableSelector map={floor.data} selected={chosenTable} onSelect={setTable} /> : null}
        </div>
        <Button type="submit" disabled={formState.isSubmitting}>Asignar mesa</Button>
      </form>
      {result ? <div className="mt-4"><Notice tone={result.ok ? "success" : "error"}>{result.text}</Notice></div> : null}
    </details>
  );
}

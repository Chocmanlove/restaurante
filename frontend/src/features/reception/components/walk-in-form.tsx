"use client";

import { useState } from "react";
import { useForm } from "react-hook-form";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { apiRequest } from "@/core/api/api-client";
import { errorMessage } from "@/core/api/api-error";
import { Field } from "@/shared/components/field";
import { Notice } from "@/shared/components/notice";
import type { Booking } from "@/shared/models/booking.model";

interface WalkIn {
  nombre_contacto: string;
  celular_contacto: string;
  adultos: number;
  ninos: number;
  fuera_de_horario: boolean;
}

export function WalkInForm({ onCreated }: { onCreated: () => void }) {
  const [result, setResult] = useState<{ ok: boolean; text: string } | null>(null);
  const { register, handleSubmit, reset, formState } = useForm<WalkIn>({
    defaultValues: { nombre_contacto: "", celular_contacto: "", adultos: 2, ninos: 0, fuera_de_horario: false },
  });

  const submit = handleSubmit(async (values) => {
    try {
      const body = { ...values, celular_contacto: values.celular_contacto || null };
      const booking = await apiRequest<Booking>("/recepcion/reservas", { method: "POST", body });
      setResult({ ok: true, text: `Ubicar en ${booking.mesas.join(", ")}.` });
      reset();
      onCreated();
    } catch (cause) {
      setResult({ ok: false, text: errorMessage(cause) });
    }
  });

  return (
    <details className="rounded-3xl bg-white shadow-suave p-5">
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
        <Button type="submit" disabled={formState.isSubmitting}>Asignar mesa</Button>
      </form>
      {result ? <div className="mt-4"><Notice tone={result.ok ? "success" : "error"}>{result.text}</Notice></div> : null}
    </details>
  );
}

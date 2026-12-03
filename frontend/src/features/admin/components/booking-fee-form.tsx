"use client";

import { useState } from "react";
import { useForm } from "react-hook-form";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { apiRequest } from "@/core/api/api-client";
import { errorMessage } from "@/core/api/api-error";
import { Field } from "@/shared/components/field";
import { Notice } from "@/shared/components/notice";
import { useApi } from "@/shared/hooks/use-api";

interface BookingSettings {
  adelanto_por_persona: number;
}

function FeeFields({ settings }: { settings: BookingSettings }) {
  const [result, setResult] = useState<{ tone: "success" | "error"; text: string } | null>(null);
  const { register, handleSubmit, formState } = useForm<BookingSettings>({ defaultValues: settings });

  const submit = handleSubmit(async (values) => {
    setResult(null);
    try {
      await apiRequest("/admin/ajustes-reserva", { method: "PUT", body: values });
      setResult({ tone: "success", text: "Guardado. Vale para las reservas nuevas." });
    } catch (cause) {
      setResult({ tone: "error", text: errorMessage(cause) });
    }
  });

  return (
    <form onSubmit={submit} className="flex max-w-md flex-col gap-4 rounded-2xl bg-white p-6 shadow-suave">
      <Field label="Adelanto por asiento (S/)">
        {(a11y) => <Input {...a11y} type="number" step="0.10" min="1" max="500" required {...register("adelanto_por_persona", { valueAsNumber: true })} />}
      </Field>
      <p className="text-base">Se cobra cuando el cliente reserva sin escoger platos. Los bebés no cuentan.</p>
      {result ? <Notice tone={result.tone}>{result.text}</Notice> : null}
      <Button type="submit" disabled={formState.isSubmitting}>Guardar</Button>
    </form>
  );
}

export function BookingFeeForm() {
  const settings = useApi<BookingSettings>("/ajustes-reserva");

  if (settings.error) return <Notice tone="error">{settings.error}</Notice>;

  return settings.data ? <FeeFields settings={settings.data} /> : <p role="status">Cargando…</p>;
}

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
import type { LocalInfo } from "@/shared/models/local-info.model";

const fields = [
  { name: "direccion", label: "Dirección" },
  { name: "telefono", label: "Teléfono" },
  { name: "ubicacion_mapa", label: "Ubicación en el mapa (dirección completa o coordenadas)" },
] as const;

function LocalInfoFields({ info }: { info: LocalInfo }) {
  const [result, setResult] = useState<{ tone: "success" | "error"; text: string } | null>(null);
  const { register, handleSubmit, formState } = useForm({
    defaultValues: { direccion: info.direccion ?? "", telefono: info.telefono ?? "", ubicacion_mapa: info.ubicacion_mapa ?? "" },
  });

  const submit = handleSubmit(async (values) => {
    setResult(null);
    try {
      await apiRequest("/admin/datos-local", { method: "PUT", body: values });
      setResult({ tone: "success", text: "Guardado. Se ve al recargar la web." });
    } catch (cause) {
      setResult({ tone: "error", text: errorMessage(cause) });
    }
  });

  return (
    <form onSubmit={submit} className="flex max-w-2xl flex-col gap-4 rounded-2xl bg-white p-6 shadow-suave">
      {fields.map((field) => (
        <Field key={field.name} label={field.label}>
          {(a11y) => <Input {...a11y} {...register(field.name)} />}
        </Field>
      ))}
      {result ? <Notice tone={result.tone}>{result.text}</Notice> : null}
      <Button type="submit" disabled={formState.isSubmitting}>Guardar</Button>
    </form>
  );
}

export function LocalInfoForm() {
  const info = useApi<LocalInfo>("/datos-local");

  if (info.error) return <Notice tone="error">{info.error}</Notice>;

  return info.data ? <LocalInfoFields info={info.data} /> : <p role="status">Cargando…</p>;
}

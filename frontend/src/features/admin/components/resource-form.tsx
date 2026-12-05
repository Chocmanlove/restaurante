"use client";

import { useEffect, useRef, useState } from "react";
import { useForm } from "react-hook-form";
import { Button } from "@/components/ui/button";
import { apiRequest } from "@/core/api/api-client";
import { errorMessage } from "@/core/api/api-error";
import { Notice } from "@/shared/components/notice";
import type { Resource, Row } from "../models/resource.model";
import { toFormValues, toRequestBody, type FormValues } from "../services/resource-values";
import { ResourceInput } from "./resource-input";

interface ResourceFormProps {
  resource: Resource;
  row: Row | null;
  onDone: () => void;
  onClose: () => void;
}

export function ResourceForm({ resource, row, onDone, onClose }: ResourceFormProps) {
  const [error, setError] = useState<string | null>(null);
  const { register, handleSubmit, formState } = useForm<FormValues>({ defaultValues: toFormValues(resource, row) });

  const dialog = useRef<HTMLDialogElement>(null);

  useEffect(() => {
    if (!dialog.current?.open) dialog.current?.showModal();
  }, []);

  const submit = handleSubmit(async (values) => {
    setError(null);
    try {
      const path = `/admin/${resource.path}${row ? `/${row.uuid}` : ""}`;
      await apiRequest(path, { method: row ? "PUT" : "POST", body: toRequestBody(resource, values) });
      onDone();
    } catch (cause) {
      setError(errorMessage(cause));
    }
  });

  return (
    <dialog
      ref={dialog}
      onClose={onClose}
      aria-labelledby="titulo-formulario"
      className="m-auto max-h-[90dvh] w-[min(48rem,92vw)] rounded-[2rem] bg-white text-cafe shadow-2xl backdrop:bg-cafe/70"
    >
      <form onSubmit={submit} className="flex flex-col gap-4 p-8">
        <h3 id="titulo-formulario" className="text-2xl">{row ? "Editar" : "Crear"}</h3>
        <div className="grid grid-cols-[repeat(auto-fit,minmax(14rem,1fr))] items-end gap-4">
          {resource.fields.map((field) => <ResourceInput key={field.name} field={field} registration={register(field.name)} />)}
        </div>
        {error ? <Notice tone="error">{error}</Notice> : null}
        <div className="flex gap-3">
          <Button type="submit" disabled={formState.isSubmitting}>Guardar</Button>
          <Button type="button" variant="outline" onClick={onClose}>Cerrar</Button>
        </div>
      </form>
    </dialog>
  );
}

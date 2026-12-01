"use client";

import { useState } from "react";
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
    <form onSubmit={submit} className="flex flex-col gap-4 rounded-2xl border-2 border-aji bg-white p-6">
      <h3 className="text-2xl">{row ? "Editar" : "Crear"}</h3>
      <div className="grid grid-cols-[repeat(auto-fit,minmax(14rem,1fr))] items-end gap-4">
        {resource.fields.map((field) => <ResourceInput key={field.name} field={field} registration={register(field.name)} />)}
      </div>
      {error ? <Notice tone="error">{error}</Notice> : null}
      <div className="flex gap-3">
        <Button type="submit" disabled={formState.isSubmitting}>Guardar</Button>
        <Button type="button" variant="outline" onClick={onClose}>Cerrar</Button>
      </div>
    </form>
  );
}

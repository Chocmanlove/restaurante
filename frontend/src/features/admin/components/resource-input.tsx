"use client";

import type { UseFormRegisterReturn } from "react-hook-form";
import { Input } from "@/components/ui/input";
import { NativeSelect } from "@/components/ui/native-select";
import { Field } from "@/shared/components/field";
import { useApi } from "@/shared/hooks/use-api";
import type { Option, ResourceField, Row } from "../models/resource.model";
import { TableMapField } from "./table-map-field";

interface ResourceInputProps {
  field: ResourceField;
  registration: UseFormRegisterReturn;
}

export function ResourceInput({ field, registration }: ResourceInputProps) {
  const { source } = field;
  const rows = useApi<Row[]>(source ? `/admin/${source.path}` : null);
  const options: Option[] = field.options ?? rows.data?.map((row) => ({ value: row.uuid, label: String(row[source!.labelKey]) })) ?? [];

  if (field.kind === "boolean") {
    return (
      <label className="flex min-h-11 items-center gap-3">
        <input type="checkbox" className="size-5" {...registration} />
        {field.label}
      </label>
    );
  }

  if (field.kind === "tablemap") return <TableMapField label={field.label} registration={registration} />;

  if (field.kind === "multiselect") {
    return (
      <fieldset className="flex flex-wrap gap-4">
        <legend className="font-bold">{field.label}</legend>
        {options.map((option) => (
          <label key={option.value} className="flex min-h-11 items-center gap-2">
            <input type="checkbox" className="size-5" value={option.value} {...registration} />
            {option.label}
          </label>
        ))}
      </fieldset>
    );
  }

  return (
    <Field label={field.label}>
      {(a11y) =>
        field.kind === "select" ? (
          // La clave vuelve a aplicar el valor cuando llegan las opciones.
          <NativeSelect key={options.length} {...a11y} className="w-full" required {...registration}>
            <option value="">Elige…</option>
            {options.map((option) => <option key={option.value} value={option.value}>{option.label}</option>)}
          </NativeSelect>
        ) : (
          <Input {...a11y} type={field.kind} required={!field.optional} step={field.name === "precio" ? "0.01" : undefined} {...registration} />
        )
      }
    </Field>
  );
}

import type { Resource, ResourceField, Row } from "../models/resource.model";

export type FormValues = Record<string, string | boolean | string[]>;

function initialValue(field: ResourceField, row: Row | null): string | boolean | string[] {
  const value = row ? (field.read ? field.read(row) : row[field.name]) : undefined;

  if (field.kind === "boolean") return value === undefined ? true : Boolean(value);
  if (field.kind === "multiselect" || field.kind === "tablemap") return (value as string[] | undefined) ?? [];

  return value === undefined || value === null ? "" : String(value);
}

export function toFormValues(resource: Resource, row: Row | null): FormValues {
  return Object.fromEntries(resource.fields.map((field) => [field.name, initialValue(field, row)]));
}

function requestValue(field: ResourceField, value: FormValues[string]): unknown {
  if (field.kind === "number") return value === "" ? null : Number(value);

  return value;
}

/** Convierte el formulario al cuerpo que espera la API. */
export function toRequestBody(resource: Resource, values: FormValues): Record<string, unknown> {
  const sent = resource.fields.filter(
    (field) => !(field.kind === "password" && values[field.name] === ""),
  );

  return Object.fromEntries(sent.map((field) => [field.name, requestValue(field, values[field.name])]));
}

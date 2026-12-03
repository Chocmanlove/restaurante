export type FieldKind = "text" | "email" | "number" | "time" | "password" | "boolean" | "select" | "multiselect" | "tablemap";

export interface Option {
  value: string;
  label: string;
}

export type Row = Record<string, unknown> & { uuid: string };

export interface ResourceField {
  name: string;
  label: string;
  kind: FieldKind;
  optional?: boolean;
  options?: Option[];
  /** Recurso del que salen las opciones. */
  source?: { path: string; labelKey: string };
  /** Cómo leer el valor actual desde la fila que devuelve la API. */
  read?: (row: Row) => unknown;
}

export interface Resource {
  path: string;
  title: string;
  fields: ResourceField[];
  /** La primera columna identifica la fila. */
  columns: { label: string; value: (row: Row) => string }[];
  hasImage?: boolean;
  activeKey?: string;
}

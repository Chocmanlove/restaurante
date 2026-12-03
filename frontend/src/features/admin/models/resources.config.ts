import type { Resource, Row } from "./resource.model";

const nested = (row: Row, key: string) => row[key] as { uuid: string; nombre: string } | undefined;
const active = { name: "activa", label: "Activa", kind: "boolean" } as const;
const name = { name: "nombre", label: "Nombre", kind: "text" } as const;
const column = (label: string, key: string) => ({ label, value: (r: Row) => String(r[key] ?? "") });
const roles = [
  { value: "cliente", label: "Cliente" },
  { value: "mesero", label: "Mesero" },
  { value: "cocinero", label: "Cocinero" },
  { value: "administrador", label: "Administrador" },
];

export const resources: Resource[] = [
  {
    path: "mesas",
    title: "Mesas",
    activeKey: "activa",
    columns: [column("Número", "numero"), column("Sillas", "sillas"), { label: "Zona", value: (r) => nested(r, "zona")?.nombre ?? "" }],
    fields: [
      { name: "numero", label: "Número", kind: "text" },
      { name: "sillas", label: "Sillas", kind: "number" },
      { name: "posicion_x", label: "Columna en el plano (desde 0)", kind: "number" },
      { name: "posicion_y", label: "Fila en el plano (desde 0)", kind: "number" },
      { name: "zona_uuid", label: "Zona", kind: "select", source: { path: "zonas", labelKey: "nombre" }, read: (r) => nested(r, "zona")?.uuid },
      active,
    ],
  },
  {
    path: "combinaciones",
    title: "Uniones",
    activeKey: "activa",
    columns: [column("Nombre", "nombre"), column("Personas", "capacidad")],
    fields: [
      name,
      { name: "capacidad", label: "Capacidad", kind: "number" },
      { name: "mesas", label: "Toque en el plano las mesas que se unen", kind: "tablemap", read: (r) => (r.mesas as { uuid: string }[]).map((m) => m.uuid) },
      active,
    ],
  },
  { path: "zonas", title: "Zonas", activeKey: "activa", columns: [column("Nombre", "nombre")], fields: [name, active] },
  {
    path: "turnos",
    title: "Turnos",
    activeKey: "activo",
    columns: [column("Nombre", "nombre"), column("Primera hora", "hora_inicio"), column("Última hora", "hora_ultima_reserva")],
    fields: [
      name,
      { name: "hora_inicio", label: "Primera hora", kind: "time" },
      { name: "hora_ultima_reserva", label: "Última hora", kind: "time" },
      { name: "activo", label: "Activo", kind: "boolean" },
    ],
  },
  {
    path: "categorias-platos",
    title: "Categorías",
    activeKey: "activa",
    columns: [column("Nombre", "nombre"), column("Orden", "orden")],
    fields: [name, { name: "orden", label: "Orden", kind: "number" }, active],
  },
  {
    path: "platos",
    title: "Platos",
    activeKey: "disponible",
    hasImage: true,
    columns: [
      column("Nombre", "nombre"),
      { label: "Categoría", value: (r) => nested(r, "categoria")?.nombre ?? "" },
      { label: "Precio", value: (r) => (r.precio === null ? "Sin precio" : `S/ ${Number(r.precio).toFixed(2)}`) },
    ],
    fields: [
      name,
      { name: "descripcion", label: "Descripción", kind: "text" },
      { name: "precio", label: "Precio (S/)", kind: "number" },
      { name: "categoria_uuid", label: "Categoría", kind: "select", source: { path: "categorias-platos", labelKey: "nombre" }, read: (r) => nested(r, "categoria")?.uuid },
      { name: "disponible", label: "Disponible", kind: "boolean" },
    ],
  },
  {
    path: "usuarios",
    title: "Usuarios",
    columns: [
      column("Nombre", "nombre"),
      column("Correo", "correo"),
      column("Celular", "celular"),
      { label: "Rol", value: (r) => roles.find((role) => role.value === r.rol)?.label ?? String(r.rol) },
    ],
    fields: [
      name,
      { name: "correo", label: "Correo", kind: "email" },
      { name: "celular", label: "Celular", kind: "text" },
      { name: "rol", label: "Rol", kind: "select", options: roles },
      { name: "contrasena", label: "Contraseña (vacía para no cambiarla)", kind: "password", optional: true },
    ],
  },
];

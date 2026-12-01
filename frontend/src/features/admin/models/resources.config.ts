import type { Resource, Row } from "./resource.model";

const nested = (row: Row, key: string) => row[key] as { uuid: string; nombre: string } | undefined;
const active = { name: "activa", label: "Activa", kind: "boolean" } as const;
const name = { name: "nombre", label: "Nombre", kind: "text" } as const;

export const resources: Resource[] = [
  {
    path: "mesas",
    title: "Mesas",
    activeKey: "activa",
    describe: (r) => `${r.numero} · ${r.sillas} sillas · ${nested(r, "zona")?.nombre}`,
    fields: [
      { name: "numero", label: "Número", kind: "text" },
      { name: "sillas", label: "Sillas", kind: "number" },
      { name: "zona_uuid", label: "Zona", kind: "select", source: { path: "zonas", labelKey: "nombre" }, read: (r) => nested(r, "zona")?.uuid },
      active,
    ],
  },
  {
    path: "combinaciones",
    title: "Uniones",
    activeKey: "activa",
    describe: (r) => `${r.nombre} · ${r.capacidad} personas`,
    fields: [
      name,
      { name: "capacidad", label: "Capacidad", kind: "number" },
      { name: "mesas", label: "Mesas que se unen", kind: "multiselect", source: { path: "mesas", labelKey: "numero" }, read: (r) => (r.mesas as { uuid: string }[]).map((m) => m.uuid) },
      active,
    ],
  },
  { path: "zonas", title: "Zonas", activeKey: "activa", describe: (r) => String(r.nombre), fields: [name, active] },
  {
    path: "turnos",
    title: "Turnos",
    activeKey: "activo",
    describe: (r) => `${r.nombre} · ${r.hora_inicio} a ${r.hora_ultima_reserva}`,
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
    describe: (r) => String(r.nombre),
    fields: [name, { name: "orden", label: "Orden", kind: "number" }, active],
  },
  {
    path: "platos",
    title: "Platos",
    activeKey: "disponible",
    describe: (r) => `${r.nombre} · ${r.precio === null ? "sin precio" : `S/ ${r.precio}`}`,
    fields: [
      name,
      { name: "descripcion", label: "Descripción", kind: "text" },
      { name: "precio", label: "Precio (S/)", kind: "number", optional: true },
      { name: "categoria_uuid", label: "Categoría", kind: "select", source: { path: "categorias-platos", labelKey: "nombre" }, read: (r) => nested(r, "categoria")?.uuid },
      { name: "disponible", label: "Disponible", kind: "boolean" },
    ],
  },
  {
    path: "usuarios",
    title: "Usuarios",
    describe: (r) => `${r.nombre} · ${r.correo} · ${r.rol}`,
    fields: [
      name,
      { name: "correo", label: "Correo", kind: "email" },
      { name: "celular", label: "Celular", kind: "text" },
      { name: "rol", label: "Rol", kind: "select", options: [
        { value: "cliente", label: "Cliente" },
        { value: "recepcion", label: "Recepción" },
        { value: "administrador", label: "Administrador" },
      ] },
      { name: "contrasena", label: "Contraseña (vacía para no cambiarla)", kind: "password", optional: true },
    ],
  },
];

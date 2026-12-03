import { formatPrice } from "@/shared/components/dish-price";
import type { Count, Indicators } from "../models/report.model";

const statusNames: Record<string, string> = {
  confirmada: "Confirmada",
  llego: "En el local",
  completada: "Completada",
  cancelada: "Cancelada",
  no_llego: "No asistió",
};

export const namedStatuses = (data: Count[]) => data.map((item) => ({ ...item, etiqueta: statusNames[item.etiqueta] ?? item.etiqueta }));

export function totalStats({ totales }: Indicators) {
  return [
    { label: "Reservas", value: totales.reservas },
    { label: "Personas atendidas o esperadas", value: totales.personas },
    { label: "Personas por reserva", value: totales.personas_por_reserva },
    { label: "Adelantos cobrados", value: formatPrice(totales.adelantos_cobrados) },
    { label: "Adelantos devueltos", value: formatPrice(totales.adelantos_devueltos) },
    { label: "Pedidos anticipados", value: formatPrice(totales.consumo_anticipado) },
    { label: "Cancelaciones", value: `${totales.porcentaje_cancelacion}%` },
    { label: "Inasistencias", value: `${totales.porcentaje_ausencia}%` },
  ];
}

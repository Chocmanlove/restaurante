import type { BookingStatus } from "../models/booking.model";

const statuses: Record<BookingStatus, { label: string; className: string }> = {
  confirmada: { label: "Confirmada", className: "bg-huacatay text-crema" },
  llego: { label: "Llegó", className: "bg-amarillo text-cafe" },
  completada: { label: "Completada", className: "bg-arena text-cafe" },
  cancelada: { label: "Cancelada", className: "bg-arena text-cafe" },
  no_llego: { label: "No llegó", className: "bg-arena text-cafe" },
};

export function StatusBadge({ status }: { status: BookingStatus }) {
  const { label, className } = statuses[status];

  return <span className={`rounded-full px-4 py-1 text-base font-bold ${className}`}>{label}</span>;
}

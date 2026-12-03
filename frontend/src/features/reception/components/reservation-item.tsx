import { Button } from "@/components/ui/button";
import { StatusBadge } from "@/shared/components/status-badge";
import type { Booking, BookingStatus } from "@/shared/models/booking.model";
import { TableChange } from "./table-change";

const actions: Partial<Record<BookingStatus, { status: BookingStatus; label: string }[]>> = {
  confirmada: [
    { status: "llego", label: "Llegó" },
    { status: "no_llego", label: "No llegó" },
    { status: "cancelada", label: "Cancelar" },
  ],
  llego: [{ status: "completada", label: "Marcar completada" }],
};

interface ReservationItemProps {
  booking: Booking;
  onChange: (booking: Booking, status: BookingStatus) => void;
  onMoved: () => void;
}

export function ReservationItem({ booking, onChange, onMoved }: ReservationItemProps) {
  const notes = [
    booking.fuera_de_horario ? "Fuera de horario" : null,
    booking.bebes > 0 ? `Bebés: ${booking.bebes}` : null,
    booking.movilidad_reducida ? "Movilidad reducida" : null,
    booking.ocasion ? `Ocasión: ${booking.ocasion === "cumpleanos" ? "cumpleaños" : booking.ocasion}` : null,
    booking.alergias ? `Alergias: ${booking.alergias}` : null,
    booking.comentarios,
  ].filter(Boolean);

  return (
    <li className="flex flex-col gap-2 rounded-3xl bg-white shadow-suave p-5">
      <div className="flex flex-wrap items-center justify-between gap-2">
        <strong>{booking.hora} · {booking.nombre_contacto}</strong>
        <StatusBadge status={booking.estado} />
      </div>
      <p>
        {booking.adultos + booking.ninos} personas · {booking.mesas.join(", ")} · {booking.celular_contacto ?? "sin celular"}
      </p>
      {booking.adelanto !== null ? (
        <p className="text-base">
          {booking.platos.map((dish) => `${dish.cantidad} × ${dish.nombre}`).join(", ") || "Pedirán en el local"} · Adelanto S/ {booking.adelanto?.toFixed(2)} ({booking.estado_pago})
        </p>
      ) : null}
      {notes.length > 0 ? <p className="text-base">{notes.join(" · ")}</p> : null}
      <div className="flex flex-wrap gap-2">
        {actions[booking.estado]?.map((action, index) => (
          <Button key={action.status} type="button" variant={index === 0 ? "default" : "outline"} onClick={() => onChange(booking, action.status)}>
            {action.label}
          </Button>
        ))}
      </div>
      {booking.estado === "confirmada" || booking.estado === "llego" ? <TableChange uuid={booking.uuid} onChanged={onMoved} /> : null}
    </li>
  );
}

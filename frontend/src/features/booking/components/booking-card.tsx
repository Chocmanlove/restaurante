"use client";

import { useState } from "react";
import { Button } from "@/components/ui/button";
import { longDate } from "@/core/utils/date";
import { Notice } from "@/shared/components/notice";
import { StatusBadge } from "@/shared/components/status-badge";
import type { Booking } from "@/shared/models/booking.model";

interface BookingCardProps {
  booking: Booking;
  onCancel: (booking: Booking) => void;
}

export function BookingCard({ booking, onCancel }: BookingCardProps) {
  const [payNotice, setPayNotice] = useState(false);
  const [confirming, setConfirming] = useState(false);
  const guests = booking.adultos + booking.ninos;

  return (
    <article className="flex flex-col gap-3 rounded-3xl bg-white shadow-suave p-6">
      <div className="flex flex-wrap items-center justify-between gap-3">
        <h2 className="text-2xl first-letter:uppercase">
          {longDate(booking.fecha)}, {booking.hora}
        </h2>
        <StatusBadge status={booking.estado} />
      </div>
      <p>
        {guests} {guests === 1 ? "persona" : "personas"} · {booking.zonas.join(", ")} · Mesas {booking.mesas.join(", ")}
      </p>
      <p>Código: {booking.codigo}</p>
      {booking.estado === "confirmada" ? (
        <div className="flex flex-wrap gap-3">
          <Button type="button" className="bg-amarillo text-cafe" onClick={() => setPayNotice(true)}>
            Pagar
          </Button>
          {confirming ? (
            <>
              <Button type="button" onClick={() => onCancel(booking)}>Sí, cancelar</Button>
              <Button type="button" variant="outline" onClick={() => setConfirming(false)}>No, mantener</Button>
            </>
          ) : (
            <Button type="button" variant="outline" onClick={() => setConfirming(true)}>Cancelar reserva</Button>
          )}
        </div>
      ) : null}
      {payNotice ? <Notice>Pago disponible próximamente.</Notice> : null}
    </article>
  );
}

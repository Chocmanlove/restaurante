"use client";

import { useState } from "react";
import { Button } from "@/components/ui/button";
import { siteConfig } from "@/core/config/site.config";
import { longDate } from "@/core/utils/date";
import { formatPrice } from "@/shared/components/dish-price";
import { Notice } from "@/shared/components/notice";
import { StatusBadge } from "@/shared/components/status-badge";
import type { Booking } from "@/shared/models/booking.model";

const paymentLabel = { pagado: "pagado", devuelto: "devuelto", retenido: "sin devolución" };

interface BookingCardProps {
  booking: Booking;
  onCancel: (booking: Booking) => void;
}

export function BookingCard({ booking, onCancel }: BookingCardProps) {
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
      {booking.adelanto !== null ? (
        <>
          <p>{booking.platos.map((dish) => `${dish.cantidad} × ${dish.nombre}`).join(", ") || "Pedido en el restaurante"}</p>
          <p>
            {booking.total === null ? "" : `Total ${formatPrice(booking.total)} · `}Adelanto {formatPrice(booking.adelanto)}: <strong>{paymentLabel[booking.estado_pago ?? "pagado"]}</strong>
          </p>
        </>
      ) : null}
      {booking.estado === "confirmada" ? (
        <div className="flex flex-wrap gap-3">
          {confirming ? (
            <>
              <Button type="button" onClick={() => onCancel(booking)}>Sí, cancelar la reserva</Button>
              <Button type="button" variant="outline" onClick={() => setConfirming(false)}>No, conservarla</Button>
            </>
          ) : (
            <Button type="button" variant="outline" onClick={() => setConfirming(true)}>Cancelar reserva</Button>
          )}
        </div>
      ) : null}
      {confirming && booking.estado === "confirmada" && booking.devolucion_hasta ? (
        <Notice>
          {new Date() <= new Date(booking.devolucion_hasta.replace(" ", "T") + "-05:00")
            ? "Si cancela ahora, se le devolverá el adelanto."
            : `Faltan menos de ${siteConfig.refundHours} horas para su reserva: al cancelar no procede la devolución del adelanto.`}
        </Notice>
      ) : null}
    </article>
  );
}

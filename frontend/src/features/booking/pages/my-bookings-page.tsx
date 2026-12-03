"use client";

import { useSearchParams } from "next/navigation";
import { useState } from "react";
import { apiRequest } from "@/core/api/api-client";
import { errorMessage } from "@/core/api/api-error";
import { siteConfig } from "@/core/config/site.config";
import { ButtonLink } from "@/shared/components/button-link";
import { Notice } from "@/shared/components/notice";
import { PageSection } from "@/shared/components/page-section";
import { useApi } from "@/shared/hooks/use-api";
import type { Booking } from "@/shared/models/booking.model";
import { BookingCard } from "../components/booking-card";

export function MyBookingsPage() {
  const bookings = useApi<Booking[]>("/reservas");
  const isNew = useSearchParams().has("nueva");
  const [error, setError] = useState<string | null>(null);

  async function cancel(booking: Booking): Promise<void> {
    setError(null);
    try {
      await apiRequest(`/reservas/${booking.uuid}/cancelacion`, { method: "POST" });
      bookings.reload();
    } catch (cause) {
      setError(errorMessage(cause));
    }
  }

  return (
    <PageSection title="Mis reservas">
      {isNew ? <Notice tone="success">Su reserva ha sido confirmada.</Notice> : null}
      {error ?? bookings.error ? <Notice tone="error">{error ?? bookings.error}</Notice> : null}
      {bookings.loading ? <p role="status">Cargando…</p> : null}
      {bookings.data?.length === 0 ? <p>Aún no registra reservas.</p> : null}
      {bookings.data?.map((booking) => <BookingCard key={booking.uuid} booking={booking} onCancel={cancel} />)}
      <div>
        <ButtonLink href={siteConfig.routes.booking}>Nueva reserva</ButtonLink>
      </div>
    </PageSection>
  );
}

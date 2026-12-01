"use client";

import { useState } from "react";
import { Input } from "@/components/ui/input";
import { NativeSelect } from "@/components/ui/native-select";
import { apiRequest } from "@/core/api/api-client";
import { errorMessage } from "@/core/api/api-error";
import { isoDate } from "@/core/utils/date";
import { Field } from "@/shared/components/field";
import { Notice } from "@/shared/components/notice";
import { PageSection } from "@/shared/components/page-section";
import { useApi } from "@/shared/hooks/use-api";
import type { Booking, BookingStatus } from "@/shared/models/booking.model";
import { FloorPlan } from "../components/floor-plan";
import { ReservationItem } from "../components/reservation-item";
import { WalkInForm } from "../components/walk-in-form";
import type { FloorTable, Shift } from "../models/floor.model";

export function ReceptionPage() {
  const [date, setDate] = useState(() => isoDate());
  const [shiftId, setShiftId] = useState("");
  const [error, setError] = useState<string | null>(null);
  const shifts = useApi<Shift[]>("/recepcion/turnos");
  const shift = shiftId || shifts.data?.[0]?.uuid;
  const query = date && shift ? `fecha=${date}&turno=${shift}` : null;
  const bookings = useApi<Booking[]>(query && `/recepcion/reservas?${query}`);
  const floor = useApi<FloorTable[]>(query && `/recepcion/plano?${query}`);

  function refresh(): void {
    bookings.reload();
    floor.reload();
  }

  async function changeStatus(booking: Booking, status: BookingStatus): Promise<void> {
    setError(null);
    try {
      await apiRequest(`/recepcion/reservas/${booking.uuid}/estado`, { method: "PATCH", body: { estado: status } });
      refresh();
    } catch (cause) {
      setError(errorMessage(cause));
    }
  }

  const problem = error ?? shifts.error ?? bookings.error ?? floor.error;

  return (
    <PageSection title="Recepción" wide>
      <div className="flex flex-wrap gap-4">
        <Field label="Fecha">{(a11y) => <Input {...a11y} type="date" value={date} onChange={(e) => setDate(e.target.value)} />}</Field>
        <Field label="Turno">
          {(a11y) => (
            <NativeSelect {...a11y} value={shift ?? ""} onChange={(e) => setShiftId(e.target.value)}>
              {shifts.data?.map((item) => <option key={item.uuid} value={item.uuid}>{item.nombre}</option>)}
            </NativeSelect>
          )}
        </Field>
      </div>
      <WalkInForm onCreated={refresh} />
      {problem ? <Notice tone="error">{problem}</Notice> : null}
      <div className="flex flex-wrap items-start gap-8">
        <section className="flex flex-[1_1_22rem] flex-col gap-4">
          <h2 className="text-3xl">Plano de mesas</h2>
          {floor.data ? <FloorPlan tables={floor.data} /> : <p role="status">Cargando…</p>}
        </section>
        <section className="flex flex-[1_1_22rem] flex-col gap-4">
          <h2 className="text-3xl">Reservas del turno</h2>
          {bookings.data?.length === 0 ? <p>No hay reservas en este turno.</p> : null}
          <ul className="flex flex-col gap-3">
            {bookings.data?.map((booking) => <ReservationItem key={booking.uuid} booking={booking} onChange={changeStatus} />)}
          </ul>
        </section>
      </div>
    </PageSection>
  );
}

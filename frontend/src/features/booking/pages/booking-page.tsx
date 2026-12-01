"use client";

import { zodResolver } from "@hookform/resolvers/zod";
import { useRouter } from "next/navigation";
import { useState } from "react";
import { useForm, useWatch } from "react-hook-form";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { NativeSelect } from "@/components/ui/native-select";
import { Textarea } from "@/components/ui/textarea";
import { apiRequest } from "@/core/api/api-client";
import { errorMessage } from "@/core/api/api-error";
import { siteConfig } from "@/core/config/site.config";
import { isoDate } from "@/core/utils/date";
import { Field } from "@/shared/components/field";
import { Notice } from "@/shared/components/notice";
import { PageSection } from "@/shared/components/page-section";
import { useApi } from "@/shared/hooks/use-api";
import type { Booking, Zone } from "@/shared/models/booking.model";
import { BookingFieldset } from "../components/booking-fieldset";
import { HourPicker } from "../components/hour-picker";
import { bookingSchema, type BookingForm, type ShiftAvailability } from "../models/booking-form.schema";

function availabilityPath({ fecha, adultos, ninos, zona_preferida }: BookingForm): string | null {
  const guests = adultos + ninos;

  if (!fecha || !(guests >= 1 && guests <= siteConfig.maxGuests)) return null;

  const zone = zona_preferida ? `&zona=${zona_preferida}` : "";

  return `/disponibilidad?fecha=${fecha}&personas=${guests}${zone}`;
}

export function BookingPage() {
  const router = useRouter();
  const [error, setError] = useState<string | null>(null);
  const zones = useApi<Zone[]>("/zonas");
  const form = useForm<BookingForm>({
    resolver: zodResolver(bookingSchema),
    defaultValues: {
      adultos: 2, ninos: 0, bebes: 0, fecha: isoDate(1), hora: "", zona_preferida: "",
      ocasion: "", movilidad_reducida: false, alergias: "", comentarios: "",
    },
  });
  const { register, handleSubmit, setValue, control, formState: { errors, isSubmitting } } = form;
  const values = useWatch({ control }) as BookingForm;
  const availability = useApi<ShiftAvailability[]>(availabilityPath(values));
  const hourAvailable = availability.data?.some((shift) => shift.horas.includes(values.hora)) ?? false;
  const zoneUnavailable = values.zona_preferida !== "" &&
    availability.data?.some((shift) => shift.horas.includes(values.hora) && !shift.zona_disponible);

  const submit = handleSubmit(async (data) => {
    setError(null);
    try {
      const body = { ...data, zona_preferida: data.zona_preferida || null, ocasion: data.ocasion || null };
      await apiRequest<Booking>("/reservas", { method: "POST", body });
      form.reset();
      router.push(`${siteConfig.routes.myBookings}?nueva=1`);
    } catch (cause) {
      setError(errorMessage(cause));
      availability.reload();
    }
  });

  const counter = (name: "adultos" | "ninos" | "bebes", label: string) => (
    <Field label={label} error={errors[name]?.message}>
      {(a11y) => (
        <Input {...a11y} type="number" inputMode="numeric" min={name === "adultos" ? 1 : 0} {...register(name, { valueAsNumber: true })} />
      )}
    </Field>
  );

  return (
    <PageSection title="Reserva tu mesa">
      <form onSubmit={submit} noValidate className="flex flex-col gap-6">
        <BookingFieldset legend="1. ¿Cuántos vienen?">
          <div className="grid grid-cols-[repeat(auto-fit,minmax(11rem,1fr))] gap-4">
            {counter("adultos", "Adultos")}
            {counter("ninos", "Niños")}
            {counter("bebes", "Bebés (silla de bebé)")}
          </div>
        </BookingFieldset>

        <BookingFieldset legend="2. ¿Cuándo y dónde?">
          <div className="grid grid-cols-[repeat(auto-fit,minmax(14rem,1fr))] gap-4">
            <Field label="Fecha" error={errors.fecha?.message}>
              {(a11y) => <Input {...a11y} type="date" min={isoDate()} max={isoDate(siteConfig.bookingDays)} {...register("fecha")} />}
            </Field>
            <Field label="Zona preferida">
              {(a11y) => (
                <NativeSelect {...a11y} className="w-full" {...register("zona_preferida")}>
                  <option value="">Sin preferencia</option>
                  {zones.data?.map((zone) => <option key={zone.uuid} value={zone.uuid}>{zone.nombre}</option>)}
                </NativeSelect>
              )}
            </Field>
          </div>
          {availability.loading ? <p role="status">Buscando mesas…</p> : null}
          {availability.error ? <Notice tone="error">{availability.error}</Notice> : null}
          {availability.data ? (
            <HourPicker shifts={availability.data} selected={values.hora} onSelect={(hour) => setValue("hora", hour, { shouldValidate: true })} />
          ) : null}
          {errors.hora ? <Notice tone="error">{errors.hora.message}</Notice> : null}
          {zoneUnavailable ? <Notice>No queda espacio en la zona elegida; te ubicaremos en otra.</Notice> : null}
        </BookingFieldset>

        <BookingFieldset legend="3. Detalles (opcional)">
          <Field label="Ocasión">
            {(a11y) => (
              <NativeSelect {...a11y} className="w-full" {...register("ocasion")}>
                <option value="">Ninguna</option>
                <option value="cumpleanos">Cumpleaños</option>
                <option value="aniversario">Aniversario</option>
                <option value="trabajo">Trabajo</option>
              </NativeSelect>
            )}
          </Field>
          <label className="flex min-h-11 items-center gap-3">
            <input type="checkbox" className="size-5" {...register("movilidad_reducida")} />
            Necesitamos acceso para movilidad reducida
          </label>
          <Field label="Alergias o dieta" error={errors.alergias?.message}>
            {(a11y) => <Input {...a11y} {...register("alergias")} />}
          </Field>
          <Field label="Comentarios" error={errors.comentarios?.message}>
            {(a11y) => <Textarea {...a11y} rows={3} {...register("comentarios")} />}
          </Field>
        </BookingFieldset>

        {error ? <Notice tone="error">{error}</Notice> : null}
        <Button type="submit" size="lg" disabled={isSubmitting || (values.hora !== "" && !hourAvailable)}>
          Confirmar reserva
        </Button>
      </form>
    </PageSection>
  );
}

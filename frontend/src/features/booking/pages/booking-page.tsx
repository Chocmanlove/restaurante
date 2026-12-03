"use client";

import { zodResolver } from "@hookform/resolvers/zod";
import Link from "next/link";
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
import { formatPrice } from "@/shared/components/dish-price";
import { Field } from "@/shared/components/field";
import { Notice } from "@/shared/components/notice";
import { PageSection } from "@/shared/components/page-section";
import { TableSelector } from "@/shared/components/table-selector";
import { useApi } from "@/shared/hooks/use-api";
import type { Booking, Zone } from "@/shared/models/booking.model";
import type { MenuCategory } from "@/shared/models/menu.model";
import type { FloorMap } from "@/shared/models/table-map.model";
import { BookingFieldset } from "../components/booking-fieldset";
import { DishPicker } from "../components/dish-picker";
import { HourPicker } from "../components/hour-picker";
import { OrderModeOptions } from "../components/order-mode-options";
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
  const menu = useApi<MenuCategory[]>("/carta");
  const [quantities, setQuantities] = useState<Record<string, number>>({});
  const [preorder, setPreorder] = useState(false);
  const settings = useApi<{ adelanto_por_persona: number }>("/ajustes-reserva");
  const form = useForm<BookingForm>({
    resolver: zodResolver(bookingSchema),
    defaultValues: {
      adultos: 2, ninos: 0, bebes: 0, fecha: isoDate(1), hora: "", zona_preferida: "",
      ocasion: "", movilidad_reducida: false, alergias: "", comentarios: "",
      metodo: "tarjeta", digitos: "", acepta_politicas: false,
    },
  });
  const { register, handleSubmit, setValue, control, formState: { errors, isSubmitting } } = form;
  const values = useWatch({ control }) as BookingForm;
  const availability = useApi<ShiftAvailability[]>(availabilityPath(values));
  const hourAvailable = availability.data?.some((shift) => shift.horas.includes(values.hora)) ?? false;
  const zoneUnavailable = values.zona_preferida !== "" &&
    availability.data?.some((shift) => shift.horas.includes(values.hora) && !shift.zona_disponible);

  const [table, setTable] = useState("");
  const floor = useApi<FloorMap>(values.fecha && values.hora && hourAvailable ? `/disponibilidad/mapa?fecha=${values.fecha}&hora=${values.hora}&personas=${values.adultos + values.ninos}` : null);
  // Si cambian la hora o el grupo y la mesa ya no sirve, se descarta.
  const chosenTable = floor.data?.opciones.some((option) => option.clave === table) ? table : "";

  const total = (menu.data ?? []).flatMap((category) => category.platos)
    .reduce((sum, dish) => sum + Math.round((dish.precio ?? 0) * 100) * (quantities[dish.uuid] ?? 0), 0);
  const seats = (values.adultos || 0) + (values.ninos || 0);
  const perSeat = settings.data?.adelanto_por_persona ?? 0;
  const deposit = preorder ? Math.ceil((total * siteConfig.depositPercent) / 100) / 100 : Math.round(perSeat * 100 * seats) / 100;

  const submit = handleSubmit(async ({ metodo, digitos, ...data }) => {
    setError(null);
    try {
      const platos = Object.entries(preorder ? quantities : {}).filter(([, cantidad]) => cantidad > 0).map(([uuid, cantidad]) => ({ uuid, cantidad }));
      const body = { ...data, zona_preferida: data.zona_preferida || null, ocasion: data.ocasion || null, platos, pago: { metodo, digitos }, mesa: chosenTable || null };
      await apiRequest<Booking>("/reservas", { method: "POST", body });
      form.reset();
      router.push(`${siteConfig.routes.myBookings}?nueva=1`);
    } catch (cause) {
      setError(errorMessage(cause));
      availability.reload();
      floor.reload();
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
    <PageSection title="Reserve su mesa">
      <form onSubmit={submit} noValidate className="flex flex-col gap-6">
        <BookingFieldset legend="1. Número de comensales">
          <div className="grid grid-cols-[repeat(auto-fit,minmax(11rem,1fr))] gap-4">
            {counter("adultos", "Adultos")}
            {counter("ninos", "Niños")}
            {counter("bebes", "Bebés (silla de bebé)")}
          </div>
        </BookingFieldset>

        <BookingFieldset legend="2. Fecha, hora y zona">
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
          {availability.loading ? <p role="status">Consultando disponibilidad…</p> : null}
          {availability.error ? <Notice tone="error">{availability.error}</Notice> : null}
          {availability.data ? (
            <HourPicker shifts={availability.data} selected={values.hora} onSelect={(hour) => setValue("hora", hour, { shouldValidate: true })} />
          ) : null}
          {errors.hora ? <Notice tone="error">{errors.hora.message}</Notice> : null}
          {zoneUnavailable ? <Notice>La zona elegida no tiene disponibilidad; le asignaremos una mesa en otra zona.</Notice> : null}
        </BookingFieldset>

        <BookingFieldset legend="3. Su mesa (opcional)">
          {floor.error ? <Notice tone="error">{floor.error}</Notice> : null}
          {floor.data ? <TableSelector map={floor.data} selected={chosenTable} onSelect={setTable} /> : <p>{floor.loading ? "Cargando el plano…" : "Seleccione una hora para ver el plano del salón."}</p>}
        </BookingFieldset>

        <BookingFieldset legend="4. Su pedido">
          <OrderModeOptions preorder={preorder} perSeat={settings.data?.adelanto_por_persona ?? null} onChange={setPreorder} />
          {preorder ? (
            <>
              {menu.error ? <Notice tone="error">{menu.error}</Notice> : null}
              {menu.loading ? <p role="status">Cargando la carta…</p> : null}
              <DishPicker categories={menu.data ?? []} quantities={quantities} onChange={(uuid, quantity) => setQuantities((current) => ({ ...current, [uuid]: quantity }))} />
            </>
          ) : null}
        </BookingFieldset>

        <BookingFieldset legend="5. Información adicional (opcional)">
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
            Requerimos acceso para personas con movilidad reducida
          </label>
          <Field label="Alergias o restricciones alimentarias" error={errors.alergias?.message}>
            {(a11y) => <Input {...a11y} {...register("alergias")} />}
          </Field>
          <Field label="Comentarios" error={errors.comentarios?.message}>
            {(a11y) => <Textarea {...a11y} rows={3} {...register("comentarios")} />}
          </Field>
        </BookingFieldset>

        <BookingFieldset legend="6. Pago del adelanto">
          <p>
            {preorder ? (
              <>Total del pedido: <strong>{formatPrice(total / 100)}</strong> · Monto a pagar ahora ({siteConfig.depositPercent}%): </>
            ) : (
              <>{seats} {seats === 1 ? "asiento" : "asientos"} × {formatPrice(perSeat)} · Monto a pagar ahora: </>
            )}
            <strong>{formatPrice(deposit)}</strong>. {preorder ? "El saldo se cancela en el restaurante." : "Su consumo se cancela en el restaurante."}
          </p>
          <p className="text-base">
            Si cancela con {siteConfig.refundHours} horas o más de anticipación, se le devolverá el adelanto; con menor anticipación no procede la devolución.
          </p>
          <div className="grid grid-cols-[repeat(auto-fit,minmax(14rem,1fr))] gap-4">
            <Field label="Medio de pago">
              {(a11y) => (
                <NativeSelect {...a11y} className="w-full" {...register("metodo")}>
                  <option value="tarjeta">Tarjeta</option>
                  <option value="yape">Yape</option>
                </NativeSelect>
              )}
            </Field>
            <Field label="Últimos 4 dígitos" error={errors.digitos?.message}>
              {(a11y) => <Input {...a11y} inputMode="numeric" maxLength={4} {...register("digitos")} />}
            </Field>
          </div>
        </BookingFieldset>

        <label className="flex min-h-11 items-start gap-3">
          <input type="checkbox" className="mt-1 size-5" {...register("acepta_politicas")} />
          <span>
            He leído y acepto las{" "}
            <Link href={siteConfig.routes.policies} target="_blank" className="font-bold text-aji underline">políticas de reserva y privacidad</Link>.
          </span>
        </label>
        {errors.acepta_politicas ? <Notice tone="error">{errors.acepta_politicas.message}</Notice> : null}
        {error ? <Notice tone="error">{error}</Notice> : null}
        <Button type="submit" size="lg" disabled={isSubmitting || deposit === 0 || (values.hora !== "" && !hourAvailable)}>
          {preorder && total === 0 ? "Seleccione al menos un plato" : `Pagar ${formatPrice(deposit)} y confirmar reserva`}
        </Button>
      </form>
    </PageSection>
  );
}

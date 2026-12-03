"use client";

import { useState } from "react";
import { Input } from "@/components/ui/input";
import { isoDate } from "@/core/utils/date";
import { Field } from "@/shared/components/field";
import { Notice } from "@/shared/components/notice";
import { useApi } from "@/shared/hooks/use-api";
import type { OrderLine } from "@/shared/models/booking.model";

interface KitchenOrder {
  codigo: string;
  hora: string;
  alergias: string | null;
  comentarios: string | null;
  platos: OrderLine[];
}

export function KitchenOrders() {
  const [date, setDate] = useState(() => isoDate());
  const orders = useApi<KitchenOrder[]>(date ? `/cocina/pedidos?fecha=${date}` : null);

  return (
    <section className="flex flex-col gap-4">
      <div className="max-w-xs">
        <Field label="Fecha">{(a11y) => <Input {...a11y} type="date" value={date} onChange={(e) => setDate(e.target.value)} />}</Field>
      </div>
      {orders.error ? <Notice tone="error">{orders.error}</Notice> : null}
      {orders.loading ? <p role="status">Cargando…</p> : null}
      {orders.data?.length === 0 ? <p>No hay pedidos para esa fecha.</p> : null}
      <ul className="grid grid-cols-[repeat(auto-fit,minmax(16rem,1fr))] gap-4">
        {orders.data?.map((order) => (
          <li key={order.codigo} className="flex flex-col gap-2 rounded-2xl bg-white p-5 shadow-suave">
            <strong>{order.hora} · {order.codigo}</strong>
            <ul>
              {order.platos.map((dish) => <li key={dish.nombre}>{dish.cantidad} × {dish.nombre}</li>)}
            </ul>
            {order.alergias ? <p className="font-bold text-aji">Alergias: {order.alergias}</p> : null}
            {order.comentarios ? <p className="text-base">{order.comentarios}</p> : null}
          </li>
        ))}
      </ul>
    </section>
  );
}

"use client";

import { useState } from "react";
import { Button } from "@/components/ui/button";
import { NativeSelect } from "@/components/ui/native-select";
import { apiRequest } from "@/core/api/api-client";
import { errorMessage } from "@/core/api/api-error";
import { Notice } from "@/shared/components/notice";
import { useApi } from "@/shared/hooks/use-api";

interface Destination {
  clave: string;
  mesas: string[];
  zona: string;
  sillas: number;
}

interface TableChangeProps {
  uuid: string;
  onChanged: () => void;
}

function DestinationPicker({ uuid, onChanged, onClose }: TableChangeProps & { onClose: () => void }) {
  const destinations = useApi<Destination[]>(`/recepcion/reservas/${uuid}/destinos`);
  const [selected, setSelected] = useState("");
  const [error, setError] = useState<string | null>(null);

  async function move(): Promise<void> {
    setError(null);
    try {
      await apiRequest(`/recepcion/reservas/${uuid}/mesa`, { method: "POST", body: { destino: selected } });
      onClose();
      onChanged();
    } catch (cause) {
      setError(errorMessage(cause));
      destinations.reload();
    }
  }

  return (
    <div className="flex flex-col gap-2 rounded-2xl bg-arena p-3">
      {error ?? destinations.error ? <Notice tone="error">{error ?? destinations.error}</Notice> : null}
      {destinations.data?.length === 0 ? <p>No hay mesas libres donde quepa este grupo.</p> : null}
      <div className="flex flex-wrap gap-2">
        <NativeSelect aria-label="Nueva mesa" value={selected} onChange={(e) => setSelected(e.target.value)}>
          <option value="">{destinations.loading ? "Cargando…" : "Elige la nueva mesa…"}</option>
          {destinations.data?.map((item) => (
            <option key={item.clave} value={item.clave}>{item.mesas.join(" + ")} · {item.sillas} sillas · {item.zona}</option>
          ))}
        </NativeSelect>
        <Button type="button" disabled={selected === ""} onClick={move}>Confirmar cambio</Button>
        <Button type="button" variant="outline" onClick={onClose}>Cerrar</Button>
      </div>
    </div>
  );
}

export function TableChange({ uuid, onChanged }: TableChangeProps) {
  const [open, setOpen] = useState(false);

  if (open) return <DestinationPicker uuid={uuid} onChanged={onChanged} onClose={() => setOpen(false)} />;

  return (
    <div>
      <Button type="button" variant="outline" onClick={() => setOpen(true)}>Cambiar mesa</Button>
    </div>
  );
}

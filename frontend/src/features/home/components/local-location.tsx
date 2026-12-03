import { getLocalInfo } from "@/core/services/local-info.service";

export async function LocalContact() {
  const { direccion, telefono } = await getLocalInfo();
  const contact = [direccion, telefono].filter(Boolean).join(" · ");

  return contact ? <address className="not-italic">{contact}</address> : null;
}

export async function LocalMap() {
  const { ubicacion_mapa: place } = await getLocalInfo();

  if (!place) {
    return <p className="flex size-full min-h-60 items-center justify-center">Ubicación por confirmar</p>;
  }

  return (
    <iframe
      title="Mapa de ubicación del restaurante"
      src={`https://www.google.com/maps?q=${encodeURIComponent(place)}&output=embed`}
      loading="lazy"
      referrerPolicy="no-referrer-when-downgrade"
      className="size-full min-h-72 border-0"
    />
  );
}

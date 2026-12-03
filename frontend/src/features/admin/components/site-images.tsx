"use client";

import { Notice } from "@/shared/components/notice";
import { useApi } from "@/shared/hooks/use-api";
import type { SiteImage } from "@/shared/models/site-image.model";
import { ImageUpload } from "./image-upload";

export function SiteImages() {
  const images = useApi<SiteImage[]>("/imagenes-sitio");

  return (
    <section className="flex flex-col gap-4">
      {images.error ? <Notice tone="error">{images.error}</Notice> : null}
      <ul className="flex flex-col gap-3">
        {images.data?.map((item) => (
          <li key={item.clave} className="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white p-4 shadow-suave">
            <strong>{item.nombre}</strong>
            <ImageUpload path={`/admin/imagenes-sitio/${item.clave}`} image={item.imagen} name={item.nombre} onDone={images.reload} />
          </li>
        ))}
      </ul>
    </section>
  );
}

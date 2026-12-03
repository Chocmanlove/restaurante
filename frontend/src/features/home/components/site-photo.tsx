"use client";

import { siteConfig } from "@/core/config/site.config";
import { useApi } from "@/shared/hooks/use-api";
import { DishPhoto } from "@/shared/components/dish-photo";
import type { SiteImage } from "@/shared/models/site-image.model";

interface SitePhotoProps {
  section: string;
  alt: string;
  className: string;
}

export function SitePhotoCredits() {
  const { data: images, error } = useApi<SiteImage[]>(siteConfig.showPhotoCredits ? "/imagenes-sitio" : null);

  if (!siteConfig.showPhotoCredits) return null;
  if (error) return <p role="alert" className="px-[6%] py-4 text-center text-xs">No se pudieron cargar los créditos de las imágenes.</p>;
  if (!images) return null;

  const credits = images.filter((image) => image.imagen_credito);
  if (credits.length === 0) return null;

  return <p className="px-[6%] py-4 text-center text-xs">{credits.map((image) => `${image.nombre}: ${image.imagen_credito}`).join(" | ")}</p>;
}

export function SitePhoto(props: SitePhotoProps) {
  const { data: images, error } = useApi<SiteImage[]>("/imagenes-sitio");

  if (error) return <p role="alert" className={props.className}>No se pudo cargar la imagen.</p>;

  const image = images?.find((item) => item.clave === props.section);
  return <DishPhoto src={image?.imagen ?? null} alt={props.alt} className={props.className} />;
}

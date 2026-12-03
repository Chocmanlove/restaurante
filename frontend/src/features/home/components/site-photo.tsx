import { Suspense } from "react";
import { siteConfig } from "@/core/config/site.config";
import { DishPhoto } from "@/shared/components/dish-photo";
import { getSiteImages } from "../services/home-content.service";

interface SitePhotoProps {
  section: string;
  alt: string;
  className: string;
}

async function Photo({ section, alt, className }: SitePhotoProps) {
  const image = (await getSiteImages()).find((item) => item.clave === section);

  return <DishPhoto src={image?.imagen ?? null} alt={alt} className={className} />;
}

async function Credits() {
  const credits = (await getSiteImages()).filter((image) => image.imagen_credito);

  if (!siteConfig.showPhotoCredits || credits.length === 0) return null;

  return (
    <p className="px-[6%] py-4 text-center text-xs">
      {credits.map((image) => `${image.nombre}: ${image.imagen_credito}`).join(" | ")}
    </p>
  );
}

export function SitePhotoCredits() {
  return (
    <Suspense fallback={null}>
      <Credits />
    </Suspense>
  );
}

export function SitePhoto(props: SitePhotoProps) {
  return (
    <Suspense fallback={<DishPhoto src={null} className={props.className} />}>
      <Photo {...props} />
    </Suspense>
  );
}

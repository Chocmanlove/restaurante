import { siteConfig } from "@/core/config/site.config";
import { DishPhoto } from "@/shared/components/dish-photo";
import { formatPrice } from "@/shared/components/dish-price";
import type { Dish } from "@/shared/models/menu.model";

export function DishCard({ dish }: { dish: Dish }) {
  return (
    <article className="flex h-full flex-col items-center gap-3 rounded-[2rem] bg-white p-7 text-center shadow-suave transition hover:-translate-y-1 motion-reduce:transform-none">
      <DishPhoto src={dish.imagen} alt={dish.nombre} className="size-44 rounded-full border-4 border-amarillo" />
      <h3 className="text-2xl">{dish.nombre}</h3>
      <p>{dish.descripcion}</p>
      <p className="mt-auto rounded-full bg-crema px-5 py-1 font-bold text-aji">{formatPrice(dish.precio)}</p>
      {siteConfig.showPhotoCredits && dish.imagen_credito ? <p className="text-xs">Foto: {dish.imagen_credito}</p> : null}
    </article>
  );
}

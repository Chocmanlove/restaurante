import { formatPrice } from "@/shared/components/dish-price";
import type { FeaturedDish } from "../models/featured-dish.model";

export function DishCard({ dish }: { dish: FeaturedDish }) {
  return (
    <article className="flex h-full flex-col items-center gap-3 rounded-[2rem] bg-white p-7 text-center shadow-suave transition hover:-translate-y-1 motion-reduce:transform-none">
      <div className="flex size-44 items-center justify-center rounded-full border-4 border-amarillo bg-arena text-base">
        Foto del plato
      </div>
      <h3 className="text-2xl">{dish.name}</h3>
      <p>{dish.description}</p>
      <p className="mt-auto rounded-full bg-crema px-5 py-1 font-bold text-aji">{formatPrice(dish.price)}</p>
    </article>
  );
}

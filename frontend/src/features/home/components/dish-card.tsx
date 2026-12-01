import type { FeaturedDish } from "../models/featured-dish.model";

function formatPrice(price: number | null): string {
  return price === null ? "S/ [precio]" : `S/ ${price.toFixed(2)}`;
}

export function DishCard({ dish }: { dish: FeaturedDish }) {
  return (
    <article className="flex flex-col gap-2.5">
      <div className="flex h-56 items-center justify-center rounded-xl bg-arena">Foto del plato</div>
      <h3 className="text-2xl">{dish.name}</h3>
      <p>{dish.description}</p>
      <p className="font-bold text-aji">{formatPrice(dish.price)}</p>
    </article>
  );
}

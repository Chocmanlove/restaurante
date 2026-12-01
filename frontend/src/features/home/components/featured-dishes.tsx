import Link from "next/link";
import type { FeaturedDish } from "../models/featured-dish.model";
import { DishCard } from "./dish-card";

interface FeaturedDishesProps {
  dishes: FeaturedDish[];
  menuHref: string;
}

export function FeaturedDishes({ dishes, menuHref }: FeaturedDishesProps) {
  return (
    <section aria-labelledby="favoritos" className="flex flex-col gap-8 px-[6%] py-18">
      <div className="flex flex-wrap items-baseline justify-between gap-3">
        <h2 id="favoritos" className="text-4xl">
          Los favoritos de la casa
        </h2>
        <Link href={menuHref} prefetch={false} className="py-2 font-bold text-aji underline">
          Ver la carta completa
        </Link>
      </div>
      <ul className="grid grid-cols-[repeat(auto-fit,minmax(16rem,1fr))] gap-7">
        {dishes.map((dish) => (
          <li key={dish.id}>
            <DishCard dish={dish} />
          </li>
        ))}
      </ul>
    </section>
  );
}

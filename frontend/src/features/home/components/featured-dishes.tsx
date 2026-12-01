import Link from "next/link";
import type { FeaturedDish } from "../models/featured-dish.model";
import { DishCard } from "./dish-card";

interface FeaturedDishesProps {
  dishes: FeaturedDish[];
  menuHref: string;
}

export function FeaturedDishes({ dishes, menuHref }: FeaturedDishesProps) {
  return (
    <section aria-labelledby="favoritos" className="mx-auto flex max-w-7xl flex-col gap-10 px-[6%] py-20">
      <div className="flex flex-wrap items-baseline justify-between gap-3">
        <h2 id="favoritos" className="text-4xl md:text-5xl">
          Los favoritos de la casa
        </h2>
        <Link href={menuHref} className="py-2 font-bold text-aji underline underline-offset-4">
          Ver la carta completa
        </Link>
      </div>
      <ul className="grid grid-cols-[repeat(auto-fit,minmax(16rem,1fr))] gap-8">
        {dishes.map((dish) => (
          <li key={dish.id}>
            <DishCard dish={dish} />
          </li>
        ))}
      </ul>
    </section>
  );
}

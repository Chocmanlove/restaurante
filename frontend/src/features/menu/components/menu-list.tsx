import { formatPrice } from "@/shared/components/dish-price";
import type { MenuCategory } from "../models/menu.model";

export function MenuList({ categories }: { categories: MenuCategory[] }) {
  return (
    <>
      <nav aria-label="Categorías" className="flex flex-wrap gap-3">
        {categories.map((category) => (
          <a
            key={category.uuid}
            href={`#c-${category.uuid}`}
            className="inline-flex min-h-11 items-center rounded-full border-2 border-aji px-5 text-aji"
          >
            {category.nombre}
          </a>
        ))}
      </nav>
      {categories.map((category) => (
        <section key={category.uuid} id={`c-${category.uuid}`} className="flex flex-col gap-4">
          <h2 className="text-3xl text-huacatay">{category.nombre}</h2>
          <ul className="flex flex-col gap-4">
            {category.platos.map((dish) => (
              <li key={dish.uuid} className="flex justify-between gap-6 border-b pb-4">
                <div>
                  <h3 className="font-sans text-lg">{dish.nombre}</h3>
                  <p>{dish.descripcion}</p>
                </div>
                <p className="font-bold whitespace-nowrap">{formatPrice(dish.precio)}</p>
              </li>
            ))}
          </ul>
        </section>
      ))}
    </>
  );
}

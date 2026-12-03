import { DishPhoto } from "@/shared/components/dish-photo";
import { siteConfig } from "@/core/config/site.config";
import { formatPrice } from "@/shared/components/dish-price";
import type { MenuCategory } from "@/shared/models/menu.model";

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
          <ul className="grid grid-cols-[repeat(auto-fill,minmax(15rem,1fr))] gap-5">
            {category.platos.map((dish) => (
              <li key={dish.uuid} className="flex flex-col overflow-hidden rounded-3xl bg-white shadow-suave">
                <DishPhoto src={dish.imagen} alt={dish.nombre} className="aspect-[4/3] w-full" />
                <div className="flex flex-1 flex-col gap-2 p-5">
                  <h3 className="font-sans text-lg">{dish.nombre}</h3>
                  <p>{dish.descripcion}</p>
                  <p className="mt-auto font-bold text-aji">{formatPrice(dish.precio)}</p>
                  {siteConfig.showPhotoCredits && dish.imagen_credito ? <p className="text-xs">Foto: {dish.imagen_credito}</p> : null}
                </div>
              </li>
            ))}
          </ul>
        </section>
      ))}
    </>
  );
}

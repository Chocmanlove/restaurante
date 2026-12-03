import { Button } from "@/components/ui/button";
import { formatPrice } from "@/shared/components/dish-price";
import { DishPhoto } from "@/shared/components/dish-photo";
import type { MenuCategory } from "@/shared/models/menu.model";

interface DishPickerProps {
  categories: MenuCategory[];
  quantities: Record<string, number>;
  onChange: (uuid: string, quantity: number) => void;
}

export function DishPicker({ categories, quantities, onChange }: DishPickerProps) {
  return categories.map((category) => (
    <div key={category.uuid} className="flex flex-col gap-2">
      <h3 className="font-sans text-lg">{category.nombre}</h3>
      <ul className="flex flex-col gap-2">
        {category.platos.filter((dish) => dish.precio !== null).map((dish) => {
          const quantity = quantities[dish.uuid] ?? 0;

          return (
            <li key={dish.uuid} className="flex flex-wrap items-center gap-3">
              <DishPhoto src={dish.imagen} className="size-14 rounded-xl" />
              <span className="flex-1">{dish.nombre} · {formatPrice(dish.precio)}</span>
              <span className="flex items-center gap-3">
                <Button type="button" variant="outline" aria-label={`Quitar ${dish.nombre}`} disabled={quantity === 0} onClick={() => onChange(dish.uuid, quantity - 1)}>−</Button>
                <output className="w-6 text-center font-bold">{quantity}</output>
                <Button type="button" variant="outline" aria-label={`Agregar ${dish.nombre}`} disabled={quantity === 20} onClick={() => onChange(dish.uuid, quantity + 1)}>+</Button>
              </span>
            </li>
          );
        })}
      </ul>
    </div>
  ));
}

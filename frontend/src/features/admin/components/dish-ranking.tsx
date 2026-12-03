import { formatPrice } from "@/shared/components/dish-price";
import type { DishSales } from "../models/report.model";

export function DishRanking({ dishes }: { dishes: DishSales[] }) {
  return (
    <div className="col-span-full break-inside-avoid overflow-x-auto rounded-2xl bg-white p-5 shadow-suave">
      <table className="w-full text-left text-base">
        <caption className="mb-3 text-left font-bold">Platos más pedidos por adelantado</caption>
        <thead className="border-b-2 border-input">
          <tr>{["Puesto", "Plato", "Unidades", "Importe"].map((header) => <th key={header} scope="col" className="py-2 pr-4">{header}</th>)}</tr>
        </thead>
        <tbody>
          {dishes.map((dish, index) => (
            <tr key={dish.nombre} className="border-b">
              <td className="py-2 pr-4">{index + 1}</td>
              <td className="py-2 pr-4">{dish.nombre}</td>
              <td className="py-2 pr-4">{dish.cantidad}</td>
              <td className="py-2">{formatPrice(dish.importe)}</td>
            </tr>
          ))}
        </tbody>
      </table>
      {dishes.length === 0 ? <p className="pt-3 text-base">Sin pedidos en el periodo.</p> : null}
    </div>
  );
}

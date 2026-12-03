import { formatPrice } from "@/shared/components/dish-price";

interface OrderModeOptionsProps {
  preorder: boolean;
  perSeat: number | null;
  onChange: (preorder: boolean) => void;
}

export function OrderModeOptions({ preorder, perSeat, onChange }: OrderModeOptionsProps) {
  const options = [
    { value: false, title: "Reservar y pedir en el restaurante", detail: perSeat === null ? "Cargando…" : `Adelanto de ${formatPrice(perSeat)} por asiento` },
    { value: true, title: "Seleccionar los platos ahora", detail: "Adelanto del 50% del pedido" },
  ];

  return (
    <div role="radiogroup" aria-label="Forma de pedir" className="grid grid-cols-[repeat(auto-fit,minmax(14rem,1fr))] gap-3">
      {options.map((option) => (
        <label key={option.title} className="flex cursor-pointer items-start gap-3 rounded-2xl border border-input p-4 has-checked:border-2 has-checked:border-cafe has-checked:bg-arena">
          <input type="radio" name="forma_pedido" className="mt-1 size-5" checked={preorder === option.value} onChange={() => onChange(option.value)} />
          <span>
            <strong className="block">{option.title}</strong>
            {option.detail}
          </span>
        </label>
      ))}
    </div>
  );
}
